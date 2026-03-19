<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'medicamento' => ['required', 'string', 'max:150'],
            'dosis' => ['nullable', 'string', 'max:80'],
            'frecuencia' => ['nullable', 'string', 'max:80'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'activo' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
