<?php
namespace App\Http\Controllers;
use App\Support\Dairy;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function index() {
        $today=now()->toDateString();
        $milking=DB::table('animals')->where('status','milking')->count();
        $todayRecs=DB::table('milk_records')->where('record_date',$today);
        $todayMilk=(float)(clone $todayRecs)->sum('total');
        $recorded=(clone $todayRecs)->count();
        $monthStart=now()->startOfMonth()->toDateString();
        $monthRevenue=(float)DB::table('milk_sales')->where('sale_date','>=',$monthStart)->sum('amount');
        $outstanding=(float)DB::table('milk_sales')->sum('amount')-(float)DB::table('payments')->sum('amount');
        $trend=[];
        for ($i=13;$i>=0;$i--) {
            $d=now()->subDays($i);
            $trend[]=['label'=>$d->format('d M'),'value'=>(float)DB::table('milk_records')->where('record_date',$d->toDateString())->sum('total')];
        }
        $stats=[
            'today_milk'=>$todayMilk,'milking'=>$milking,'recorded'=>$recorded,'missing'=>max(0,$milking-$recorded),
            'avg_animal'=>$recorded? $todayMilk/$recorded:0,
            'month_revenue'=>$monthRevenue,'outstanding'=>$outstanding,
            'total_animals'=>DB::table('animals')->whereNotIn('status',['sold','dead'])->count(),
            'customers'=>DB::table('customers')->where('status','active')->count(),
            'month_milk'=>(float)DB::table('milk_records')->where('record_date','>=',$monthStart)->sum('total'),
        ];
        $top=DB::table('milk_records')->join('animals','animals.id','=','milk_records.animal_id')
            ->where('record_date','>=',now()->subDays(29)->toDateString())
            ->groupBy('animals.id','animals.tag','animals.name')
            ->select('animals.tag','animals.name',DB::raw('SUM(total) as total'),DB::raw('AVG(total) as avg_daily'))
            ->orderByDesc('total')->limit(5)->get();
        return view('dashboard',compact('stats','trend','top')+['alerts'=>Dairy::alerts()]);
    }
}
