<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\MilkSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller {
    public function index(Request $r) {
        $from=$r->get('from',now()->startOfMonth()->toDateString()); $to=$r->get('to',now()->toDateString());
        $q=MilkSale::with('customer')->whereBetween('sale_date',[$from,$to]);
        if ($r->filled('customer_id')) $q->where('customer_id',$r->get('customer_id'));
        if ($s=$r->get('search')) $q->whereHas('customer',fn($w)=>$w->where('name','like',"%$s%")->orWhere('phone','like',"%$s%"));
        $sales=$q->orderByDesc('sale_date')->get();
        // Payment status per customer balance allocation (FIFO by date): simplified per-sale via invoiced payments is complex;
        // status shown from customer's overall paid ratio is misleading, so compute FIFO allocation.
        $paidByCustomer=DB::table('payments')->groupBy('customer_id')->select('customer_id',DB::raw('SUM(amount) paid'))->pluck('paid','customer_id');
        $allByCustomer=MilkSale::orderBy('sale_date')->orderBy('id')->get()->groupBy('customer_id');
        $statusById=[];
        foreach ($allByCustomer as $cid=>$list) {
            $pool=(float)($paidByCustomer[$cid]??0);
            foreach ($list as $sale) {
                if ($pool>=$sale->amount-0.009) { $statusById[$sale->id]='paid'; $pool-=$sale->amount; }
                elseif ($pool>0.009) { $statusById[$sale->id]='partial'; $pool=0; }
                else $statusById[$sale->id]='unpaid';
            }
        }
        if ($r->filled('status')) $sales=$sales->filter(fn($s)=>($statusById[$s->id]??'')===$r->get('status'))->values();
        $summary=['litres'=>(float)$sales->sum('total_litres'),'amount'=>(float)$sales->sum('amount'),'count'=>$sales->count()];
        $customers=Customer::where('status','active')->orderBy('name')->get();
        $produced=(float)DB::table('milk_records')->whereBetween('record_date',[$from,$to])->sum('total');
        return view('sales.index',compact('sales','summary','customers','from','to','statusById','produced'));
    }
    private function validated(Request $r): array {
        $d=$r->validate(['customer_id'=>'required|exists:customers,id','sale_date'=>'required|date',
            'session1'=>'nullable|numeric|min:0','session2'=>'nullable|numeric|min:0','session3'=>'nullable|numeric|min:0',
            'price_per_litre'=>'required|numeric|min:0','fixed_price'=>'nullable|boolean',
            'pickup_details'=>'nullable|max:255','temperature'=>'nullable|numeric|min:-5|max:40',
            'sample_id'=>'nullable|max:100','notes'=>'nullable']);
        $d['fixed_price']=$r->boolean('fixed_price');
        $d['total_litres']=round((float)($d['session1']??0)+(float)($d['session2']??0)+(float)($d['session3']??0),2);
        $d['amount']=round($d['total_litres']*$d['price_per_litre'],2);
        return $d;
    }
    public function store(Request $r) { MilkSale::create($this->validated($r)); return back()->with('success','Milk sale recorded.'); }
    public function update(Request $r, MilkSale $sale) { $sale->update($this->validated($r)); return back()->with('success','Sale updated.'); }
    public function destroy(MilkSale $sale) { $sale->delete(); return back()->with('success','Sale deleted.'); }
    public function export(Request $r) {
        $from=$r->get('from',now()->startOfMonth()->toDateString()); $to=$r->get('to',now()->toDateString());
        $rows=MilkSale::with('customer')->whereBetween('sale_date',[$from,$to])->orderBy('sale_date')->get();
        $csv="Date,Customer,Session1,Session2,Session3,Total Litres,Price/Litre,Amount\n";
        foreach ($rows as $s) $csv.=implode(',',[$s->sale_date,'"'.str_replace('"','""',$s->customer->name).'"',
            $s->session1,$s->session2,$s->session3,$s->total_litres,$s->price_per_litre,$s->amount])."\n";
        return response($csv,200,['Content-Type'=>'text/csv','Content-Disposition'=>'attachment; filename="milk-sales-'.$from.'-'.$to.'.csv"']);
    }
}
