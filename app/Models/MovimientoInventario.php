<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    public const TIPO_ENTRADA = 'entrada';
    public const TIPO_SALIDA = 'salida';

    protected $table = 'movimiento_inventarios';

    protected $fillable = [
        'ingrediente_id',
        'user_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'fecha',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:3',
            'stock_anterior' => 'decimal:3',
            'stock_nuevo' => 'decimal:3',
            'fecha' => 'datetime',
        ];
    }

    public function ingrediente(): BelongsTo
    {
        return $this->belongsTo(Ingrediente::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}