<?php

namespace App\Http\Requests;

use App\Models\Ingrediente;
use Illuminate\Foundation\Http\FormRequest;

class StoreIngredienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'unidad_medida' => ['required', 'string', 'in:' . implode(',', Ingrediente::UNIDADES)],
            'stock_actual' => ['nullable', 'numeric', 'min:0'],
            'stock_minimo' => ['nullable', 'numeric', 'min:0'],
            'precio_unitario' => ['nullable', 'numeric', 'min:0'],
            'disponible' => ['sometimes', 'boolean'],
        ];
    }
}