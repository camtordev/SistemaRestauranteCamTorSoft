<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    public const ESTADO_LIBRE = 'libre';
    public const ESTADO_OCUPADA = 'ocupada';
    public const ESTADO_RESERVADA = 'reservada';

    public const ZONA_INTERIOR = 'interior';
    public const ZONA_EXTERIOR = 'exterior';
    public const ZONA_BAR = 'bar';

    protected $fillable = [
        'numero',
        'capacidad',
        'zona',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'capacidad' => 'integer',
        ];
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function estaLibre(): bool
    {
        return $this->estado === self::ESTADO_LIBRE;
    }

    public function estaOcupada(): bool
    {
        return $this->estado === self::ESTADO_OCUPADA;
    }

    public function estaReservada(): bool
    {
        return $this->estado === self::ESTADO_RESERVADA;
    }

    public function marcarOcupada(): void
    {
        $this->update(['estado' => self::ESTADO_OCUPADA]);
    }

    public function marcarLibre(): void
    {
        $this->update(['estado' => self::ESTADO_LIBRE]);
    }

    public function marcarReservada(): void
    {
        $this->update(['estado' => self::ESTADO_RESERVADA]);
    }
}
