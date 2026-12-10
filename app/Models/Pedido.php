<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_EN_PREPARACION = 'en_preparacion';
    public const ESTADO_LISTO_SERVIR = 'listo_servir';
    public const ESTADO_PENDIENTE_PAGO = 'pendiente_pago';
    public const ESTADO_COMPLETADO = 'completado';
    public const ESTADO_CANCELADO = 'cancelado';

    public const IVA = 0.13;

    protected $fillable = [
        'mesa_id',
        'user_id',
        'estado',
        'subtotal',
        'impuesto',
        'total',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'impuesto' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(PedidoDetalle::class);
    }

    public function calcularTotales(): void
    {
        $this->subtotal = $this->detalles->sum(fn($d) => $d->cantidad * $d->precio_unit);
        $this->impuesto = round($this->subtotal * self::IVA, 2);
        $this->total = $this->subtotal + $this->impuesto;
        $this->save();
    }

    public function estaPendiente(): bool { return $this->estado === self::ESTADO_PENDIENTE; }
    public function estaEnPreparacion(): bool { return $this->estado === self::ESTADO_EN_PREPARACION; }
    public function estaListoServir(): bool { return $this->estado === self::ESTADO_LISTO_SERVIR; }
    public function estaPendientePago(): bool { return $this->estado === self::ESTADO_PENDIENTE_PAGO; }
    public function estaCompletado(): bool { return $this->estado === self::ESTADO_COMPLETADO; }
    public function estaCancelado(): bool { return $this->estado === self::ESTADO_CANCELADO; }

    public function puedeModificarse(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    public function puedeCancelarse(): bool
    {
        return in_array($this->estado, [self::ESTADO_PENDIENTE, self::ESTADO_EN_PREPARACION]);
    }

    public function marcarEnPreparacion(): void
    {
        $this->update(['estado' => self::ESTADO_EN_PREPARACION]);
    }

    public function marcarListoServir(): void
    {
        $this->update(['estado' => self::ESTADO_LISTO_SERVIR]);
    }

    public function marcarPendientePago(): void
    {
        $this->update(['estado' => self::ESTADO_PENDIENTE_PAGO]);
    }

    public function marcarCompletado(): void
    {
        $this->update(['estado' => self::ESTADO_COMPLETADO]);
    }

    public function marcarCancelado(): void
    {
        $this->update(['estado' => self::ESTADO_CANCELADO]);
    }
}
