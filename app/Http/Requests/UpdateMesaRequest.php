<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMesaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $mesaId = $this->route('mesa')?->id ?? $this->route('mesa');

        return [
            'numero' => ['required', 'string', 'max:10', 'unique:mesas,numero,' . $mesaId],
            'capacidad' => ['required', 'integer', 'min:1', 'max:50'],
            'zona' => ['required', 'string', 'in:interior,exterior,bar'],
            'estado' => ['sometimes', 'string', 'in:libre,ocupada,reservada'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $mesa = $this->route('mesa');
            if ($mesa && $mesa->estaOcupada() && $this->filled('estado') && $this->input('estado') !== 'ocupada') {
                $validator->errors()->add('estado', 'No se puede cambiar el estado de una mesa que est\u{00E1} ocupada.');
            }
        });
    }
}
