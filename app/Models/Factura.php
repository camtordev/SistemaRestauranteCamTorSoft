<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Factura extends Model
{
    public const METODO_EFECTIVO = 'efectivo';
    public const METODO_TARJETA = 'tarjeta';
    public const METODO_MIXTO = 'mixto';

    public const METODOS_PAGO = [
        self::METODO_EFECTIVO,
        self::METODO_TARJETA,
        self::METODO_MIXTO,
    ];

    public const ESTADO_EMITIDA = 'emitida';
    public const ESTADO_ANULADA = 'anulada';

    protected $fillable = [
        'pedido_id',
        'numero_factura',
        'fecha',
        'subtotal',
        'impuesto',
        'total',
        'metodo_pago',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'subtotal' => 'decimal:2',
            'impuesto' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public static function generarNumeroFactura(): string
    {
        $fecha = now()->format('Ymd');
        $ultima = static::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        $secuencial = $ultima ? ((int) substr($ultima->numero_factura, -4)) + 1 : 1;

        return 'FAC-' . $fecha . '-' . str_pad($secuencial, 4, '0', STR_PAD_LEFT);
    }
}