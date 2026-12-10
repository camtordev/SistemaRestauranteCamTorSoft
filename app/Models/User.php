<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CAJERO = 'cajero';
    public const ROLE_MESERO = 'mesero';
    public const ROLE_COCINA = 'cocina';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_CAJERO,
        self::ROLE_MESERO,
        self::ROLE_COCINA,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(\App\Models\Pedido::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCajero(): bool
    {
        return $this->role === self::ROLE_CAJERO;
    }

    public function isMesero(): bool
    {
        return $this->role === self::ROLE_MESERO;
    }

    public function isCocina(): bool
    {
        return $this->role === self::ROLE_COCINA;
    }

    public function isActive(): bool
    {
        return $this->active;
    }
}