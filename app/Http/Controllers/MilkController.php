<?php
namespace App\Http\Controllers;
use App\Models\Animal;
use App\Models\MilkRecord;
use App\Support\Dairy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MilkController extends Controller {
    private function range(Request $r): array {
        $preset=$r->get('preset','today');
        return match($preset) {
            'yesterday'=>[now()->subDay()->toDateString(),now()->subDay()->toDateString()],
            'week'=>[now()->startOfWeek()->toDateString(),now()->toDateString()],
            'month'=>[now()->startOfMonth()->toDateString(),now()->toDateString()],
            'custom'=>[$r->get('from',now()->toDateString()),$r->get('to',now()->toDateString())],
            default=>[$r->get('date',now()->toDateString()),$r->get('date',now()->toDateString())],
        };
    }
    public function index(Request $r) {
        [$from,$to]=$this->range($r);
        $singleDay = $from===$to;
        $q=MilkRecord::with('animal')->whereBetween('record_date',[$from,$to]);
        if ($s=$r->get('search')) $q->whereHas('animal',fn($w)=>$w->where('tag','like',"%$s%")->orWhere('name','like',"%$s%"));
        $records=$q->orderByDesc('record_date')->orderBy('animal_id')->get();
        $milking=Animal::where('status','milking')->orderBy('tag')->get();
        $missing=collect(); $incomplete=0; $complete=0;
        foreach ($records as $rec) { $rec->status==='complete' ? $complete++ : $incomplete++; }
        if ($singleDay) {
            $recordedIds=$records->pluck('animal_id')->all();
            $missing=$milking->whereNotIn('id',$recordedIds);
            if ($s=$r->get('search')) $missing=$missing->filter(fn($a)=>str_contains(strtolower($a->tag.' '.$a->name),strtolower($s)));
        }
        $summary=[
            'total'=>(float)$records->sum('total'),'recorded'=>$records->count(),
            'milking'=>$milking->count(),'avg'=>$records->count()? $records->sum('total')/$records->count():0,
            'missing'=>$missing->count(),'incomplete'=>$incomplete,'complete'=>$complete,
        ];
        $animals=Animal::whereNotIn('status',['sold','dead'])->orderBy('tag')->get();
        return view('milk.index',compact('records','missing','summary','animals','from','to')+['preset'=>$r->get('preset','today')]);
    }
    private function saveRecord(array $d): MilkRecord {
        $total=round((float)($d['session1']??0)+(float)($d['session2']??0)+(float)($d['session3']??0),2);
        return MilkRecord::updateOrCreate(
            ['animal_id'=>$d['animal_id'],'record_date'=>$d['record_date']],
            ['session1'=>$d['session1']??null,'session2'=>$d['session2']??null,'session3'=>$d['session3']??null,
             'total'=>$total,'notes'=>$d['notes']??null]
        );
    }
    public function store(Request $r) {
        $d=$r->validate(['animal_id'=>'required|exists:animals,id','record_date'=>'required|date',
            'session1'=>'nullable|numeric|min:0|max:100','session2'=>'nullable|numeric|min:0|max:100',
            'session3'=>'nullable|numeric|min:0|max:100','notes'=>'nullable']);
        if (($d['session1']??null)===null && ($d['session2']??null)===null && ($d['session3']??null)===null)
            return back()->withErrors(['session1'=>'Enter at least one session.'])->withInput();
        $this->saveRecord($d);
        return back()->with('success','Milk record saved.');
    }
    public function update(Request $r, MilkRecord $record) {
        $d=$r->validate(['session1'=>'nullable|numeric|min:0|max:100','session2'=>'nullable|numeric|min:0|max:100',
            'session3'=>'nullable|numeric|min:0|max:100','notes'=>'nullable','record_date'=>'required|date']);
        $record->update($d+['total'=>round((float)($d['session1']??0)+(float)($d['session2']??0)+(float)($d['session3']??0),2)]);
        return back()->with('success','Milk record updated.');
    }
    public function destroy(MilkRecord $record) { $record->delete(); return back()->with('success','Milk record deleted.'); }
    public function bulk(Request $r) {
        $date=$r->get('date',now()->toDateString());
        $animals=Animal::where('status','milking')->orderBy('tag')->get();
        $today=MilkRecord::where('record_date',$date)->get()->keyBy('animal_id');
        $yesterday=MilkRecord::where('record_date',date('Y-m-d',strtotime($date.' -1 day')))->get()->keyBy('animal_id');
        return view('milk.bulk',compact('animals','today','yesterday','date'));
    }
    public function bulkStore(Request $r) {
        $r->validate(['record_date'=>'required|date','records'=>'array']);
        $saved=0;
        foreach (($r->input('records')??[]) as $animalId=>$vals) {
            $s1=$vals['session1']??null;$s2=$vals['session2']??null;$s3=$vals['session3']??null;
            if (($s1===null||$s1==='')&&($s2===null||$s2==='')&&($s3===null||$s3==='')) continue;
            foreach ([$s1,$s2,$s3] as $v) if ($v!==null&&$v!==''&&(!is_numeric($v)||$v<0||$v>100))
                return back()->withErrors(['records'=>'Invalid litre value entered.'])->withInput();
            $this->saveRecord(['animal_id'=>$animalId,'record_date'=>$r->input('record_date'),
                'session1'=>$s1===''?null:$s1,'session2'=>$s2===''?null:$s2,'session3'=>$s3===''?null:$s3]);
            $saved++;
        }
        return redirect()->route('milk.index',['preset'=>'custom','from'=>$r->input('record_date'),'to'=>$r->input('record_date')])
            ->with('success',"Bulk entry saved for $saved animal(s).");
    }
    public function total(Request $r) {
        $from=$r->get('from',now()->subDays(29)->toDateString()); $to=$r->get('to',now()->toDateString());
        $rows=DB::table('milk_records')->whereBetween('record_date',[$from,$to])
            ->groupBy('record_date')
            ->select('record_date',DB::raw('SUM(session1) s1'),DB::raw('SUM(session2) s2'),DB::raw('SUM(session3) s3'),
                DB::raw('SUM(total) total'),DB::raw('COUNT(*) animals'))
            ->orderByDesc('record_date')->get();
        $periodTotal=(float)$rows->sum('total');
        $summary=['total'=>$periodTotal,'daily_avg'=>$rows->count()? $periodTotal/$rows->count():0,
            'best'=>$rows->sortByDesc('total')->first(),'days'=>$rows->count()];
        $chart=$rows->reverse()->map(fn($x)=>['label'=>date('d M',strtotime($x->record_date)),'value'=>(float)$x->total])->values()->all();
        return view('milk.total',compact('rows','summary','chart','from','to'));
    }
    public function export(Request $r) {
        [$from,$to]=$this->range($r);
        $rows=MilkRecord::with('animal')->whereBetween('record_date',[$from,$to])->orderBy('record_date')->get();
        $csv="Date,Tag,Name,Session1,Session2,Session3,Total,Status\n";
        foreach ($rows as $m) $csv.=implode(',',[$m->record_date,$m->animal->tag,'"'.str_replace('"','""',$m->animal->name??'').'"',
            $m->session1,$m->session2,$m->session3,$m->total,$m->status])."\n";
        return response($csv,200,['Content-Type'=>'text/csv','Content-Disposition'=>'attachment; filename="milk-records-'.$from.'-'.$to.'.csv"']);
    }
    public function printReport(Request $r) {
        [$from,$to]=$this->range($r);
        $records=MilkRecord::with('animal')->whereBetween('record_date',[$from,$to])->orderBy('record_date')->orderBy('animal_id')->get();
        return view('milk.print',compact('records','from','to'));
    }
    public function importForm() { return view('milk.import',['preview'=>session('preview')]); }
    /** Parse CSV: tag,date,session1,session2,session3 (header optional) */
    private function parseCsv(string $path): array {
        $rows=[]; $fh=fopen($path,'r'); $line=0;
        $animals=Animal::all()->keyBy(fn($a)=>strtolower($a->tag));
        while (($cols=fgetcsv($fh))!==false) {
            $line++;
            if ($line===1 && preg_match('/tag|animal/i',$cols[0]??'')) continue;
            if (count(array_filter($cols,fn($c)=>trim((string)$c)!==''))===0) continue;
            $tag=trim($cols[0]??''); $date=trim($cols[1]??'');
            $vals=[trim($cols[2]??''),trim($cols[3]??''),trim($cols[4]??'')];
            $row=['line'=>$line,'tag'=>$tag,'date'=>$date,'session1'=>$vals[0],'session2'=>$vals[1],'session3'=>$vals[2]];
            $animal=$animals[strtolower($tag)]??null;
            if (!$animal) { $row+=['state'=>'error','message'=>'Animal tag not found']; }
            elseif (!strtotime($date)) { $row+=['state'=>'error','message'=>'Invalid date']; }
            elseif (collect($vals)->filter(fn($v)=>$v!=='')->contains(fn($v)=>!is_numeric($v)||$v<0||$v>100)) { $row+=['state'=>'error','message'=>'Invalid litre value']; }
            else {
                $row['animal_id']=$animal->id; $row['date']=date('Y-m-d',strtotime($date));
                $exists=MilkRecord::where('animal_id',$animal->id)->where('record_date',$row['date'])->exists();
                $row+=['state'=>$exists?'duplicate':'new','message'=>$exists?'Will update existing record':'New record'];
            }
            $rows[]=$row;
        }
        fclose($fh); return $rows;
    }
    public function importPreview(Request $r) {
        $r->validate(['csv'=>'required|file|max:5120']);
        $path=$r->file('csv')->store('imports');
        $preview=$this->parseCsv(storage_path('app/private/'.$path));
        session(['import_path'=>$path]);
        return view('milk.import',compact('preview'));
    }
    public function importConfirm(Request $r) {
        $path=session('import_path');
        $full=file_exists(storage_path('app/private/'.$path))? storage_path('app/private/'.$path):storage_path('app/'.$path);
        if (!$path || !file_exists($full)) return redirect()->route('milk.import')->withErrors(['csv'=>'Upload the CSV again.']);
        $rows=$this->parseCsv($full); $saved=0;$skipped=0;
        foreach ($rows as $row) {
            if ($row['state']==='error') { $skipped++; continue; }
            $this->saveRecord(['animal_id'=>$row['animal_id'],'record_date'=>$row['date'],
                'session1'=>$row['session1']===''?null:$row['session1'],
                'session2'=>$row['session2']===''?null:$row['session2'],
                'session3'=>$row['session3']===''?null:$row['session3']]);
            $saved++;
        }
        session()->forget('import_path');
        return redirect()->route('milk.index')->with('success',"Import complete: $saved saved/updated, $skipped skipped (errors).");
    }
}
