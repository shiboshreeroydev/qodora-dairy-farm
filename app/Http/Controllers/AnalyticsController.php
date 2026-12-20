<?php
namespace App\Http\Controllers;
use App\Models\ProductionTarget;
use App\Models\QualityRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller {
    public function index(Request $r) {
        $days=max(7,min(365,(int)$r->get('days',30)));
        $from=now()->subDays($days-1)->toDateString(); $to=now()->toDateString();
        $prod=DB::table('milk_records')->whereBetween('record_date',[$from,$to]);
        $total=(float)(clone $prod)->sum('total');
        $sales=DB::table('milk_sales')->whereBetween('sale_date',[$from,$to]);
        $litresSold=(float)(clone $sales)->sum('total_litres');
        $revenue=(float)(clone $sales)->sum('amount');
        $latestQuality=QualityRecord::orderByDesc('record_date')->first();
        $qualityStatus='No data';
        if ($latestQuality) {
            $qualityStatus='Good';
            if (($latestQuality->fat_percent!==null && $latestQuality->fat_percent<3.2)
                ||($latestQuality->scc!==null && $latestQuality->scc>400000)
                ||($latestQuality->bulk_tank_temp!==null && $latestQuality->bulk_tank_temp>6)) $qualityStatus='Needs attention';
        }
        // dry-off candidates: milking animals averaging <5L last 7 days or DIM>300
        $dryOff=DB::table('animals')->leftJoin('milk_records',function($j){
                $j->on('milk_records.animal_id','=','animals.id')
                  ->where('milk_records.record_date','>=',now()->subDays(6)->toDateString());})
            ->where('animals.status','milking')->groupBy('animals.id','animals.tag','animals.name','animals.last_calving_date')
            ->select('animals.tag','animals.name','animals.last_calving_date',DB::raw('AVG(milk_records.total) avg7'))
            ->havingRaw('AVG(milk_records.total) < 5')->get();
        $kpi=['total'=>$total,'daily_avg'=>$days? $total/$days:0,
            'cows'=>(clone $prod)->distinct()->count('animal_id'),
            'revenue'=>$revenue,'litres_sold'=>$litresSold,
            'avg_price'=>$litresSold? $revenue/$litresSold:0,
            'quality'=>$qualityStatus,'dry_off'=>$dryOff->count()];
        $trend=[];$sessions=['s1'=>0,'s2'=>0,'s3'=>0];
        $daily=DB::table('milk_records')->whereBetween('record_date',[$from,$to])->groupBy('record_date')
            ->select('record_date',DB::raw('SUM(total) total'),DB::raw('SUM(session1) s1'),DB::raw('SUM(session2) s2'),DB::raw('SUM(session3) s3'))
            ->orderBy('record_date')->get();
        foreach ($daily as $d){ $trend[]=['label'=>date('d M',strtotime($d->record_date)),'value'=>(float)$d->total];
            $sessions['s1']+=(float)$d->s1;$sessions['s2']+=(float)$d->s2;$sessions['s3']+=(float)$d->s3; }
        $sessionChart=[['label'=>'1st','value'=>round($sessions['s1'],1)],['label'=>'2nd','value'=>round($sessions['s2'],1)],['label'=>'3rd','value'=>round($sessions['s3'],1)]];
        $monthly=[];
        for ($i=5;$i>=0;$i--){ $m=now()->subMonths($i);
            $monthly[]=['label'=>$m->format('M'),'value'=>(float)DB::table('milk_records')
                ->whereBetween('record_date',[$m->copy()->startOfMonth()->toDateString(),$m->copy()->endOfMonth()->toDateString()])->sum('total')]; }
        $rank=function($order,$limit=8) use($from,$to){
            return DB::table('milk_records')->join('animals','animals.id','=','milk_records.animal_id')
                ->whereBetween('record_date',[$from,$to])->groupBy('animals.id','animals.tag','animals.name','animals.breed')
                ->select('animals.tag','animals.name','animals.breed',DB::raw('SUM(total) total'),DB::raw('AVG(total) avg_daily'),DB::raw('COUNT(*) days'))
                ->orderBy('total',$order)->limit($limit)->get(); };
        $top=$rank('desc'); $low=$rank('asc',5);
        $yesterday=now()->subDay()->toDateString(); $dayBefore=now()->subDays(2)->toDateString();
        $dropped=DB::table('milk_records as a')->join('milk_records as b',function($j)use($dayBefore){
                $j->on('a.animal_id','=','b.animal_id')->where('b.record_date','=',$dayBefore);})
            ->join('animals','animals.id','=','a.animal_id')->where('a.record_date',$yesterday)
            ->whereRaw('a.total < b.total * 0.8')
            ->select('animals.tag','animals.name','a.total as latest','b.total as previous')->get();
        $fresh=DB::table('animals')->whereNotNull('last_calving_date')
            ->where('last_calving_date','>=',now()->subDays(60)->toDateString())
            ->whereNotIn('status',['sold','dead'])->orderByDesc('last_calving_date')->get()
            ->map(function($a){ $a->dim=now()->diffInDays($a->last_calving_date); return $a; });
        $targets=ProductionTarget::orderByDesc('month')->get()->map(function($t){
            $start=$t->month.'-01'; $end=date('Y-m-t',strtotime($start));
            $t->actual=(float)DB::table('milk_records')->whereBetween('record_date',[$start,$end])->sum('total');
            $t->progress=$t->target_litres>0? round($t->actual/$t->target_litres*100,1):0;
            $t->variance=$t->actual-$t->target_litres; return $t; });
        $quality=QualityRecord::orderByDesc('record_date')->limit(15)->get();
        $qAlerts=[];
        foreach ($quality->take(5) as $q){
            if ($q->fat_percent!==null && $q->fat_percent<3.2) $qAlerts[]=$q->record_date.': Fat '.$q->fat_percent.'% is below 3.2%';
            if ($q->scc!==null && $q->scc>400000) $qAlerts[]=$q->record_date.': SCC '.number_format($q->scc).' above 400,000';
            if ($q->bulk_tank_temp!==null && $q->bulk_tank_temp>6) $qAlerts[]=$q->record_date.': Bulk tank '.$q->bulk_tank_temp.'°C above 6°C';
        }
        return view('analytics.index',compact('kpi','trend','sessionChart','monthly','top','low','dropped','fresh','targets','quality','qAlerts','dryOff','days'));
    }
    public function storeTarget(Request $r) {
        $d=$r->validate(['month'=>'required|date_format:Y-m','target_litres'=>'required|numeric|min:1','notes'=>'nullable']);
        ProductionTarget::updateOrCreate(['month'=>$d['month']],$d);
        return back()->with('success','Production target saved.');
    }
    public function destroyTarget(ProductionTarget $target) { $target->delete(); return back()->with('success','Target deleted.'); }
    public function storeQuality(Request $r) {
        $d=$r->validate(['record_date'=>'required|date','fat_percent'=>'nullable|numeric|min:0|max:15',
            'protein_percent'=>'nullable|numeric|min:0|max:15','snf_percent'=>'nullable|numeric|min:0|max:20',
            'scc'=>'nullable|integer|min:0','bulk_tank_temp'=>'nullable|numeric|min:-5|max:40','notes'=>'nullable']);
        QualityRecord::create($d);
        return back()->with('success','Quality record saved.');
    }
    public function destroyQuality(QualityRecord $quality) { $quality->delete(); return back()->with('success','Quality record deleted.'); }
}
