<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PedidoDetalle extends Model
{
    protected $table = 'pedido_detalles';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_EN_PREPARACION = 'en_preparacion';
    public const ESTADO_LISTO = 'listo';

    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unit',
        'observaciones',
        'estado_cocina',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precio_unit' => 'decimal:2',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function getSubtotal(): float
    {
        return $this->cantidad * $this->precio_unit;
    }

    public function marcarEnPreparacion(): void
    {
        $this->update(['estado_cocina' => self::ESTADO_EN_PREPARACION]);
    }

    public function marcarListo(): void
    {
        $this->update(['estado_cocina' => self::ESTADO_LISTO]);
    }
}
