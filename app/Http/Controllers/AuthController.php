<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function showLogin() { return auth()->check() ? redirect()->route('dashboard') : view('auth.login'); }
    public function login(Request $r) {
        $data=$r->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($data, $r->boolean('remember'))) {
            return back()->withErrors(['email'=>'Invalid email or password.'])->onlyInput('email');
        }
        if (!auth()->user()->is_active) { Auth::logout(); return back()->withErrors(['email'=>'Your account is deactivated.']); }
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'))->with('success','Welcome back, '.auth()->user()->name.'!');
    }
    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login')->with('success','Logged out.');
    }
}
