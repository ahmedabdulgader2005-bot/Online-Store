<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed']; // يشفّر كلمة السر تلقائياً
    }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isMarketer(): bool { return $this->role === 'marketer'; }

    public function orders() { return $this->hasMany(Order::class); }
}
