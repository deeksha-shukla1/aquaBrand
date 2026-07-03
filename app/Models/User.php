<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'mobile', 'role', 'password', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSales(): bool
    {
        return $this->role === 'sales_executive';
    }

    public function isAccounts(): bool
    {
        return $this->role === 'accounts_executive';
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'admin' => 'Administrator',
            'sales_executive' => 'Sales Executive',
            'accounts_executive' => 'Accounts Executive',
            default => ucfirst($this->role),
        };
    }
}
