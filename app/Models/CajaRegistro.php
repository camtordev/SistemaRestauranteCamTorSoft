<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CajaRegistro extends Model
{
    public const ESTADO_ABIERTA = 'abierta';
    public const ESTADO_CERRADA = 'cerrada';

    protected $table = 'caja_registros';

    protected $fillable = [
        'user_id',
        'fecha_apertura',
        'fecha_cierre',
        'monto_inicial',
        'monto_final',
        'total_ventas',
        'numero_transacciones',
        'estado',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'monto_inicial' => 'decimal:2',
            'monto_final' => 'decimal:2',
            'total_ventas' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cerrar(float $montoFinal): void
    {
        $this->update([
            'fecha_cierre' => now(),
            'monto_final' => $montoFinal,
            'estado' => self::ESTADO_CERRADA,
        ]);
    }

    public function agregarVenta(float $monto, int $transacciones = 1): void
    {
        $this->update([
            'total_ventas' => $this->total_ventas + $monto,
            'numero_transacciones' => $this->numero_transacciones + $transacciones,
        ]);
    }
}