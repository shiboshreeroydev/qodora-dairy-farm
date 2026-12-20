<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller {
    public function index(Request $r) {
        $from=$r->get('from',now()->startOfMonth()->toDateString()); $to=$r->get('to',now()->toDateString());
        $q=Customer::query();
        if ($s=$r->get('search')) $q->where(fn($w)=>$w->where('name','like',"%$s%")->orWhere('phone','like',"%$s%"));
        foreach (['type','status'] as $f) if ($r->filled($f)) $q->where($f,$r->get($f));
        $customers=$q->orderBy('name')->get()->map(function($c) use($from,$to){
            $c->period_litres=(float)DB::table('milk_sales')->where('customer_id',$c->id)->whereBetween('sale_date',[$from,$to])->sum('total_litres');
            $c->period_revenue=(float)DB::table('milk_sales')->where('customer_id',$c->id)->whereBetween('sale_date',[$from,$to])->sum('amount');
            $c->balance_calc=(float)DB::table('milk_sales')->where('customer_id',$c->id)->sum('amount')
                -(float)DB::table('payments')->where('customer_id',$c->id)->sum('amount');
            return $c; });
        $summary=['total'=>Customer::count(),
            'litres'=>(float)DB::table('milk_sales')->whereBetween('sale_date',[$from,$to])->sum('total_litres'),
            'revenue'=>(float)DB::table('milk_sales')->whereBetween('sale_date',[$from,$to])->sum('amount'),
            'outstanding'=>(float)DB::table('milk_sales')->sum('amount')-(float)DB::table('payments')->sum('amount')];
        return view('customers.index',compact('customers','summary','from','to'));
    }
    private function validated(Request $r): array {
        return $r->validate(['name'=>'required|max:150','phone'=>'nullable|max:30','address'=>'nullable',
            'type'=>'required|in:household,shop,dairy,company','status'=>'required|in:active,inactive',
            'default_price'=>'nullable|numeric|min:0','notes'=>'nullable']);
    }
    public function store(Request $r) { Customer::create($this->validated($r)); return back()->with('success','Customer added.'); }
    public function update(Request $r, Customer $customer) { $customer->update($this->validated($r)); return back()->with('success','Customer updated.'); }
    public function destroy(Customer $customer) { $customer->delete(); return redirect()->route('customers.index')->with('success','Customer deleted.'); }
    public function show(Customer $customer) {
        $sales=$customer->sales()->orderByDesc('sale_date')->get();
        $invoices=$customer->invoices()->orderByDesc('invoice_date')->get();
        $payments=$customer->payments()->orderByDesc('payment_date')->get();
        $summary=['litres'=>(float)$sales->sum('total_litres'),'revenue'=>(float)$sales->sum('amount'),
            'paid'=>(float)$payments->sum('amount')];
        $summary['balance']=$summary['revenue']-$summary['paid'];
        return view('customers.show',compact('customer','sales','invoices','payments','summary'));
    }
}
