<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePedidoRequest extends FormRequest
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
            'mesa_id' => ['required', 'integer', 'exists:mesas,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'mesa_id.required' => 'Debes seleccionar una mesa.',
            'mesa_id.exists' => 'La mesa seleccionada no existe.',
        ];
    }

}
