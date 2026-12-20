<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles) {
        $u=$request->user();
        if (!$u) return redirect()->route('login');
        if (!$u->is_active) { auth()->logout(); return redirect()->route('login')->withErrors(['email'=>'Your account is deactivated.']); }
        if ($roles && !in_array($u->role,$roles)) abort(403,'You do not have permission for this action.');
        return $next($request);
    }
}
