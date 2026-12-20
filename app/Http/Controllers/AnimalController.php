<?php
namespace App\Http\Controllers;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnimalController extends Controller {
    public function index(Request $r) {
        $q=Animal::query();
        if ($s=$r->get('search')) $q->where(fn($w)=>$w->where('tag','like',"%$s%")->orWhere('name','like',"%$s%")->orWhere('breed','like',"%$s%"));
        foreach (['status','type','section'] as $f) if ($r->filled($f)) $q->where($f,$r->get($f));
        $animals=$q->orderBy('tag')->paginate(24)->withQueryString();
        $counts=DB::table('animals')->select('status',DB::raw('COUNT(*) c'))->groupBy('status')->pluck('c','status');
        $sections=Animal::whereNotNull('section')->distinct()->pluck('section');
        return view('animals.index',compact('animals','counts','sections'));
    }
    private function validated(Request $r, $id=null): array {
        return $r->validate([
            'tag'=>['required','max:50',Rule::unique('animals','tag')->ignore($id)],
            'name'=>'nullable|max:100','breed'=>'nullable|max:100',
            'type'=>'required|in:cow,buffalo','dob'=>'nullable|date','gender'=>'required|in:female,male',
            'status'=>'required|in:milking,dry,pregnant,calf,sold,dead',
            'section'=>'nullable|max:100','purchase_date'=>'nullable|date','purchase_price'=>'nullable|numeric|min:0',
            'mother_tag'=>'nullable|max:50','father_tag'=>'nullable|max:50','last_calving_date'=>'nullable|date',
            'notes'=>'nullable','photo'=>'nullable|image|max:4096',
        ]);
    }
    public function store(Request $r) {
        $data=$this->validated($r);
        if ($r->hasFile('photo')) $data['photo']=$r->file('photo')->store('animals','public');
        Animal::create($data);
        return back()->with('success','Animal added.');
    }
    public function update(Request $r, Animal $animal) {
        $data=$this->validated($r,$animal->id);
        if ($r->hasFile('photo')) $data['photo']=$r->file('photo')->store('animals','public');
        else unset($data['photo']);
        $animal->update($data);
        return back()->with('success','Animal updated.');
    }
    public function destroy(Animal $animal) { $animal->delete(); return redirect()->route('animals.index')->with('success','Animal deleted.'); }
    public function show(Animal $animal) {
        $records=$animal->milkRecords()->orderByDesc('record_date')->limit(60)->get();
        $chart=$records->take(30)->reverse()->map(fn($m)=>['label'=>date('d M',strtotime($m->record_date)),'value'=>(float)$m->total])->values()->all();
        $breeding=DB::table('breeding_records')->where('animal_id',$animal->id)->orderByDesc('event_date')->get();
        $health=DB::table('health_records')->where('animal_id',$animal->id)->orderByDesc('record_date')->get();
        $weights=DB::table('weight_records')->where('animal_id',$animal->id)->orderBy('record_date')->get();
        $weightChart=$weights->map(fn($w)=>['label'=>date('d M',strtotime($w->record_date)),'value'=>(float)$w->weight_kg])->all();
        $scores=DB::table('body_scores')->where('animal_id',$animal->id)->orderByDesc('score_date')->get();
        $summary=[
            'total30'=>(float)$animal->milkRecords()->where('record_date','>=',now()->subDays(29)->toDateString())->sum('total'),
            'avg30'=>(float)$animal->milkRecords()->where('record_date','>=',now()->subDays(29)->toDateString())->avg('total'),
            'today'=>$animal->milkRecords()->where('record_date',now()->toDateString())->first(),
            'dim'=>$animal->last_calving_date? now()->diffInDays($animal->last_calving_date):null,
        ];
        return view('animals.show',compact('animal','records','chart','breeding','health','weights','weightChart','scores','summary'));
    }
}
