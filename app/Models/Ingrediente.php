<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingrediente extends Model
{
    public const UNIDAD_KG = 'kg';
    public const UNIDAD_LT = 'lt';
    public const UNIDAD_PIEZA = 'pieza';
    public const UNIDAD_G = 'g';
    public const UNIDAD_ML = 'ml';

    public const UNIDADES = [
        self::UNIDAD_KG,
        self::UNIDAD_LT,
        self::UNIDAD_PIEZA,
        self::UNIDAD_G,
        self::UNIDAD_ML,
    ];

    protected $fillable = [
        'nombre',
        'descripcion',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'precio_unitario',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'stock_actual' => 'decimal:3',
            'stock_minimo' => 'decimal:3',
            'precio_unitario' => 'decimal:2',
            'disponible' => 'boolean',
        ];
    }

    public function proveedores(): BelongsToMany
    {
        return $this->belongsToMany(Proveedor::class, 'ingrediente_proveedor')
            ->withPivot('precio_compra', 'tiempo_entrega_dias')
            ->withTimestamps();
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    public function estaBajoStock(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }

    public function ajustarStock(float $cantidad, string $tipo, int $userId, ?string $observaciones = null): MovimientoInventario
    {
        $stockAnterior = $this->stock_actual;

        if ($tipo === 'entrada') {
            $this->stock_actual += abs($cantidad);
        } else {
            $this->stock_actual = max(0, $this->stock_actual - abs($cantidad));
        }

        $this->save();

        return MovimientoInventario::create([
            'ingrediente_id' => $this->id,
            'user_id' => $userId,
            'tipo' => $tipo,
            'cantidad' => abs($cantidad),
            'stock_anterior' => $stockAnterior,
            'stock_nuevo' => $this->stock_actual,
            'fecha' => now(),
            'observaciones' => $observaciones,
        ]);
    }
}