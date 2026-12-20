<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\MilkSale;
use App\Models\Payment;
use App\Support\Dairy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller {
    public function index(Request $r) {
        $q=Invoice::with('customer');
        if ($r->filled('customer_id')) $q->where('customer_id',$r->get('customer_id'));
        if ($s=$r->get('search')) $q->where(fn($w)=>$w->where('invoice_no','like',"%$s%")
            ->orWhereHas('customer',fn($c)=>$c->where('name','like',"%$s%")));
        $invoices=$q->orderByDesc('invoice_date')->orderByDesc('id')->get();
        if ($r->filled('status')) $invoices=$invoices->filter(fn($i)=>$i->status===$r->get('status'))->values();
        $summary=['total'=>(float)$invoices->sum('total_amount'),
            'paid'=>(float)DB::table('payments')->whereNotNull('invoice_id')->sum('amount'),
            'count'=>$invoices->count()];
        $summary['outstanding']=$summary['total']-$summary['paid'];
        $customers=Customer::orderBy('name')->get();
        return view('invoices.index',compact('invoices','summary','customers'));
    }
    private function nextNo(): string {
        $prefix=Dairy::setting('invoice_prefix','INV');
        $seq=Invoice::count()+1;
        do { $no=$prefix.'-'.now()->format('Ym').'-'.str_pad($seq,4,'0',STR_PAD_LEFT); $seq++; }
        while (Invoice::where('invoice_no',$no)->exists());
        return $no;
    }
    /** Generate: mode=monthly (customer+month) or mode=sale (single sale) */
    public function generate(Request $r) {
        $mode=$r->input('mode','monthly');
        if ($mode==='sale') {
            $r->validate(['milk_sale_id'=>'required|exists:milk_sales,id']);
            $sale=MilkSale::findOrFail($r->input('milk_sale_id'));
            $sales=collect([$sale]); $customerId=$sale->customer_id;
            $label='Sale '.$sale->sale_date;
            $existing=DB::table('invoice_items')->where('milk_sale_id',$sale->id)->exists();
            if ($existing) return back()->withErrors(['milk_sale_id'=>'This sale is already invoiced.']);
        } else {
            $d=$r->validate(['customer_id'=>'required|exists:customers,id','month'=>'required|date_format:Y-m']);
            $start=$d['month'].'-01'; $end=date('Y-m-t',strtotime($start));
            $invoicedIds=DB::table('invoice_items')->whereNotNull('milk_sale_id')->pluck('milk_sale_id');
            $sales=MilkSale::where('customer_id',$d['customer_id'])->whereBetween('sale_date',[$start,$end])
                ->whereNotIn('id',$invoicedIds)->orderBy('sale_date')->get();
            $customerId=$d['customer_id']; $label=date('F Y',strtotime($start));
            if ($sales->isEmpty()) return back()->withErrors(['month'=>'No uninvoiced sales for this customer in that month.']);
        }
        $invoice=DB::transaction(function() use($sales,$customerId,$label){
            $inv=Invoice::create(['invoice_no'=>$this->nextNo(),'customer_id'=>$customerId,
                'invoice_date'=>now()->toDateString(),'due_date'=>now()->addDays(7)->toDateString(),
                'period_label'=>$label,'total_litres'=>$sales->sum('total_litres'),'total_amount'=>$sales->sum('amount')]);
            foreach ($sales as $s) $inv->items()->create(['milk_sale_id'=>$s->id,
                'description'=>'Milk sale '.$s->sale_date,'litres'=>$s->total_litres,
                'price_per_litre'=>$s->price_per_litre,'amount'=>$s->amount]);
            return $inv;
        });
        return redirect()->route('invoices.show',$invoice)->with('success','Invoice '.$invoice->invoice_no.' generated.');
    }
    public function show(Invoice $invoice) {
        $invoice->load(['customer','items','payments']);
        return view('invoices.show',compact('invoice'));
    }
    public function destroy(Invoice $invoice) { $invoice->delete(); return redirect()->route('invoices.index')->with('success','Invoice deleted (payments kept on customer account).'); }
    public function storePayment(Request $r) {
        $d=$r->validate(['customer_id'=>'required|exists:customers,id','invoice_id'=>'nullable|exists:invoices,id',
            'payment_date'=>'required|date','amount'=>'required|numeric|min:0.01',
            'method'=>'required|in:cash,bkash,nagad,bank','reference'=>'nullable|max:150','notes'=>'nullable']);
        Payment::create($d);
        return back()->with('success','Payment recorded.');
    }
    public function destroyPayment(Payment $payment) { $payment->delete(); return back()->with('success','Payment deleted.'); }
}
