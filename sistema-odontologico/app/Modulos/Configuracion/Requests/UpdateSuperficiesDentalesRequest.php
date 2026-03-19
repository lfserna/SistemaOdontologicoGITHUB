<?php

namespace App\Modulos\Configuracion\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSuperficiesDentalesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'superficies' => ['required', 'array', 'min:1'],
            'superficies.*.id' => ['required', 'integer', 'exists:superficies_dentales,id'],
            'superficies.*.codigo_personalizado' => ['nullable', 'string', 'max:10'],
            'superficies.*.nombre_personalizado' => ['nullable', 'string', 'max:50'],
            'superficies.*.activo' => ['nullable', 'boolean'],
        ];
    }
}
