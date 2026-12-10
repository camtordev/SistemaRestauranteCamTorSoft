<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMesaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'numero' => ['required', 'string', 'max:10', 'unique:mesas,numero'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:50'],
            'zona' => ['required', 'string', 'in:interior,exterior,bar'],
            'estado' => ['sometimes', 'string', 'in:libre,ocupada,reservada'],
        ];
    }
}
