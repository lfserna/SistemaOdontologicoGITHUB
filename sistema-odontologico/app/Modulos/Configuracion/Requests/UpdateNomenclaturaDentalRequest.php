<?php

namespace App\Modulos\Configuracion\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNomenclaturaDentalRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nomenclatura_dental' => 'PERSONALIZADO',
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomenclatura_dental' => [
                'required',
                'string',
                Rule::in(['PERSONALIZADO']),
            ],
            'piezas' => ['nullable', 'array'],
            'piezas.*.id' => [
                'required_with:piezas',
                'integer',
                Rule::exists('piezas_dentales', 'id')->where(fn ($query) => $query
                    ->where('activo', 1)),
            ],
            'piezas.*.codigo_mostrado' => ['nullable', 'string', 'max:20'],
            'piezas.*.nombre_mostrado' => ['nullable', 'string', 'max:150'],
        ];
    }
}
