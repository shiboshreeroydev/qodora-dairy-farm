<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Config-driven real CRUD for sidebar modules.
 * Each field: [name,label,type,options?/source?]
 * type: text|number|date|select|textarea|animal|feed_item|inventory_item
 */
class ModuleController extends Controller {
    public static function modules(): array {
        return [
        'scoring'=>['title'=>'Scoring System','icon'=>'fa-star','table'=>'body_scores','order'=>'score_date',
            'desc'=>'Body Condition Score (1.00–5.00) per animal. Ideal milking cow: 2.75–3.25.',
            'fields'=>[['animal_id','Animal','animal'],['score_date','Date','date'],['score','BCS Score (1-5)','number'],['scorer','Scorer','text'],['notes','Notes','textarea']],
            'rules'=>['score'=>'required|numeric|min:1|max:5']],
        'weight'=>['title'=>'Animal Weight','icon'=>'fa-weight-scale','table'=>'weight_records','order'=>'record_date',
            'desc'=>'Weight records (kg) with gain tracking per animal.',
            'fields'=>[['animal_id','Animal','animal'],['record_date','Date','date'],['weight_kg','Weight (kg)','number'],['notes','Notes','textarea']],
            'rules'=>['weight_kg'=>'required|numeric|min:1']],
        'crops'=>['title'=>'Crops Management','icon'=>'fa-wheat-awn','table'=>'crops','order'=>'sowing_date',
            'desc'=>'Fodder/crop plots: sowing, harvest, yield and cost.',
            'fields'=>[['name','Crop Name','text'],['plot','Plot','text'],['area_decimal','Area (decimal)','number'],['sowing_date','Sowing Date','date'],['expected_harvest','Expected Harvest','date'],['harvest_date','Harvest Date','date'],['yield_kg','Yield (kg)','number'],['cost','Cost','number'],['status','Status','select',['planned','growing','harvested','failed']],['notes','Notes','textarea']],
            'rules'=>['name'=>'required|max:150']],
        'finances'=>['title'=>'Farm Finances','icon'=>'fa-money-bill-trend-up','table'=>'finances','order'=>'entry_date',
            'desc'=>'Income & expense ledger with monthly summary.',
            'fields'=>[['entry_date','Date','date'],['type','Type','select',['income','expense']],['category','Category','select',['Milk Sales','Animal Sale','Feed','Medicine','Labour','Electricity','Transport','Equipment','Rent','Other']],['amount','Amount','number'],['description','Description','text'],['payment_method','Payment Method','select',['cash','bkash','nagad','bank']],['notes','Notes','textarea']],
            'rules'=>['type'=>'required|in:income,expense','category'=>'required','amount'=>'required|numeric|min:0.01']],
        'feed'=>['title'=>'Feed Management','icon'=>'fa-bowl-food','table'=>'feed_items','order'=>'name',
            'desc'=>'Feed stock, stock in/out and daily rations. Low-stock items are highlighted.',
            'fields'=>[['name','Feed Name','text'],['unit','Unit','select',['kg','bag','bundle','litre']],['stock_qty','Opening Stock','number'],['reorder_level','Reorder Level','number'],['cost_per_unit','Cost / Unit','number'],['notes','Notes','textarea']],
            'rules'=>['name'=>'required|max:150'],
            'sub'=>[
              'transactions'=>['title'=>'Feed Stock In / Out','table'=>'feed_transactions','order'=>'tx_date',
                'fields'=>[['feed_item_id','Feed Item','feed_item'],['tx_date','Date','date'],['type','Type','select',['in','out']],['qty','Quantity','number'],['cost','Cost (if purchase)','number'],['reference','Reference','text']],
                'rules'=>['qty'=>'required|numeric|min:0.01','type'=>'required|in:in,out']],
              'rations'=>['title'=>'Daily Rations','table'=>'feed_rations','order'=>'id',
                'fields'=>[['animal_id','Animal (optional)','animal_optional'],['group_name','Group (e.g. Milking)','text'],['feed_item_id','Feed Item','feed_item'],['qty_per_day','Qty / Day','number'],['start_date','Start Date','date'],['notes','Notes','textarea']],
                'rules'=>['qty_per_day'=>'required|numeric|min:0.01']],
            ]],
        'inventory'=>['title'=>'Inventory','icon'=>'fa-boxes-stacked','table'=>'inventory_items','order'=>'name',
            'desc'=>'Farm inventory items and stock transactions.',
            'fields'=>[['name','Item Name','text'],['category','Category','select',['Medicine','Equipment','Cleaning','Packaging','Tools','Other']],['unit','Unit','select',['pcs','kg','litre','box','bottle']],['stock_qty','Opening Stock','number'],['reorder_level','Reorder Level','number'],['unit_cost','Unit Cost','number'],['notes','Notes','textarea']],
            'rules'=>['name'=>'required|max:150'],
            'sub'=>[
              'transactions'=>['title'=>'Stock Transactions','table'=>'inventory_transactions','order'=>'tx_date',
                'fields'=>[['inventory_item_id','Item','inventory_item'],['tx_date','Date','date'],['type','Type','select',['in','out']],['qty','Quantity','number'],['reference','Reference','text']],
                'rules'=>['qty'=>'required|numeric|min:0.01','type'=>'required|in:in,out']],
            ]],
        'breeding'=>['title'=>'Breeding','icon'=>'fa-heart-pulse','table'=>'breeding_records','order'=>'event_date',
            'desc'=>'Heat, insemination (AI), pregnancy check, calving and dry-off. Expected calving = AI date + 283 days.',
            'fields'=>[['animal_id','Animal','animal'],['event_type','Event','select',['heat','insemination','pregnancy_check','calving','dry_off']],['event_date','Date','date'],['sire','Sire / Semen','text'],['result','Result','select',['','pregnant','not_pregnant','male_calf','female_calf']],['expected_calving_date','Expected Calving (auto for AI)','date'],['notes','Notes','textarea']],
            'rules'=>['event_type'=>'required']],
        'health'=>['title'=>'Health & Vaccination','icon'=>'fa-kit-medical','table'=>'health_records','order'=>'record_date',
            'desc'=>'Treatments (with milk-withdrawal days), vaccination schedule, deworming and mastitis records.',
            'fields'=>[['animal_id','Animal','animal'],['record_type','Type','select',['treatment','vaccination','deworming','mastitis']],['record_date','Date','date'],['title','Title (disease/vaccine)','text'],['medicine','Medicine','text'],['dosage','Dosage','text'],['vet','Vet / Provider','text'],['withdrawal_days','Milk Withdrawal (days)','number'],['next_due_date','Next Due Date','date'],['notes','Notes','textarea']],
            'rules'=>['record_type'=>'required','title'=>'required|max:200']],
        ];
    }
    private function cfg(string $module, ?string $sub=null): array {
        $all=self::modules();
        abort_unless(isset($all[$module]),404);
        if ($sub) { abort_unless(isset($all[$module]['sub'][$sub]),404); return $all[$module]['sub'][$sub]+['parent'=>$module]; }
        return $all[$module];
    }
    private function lookups(): array {
        return [
            'animals'=>DB::table('animals')->whereNotIn('status',['sold','dead'])->orderBy('tag')->get(),
            'feed_items'=>DB::table('feed_items')->orderBy('name')->get(),
            'inventory_items'=>DB::table('inventory_items')->orderBy('name')->get(),
        ];
    }
    public function index(Request $r, string $module) {
        $cfg=$this->cfg($module);
        $q=DB::table($cfg['table']);
        // join animal tag where applicable
        $hasAnimal=collect($cfg['fields'])->contains(fn($f)=>$f[0]==='animal_id');
        if ($hasAnimal) $q->leftJoin('animals','animals.id','=',$cfg['table'].'.animal_id')
            ->select($cfg['table'].'.*','animals.tag as animal_tag','animals.name as animal_name');
        if ($s=$r->get('search')) {
            $q->where(function($w) use($cfg,$s,$hasAnimal){
                foreach ($cfg['fields'] as $f) if (in_array($f[2],['text','select']))
                    $w->orWhere($cfg['table'].'.'.$f[0],'like',"%$s%");
                if ($hasAnimal) $w->orWhere('animals.tag','like',"%$s%");
            });
        }
        $rows=$q->orderByDesc($cfg['table'].'.'.$cfg['order'])->limit(300)->get();
        $extra=[];
        if ($module==='finances') {
            $m=now()->format('Y-m');
            $extra['month_income']=(float)DB::table('finances')->where('type','income')->where('entry_date','like',"$m%")->sum('amount')
                +(float)DB::table('milk_sales')->where('sale_date','like',"$m%")->sum('amount');
            $extra['month_expense']=(float)DB::table('finances')->where('type','expense')->where('entry_date','like',"$m%")->sum('amount');
            $extra['balance']=$extra['month_income']-$extra['month_expense'];
            $extra['by_category']=DB::table('finances')->where('entry_date','like',"$m%")
                ->groupBy('type','category')->select('type','category',DB::raw('SUM(amount) total'))->get();
        }
        if ($module==='weight') {
            $extra['latest']=DB::table('weight_records')->join('animals','animals.id','=','weight_records.animal_id')
                ->select('animals.tag','animals.name',DB::raw('MAX(record_date) last_date'))->groupBy('animals.id','animals.tag','animals.name')->get()
                ->map(function($a){ $recs=DB::table('weight_records')->join('animals','animals.id','=','weight_records.animal_id')
                    ->where('animals.tag',$a->tag)->orderByDesc('record_date')->limit(2)->pluck('weight_kg');
                    $a->latest=$recs[0]??null; $a->gain=isset($recs[1])? $recs[0]-$recs[1]:null; return $a; });
            $first=DB::table('animals')->whereNotIn('status',['sold','dead'])->orderBy('tag')->first();
            $extra['chart_animal']=$first;
            $extra['chart']=$first? DB::table('weight_records')->where('animal_id',$first->id)->orderBy('record_date')->get()
                ->map(fn($w)=>['label'=>date('d M',strtotime($w->record_date)),'value'=>(float)$w->weight_kg])->all():[];
        }
        if ($module==='health') {
            $extra['due']=DB::table('health_records')->join('animals','animals.id','=','health_records.animal_id')
                ->whereNotNull('next_due_date')->where('next_due_date','<=',now()->addDays(14)->toDateString())
                ->orderBy('next_due_date')->select('health_records.*','animals.tag')->get();
            $extra['withdrawal']=DB::table('health_records')->join('animals','animals.id','=','health_records.animal_id')
                ->where('withdrawal_days','>',0)
                ->whereRaw("date(record_date, '+' || withdrawal_days || ' days') >= ?",[now()->toDateString()])
                ->select('health_records.*','animals.tag')->get();
        }
        if ($module==='breeding') {
            $extra['upcoming']=DB::table('breeding_records')->join('animals','animals.id','=','breeding_records.animal_id')
                ->whereNotNull('expected_calving_date')->where('expected_calving_date','>=',now()->toDateString())
                ->orderBy('expected_calving_date')->select('breeding_records.*','animals.tag')->limit(10)->get();
        }
        $subs=[];
        foreach (($cfg['sub']??[]) as $key=>$subCfg) {
            $sq=DB::table($subCfg['table']);
            if ($key==='transactions' && $module==='feed')
                $sq->leftJoin('feed_items','feed_items.id','=','feed_transactions.feed_item_id')
                   ->select('feed_transactions.*','feed_items.name as item_name','feed_items.unit');
            if ($key==='transactions' && $module==='inventory')
                $sq->leftJoin('inventory_items','inventory_items.id','=','inventory_transactions.inventory_item_id')
                   ->select('inventory_transactions.*','inventory_items.name as item_name','inventory_items.unit');
            if ($key==='rations')
                $sq->leftJoin('feed_items','feed_items.id','=','feed_rations.feed_item_id')
                   ->leftJoin('animals','animals.id','=','feed_rations.animal_id')
                   ->select('feed_rations.*','feed_items.name as item_name','feed_items.unit','animals.tag as animal_tag');
            $subs[$key]=['cfg'=>$subCfg,'rows'=>$sq->orderByDesc($subCfg['table'].'.'.$subCfg['order'])->limit(100)->get()];
        }
        return view('modules.index',compact('module','cfg','rows','extra','subs')+$this->lookups());
    }
    private function validated(Request $r, array $cfg): array {
        $rules=[];
        foreach ($cfg['fields'] as $f) {
            $rules[$f[0]]=match($f[2]) {
                'date'=>'nullable|date','number'=>'nullable|numeric',
                'animal'=>'required|exists:animals,id','animal_optional'=>'nullable|exists:animals,id',
                'feed_item'=>'required|exists:feed_items,id','inventory_item'=>'required|exists:inventory_items,id',
                default=>'nullable|max:500',
            };
        }
        foreach (($cfg['rules']??[]) as $k=>$v) $rules[$k]=$v;
        $data=$r->validate($rules);
        foreach ($data as $k=>$v) if ($v==='') $data[$k]=null;
        return $data;
    }
    private function afterSave(string $module, ?string $sub, array $data, ?array $old=null): void {
        // stock adjustments
        if ($sub==='transactions' && in_array($module,['feed','inventory'])) {
            $itemTable=$module==='feed'?'feed_items':'inventory_items';
            $fk=$module==='feed'?'feed_item_id':'inventory_item_id';
            if ($old) { // reverse old
                $delta=$old['type']==='in'? -$old['qty']:$old['qty'];
                DB::table($itemTable)->where('id',$old[$fk])->increment('stock_qty',$delta);
            }
            $delta=$data['type']==='in'? $data['qty']:-$data['qty'];
            DB::table($itemTable)->where('id',$data[$fk])->increment('stock_qty',$delta);
        }
        if ($module==='breeding' && !$sub) {
            if (($data['event_type']??'')==='calving') {
                DB::table('animals')->where('id',$data['animal_id'])->update([
                    'last_calving_date'=>$data['event_date'],'status'=>'milking','updated_at'=>now()]);
            }
            if (($data['event_type']??'')==='dry_off') {
                DB::table('animals')->where('id',$data['animal_id'])->update(['status'=>'dry','updated_at'=>now()]);
            }
            if (($data['event_type']??'')==='pregnancy_check' && ($data['result']??'')==='pregnant') {
                DB::table('animals')->where('id',$data['animal_id'])->where('status','!=','milking')
                    ->update(['status'=>'pregnant','updated_at'=>now()]);
            }
        }
    }
    public function store(Request $r, string $module, ?string $sub=null) {
        $cfg=$this->cfg($module,$sub); $data=$this->validated($r,$cfg);
        if ($module==='breeding' && !$sub && ($data['event_type']??'')==='insemination' && empty($data['expected_calving_date']))
            $data['expected_calving_date']=date('Y-m-d',strtotime($data['event_date'].' +283 days'));
        $data['created_at']=now(); $data['updated_at']=now();
        DB::table($cfg['table'])->insert($data);
        $this->afterSave($module,$sub,$data);
        return back()->with('success',$cfg['title'].' record saved.');
    }
    public function update(Request $r, string $module, $id, ?string $sub=null) {
        // route order: module/{module}/{id} and module/{module}/sub/{sub}/{id} handled by separate methods below
        $cfg=$this->cfg($module,$sub); $data=$this->validated($r,$cfg);
        $old=(array)DB::table($cfg['table'])->find($id);
        $data['updated_at']=now();
        DB::table($cfg['table'])->where('id',$id)->update($data);
        $this->afterSave($module,$sub,$data,$old);
        return back()->with('success',$cfg['title'].' record updated.');
    }
    public function updateSub(Request $r, string $module, string $sub, $id) { return $this->update($r,$module,$id,$sub); }
    public function destroy(string $module, $id, ?string $sub=null) {
        $cfg=$this->cfg($module,$sub);
        $old=(array)DB::table($cfg['table'])->find($id);
        DB::table($cfg['table'])->where('id',$id)->delete();
        if ($sub==='transactions' && $old) { // reverse stock
            $itemTable=$module==='feed'?'feed_items':'inventory_items';
            $fk=$module==='feed'?'feed_item_id':'inventory_item_id';
            $delta=$old['type']==='in'? -$old['qty']:$old['qty'];
            DB::table($itemTable)->where('id',$old[$fk])->increment('stock_qty',$delta);
        }
        return back()->with('success','Record deleted.');
    }
    public function destroySub(string $module, string $sub, $id) { return $this->destroy($module,$id,$sub); }
    public function storeSub(Request $r, string $module, string $sub) { return $this->store($r,$module,$sub); }
}
