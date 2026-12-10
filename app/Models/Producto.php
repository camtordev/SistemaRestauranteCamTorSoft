<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'disponible' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function pedidoDetalles(): HasMany
    {
        return $this->hasMany(\App\Models\PedidoDetalle::class);
    }

    public function estaDisponible(): bool
    {
        return $this->disponible;
    }

    public function marcarDisponible(): void
    {
        $this->update(['disponible' => true]);
    }

    public function marcarNoDisponible(): void
    {
        $this->update(['disponible' => false]);
    }

    public function toggleDisponibilidad(): void
    {
        $this->update(['disponible' => !$this->disponible]);
    }
}
