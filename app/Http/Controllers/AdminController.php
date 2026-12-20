<?php
namespace App\Http\Controllers;
use App\Models\Setting;
use App\Models\User;
use App\Support\Dairy;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller {
    public function users() { return view('users',['users'=>User::orderBy('name')->get()]); }
    public function storeUser(Request $r) {
        $d=$r->validate(['name'=>'required|max:150','email'=>'required|email|unique:users,email',
            'phone'=>'nullable|max:30','role'=>'required|in:admin,manager,staff','password'=>'required|min:6']);
        $d['is_active']=true; User::create($d);
        return back()->with('success','User created.');
    }
    public function updateUser(Request $r, User $user) {
        $d=$r->validate(['name'=>'required|max:150',
            'email'=>['required','email',Rule::unique('users','email')->ignore($user->id)],
            'phone'=>'nullable|max:30','role'=>'required|in:admin,manager,staff','password'=>'nullable|min:6']);
        if (empty($d['password'])) unset($d['password']);
        $d['is_active']=$r->boolean('is_active');
        if ($user->id===auth()->id()) { $d['role']='admin'; $d['is_active']=true; }
        $user->update($d);
        return back()->with('success','User updated.');
    }
    public function destroyUser(User $user) {
        if ($user->id===auth()->id()) return back()->withErrors(['user'=>'You cannot delete yourself.']);
        $user->delete(); return back()->with('success','User deleted.');
    }
    public function settings() { return view('settings'); }
    public function updateSettings(Request $r) {
        $d=$r->validate(['farm_name'=>'required|max:150','farm_address'=>'nullable|max:255','farm_phone'=>'nullable|max:50',
            'currency'=>'required|max:10','default_milk_price'=>'required|numeric|min:0',
            'sessions_per_day'=>'required|in:2,3','invoice_prefix'=>'required|max:20','logo'=>'nullable|image|max:2048']);
        if ($r->hasFile('logo')) $d['logo']=$r->file('logo')->store('branding','public');
        else unset($d['logo']);
        foreach ($d as $k=>$v) Setting::updateOrCreate(['key'=>$k],['value'=>$v]);
        return back()->with('success','Settings saved.');
    }
}
