<?php

namespace App\Modulos\Odontograma\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOdontogramaRegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('odontograma.editar');
    }

    public function rules(): array
    {
        return [
            'pieza_dental_id' => ['required', 'integer', 'exists:piezas_dentales,id'],
            'selection_mode' => ['required', Rule::in(['piece', 'surfaces'])],
            'superficies' => ['nullable', 'array'],
            'superficies.*' => ['integer', 'distinct', 'exists:superficies_dentales,id'],
            'estado_odontograma_id' => ['required', 'integer', 'exists:estados_odontograma,id'],
            'tipo_registro' => ['required', Rule::in(['hallazgo', 'diagnostico', 'planificado', 'realizado'])],
            'descripcion' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $selectionMode = (string) $this->input('selection_mode', 'piece');
            $superficies = array_filter((array) $this->input('superficies', []));

            if ($selectionMode === 'surfaces' && count($superficies) === 0) {
                $validator->errors()->add('superficies', 'Debes seleccionar al menos una superficie.');
            }
        });
    }
}