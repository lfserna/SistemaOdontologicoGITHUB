<?php

namespace App\Modulos\Configuracion\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEstadosOdontogramaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estados' => ['required', 'array', 'min:1'],
            'estados.*.id' => ['required', 'integer', 'exists:estados_odontograma,id'],
            'estados.*.color_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'estados.*.simbolo' => ['nullable', 'string', 'max:20'],
            'estados.*.nombre_personalizado' => ['nullable', 'string', 'max:120'],
            'estados.*.activo' => ['nullable', 'boolean'],
        ];
    }
}
