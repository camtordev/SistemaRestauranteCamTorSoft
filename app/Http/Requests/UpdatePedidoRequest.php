<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePedidoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isMesero();
    }

    public function rules(): array
    {
        return [
            'mesa_id' => ['sometimes', 'integer', 'exists:mesas,id'],
            'estado' => ['sometimes', 'string', 'in:pendiente,en_preparacion,listo_servir,pendiente_pago,completado,cancelado'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ];
    }

}
