<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'orden',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'orden' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function getProductosActivos(): HasMany
    {
        return $this->productos()->where('disponible', true);
    }
}
