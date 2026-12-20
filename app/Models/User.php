<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
    protected $guarded=[];
    protected $hidden=['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean']; }
    public function isAdmin(): bool { return $this->role==='admin'; }
    public function canManage(): bool { return in_array($this->role,['admin','manager']); }
}
