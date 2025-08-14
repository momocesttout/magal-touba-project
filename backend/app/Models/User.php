<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
       // 'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Relations
    public function pelerin()
    {
        return $this->hasOne(Pelerin::class);
    }

    public function notifications_envoyees()
    {
        return $this->hasMany(Notification::class, 'expediteur_id');
    }

    // Méthodes utilitaires
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPelerin()
    {
        return $this->role === 'pelerin';
    }

    public function isGuide()
    {
        return $this->role === 'guide';
    }
}