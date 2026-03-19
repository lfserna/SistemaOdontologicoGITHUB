<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHistoriaClinicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'motivo_consulta_inicial' => ['nullable', 'string'],
            'antecedentes_odontologicos' => ['nullable', 'string'],
            'alteraciones_atm' => ['nullable', 'string'],
            'otros_antecedentes' => ['nullable', 'string'],
            'interpretacion_radiografica_general' => ['nullable', 'string'],
            'diagnosticos_definitivos_texto' => ['nullable', 'string'],
            'observaciones_generales' => ['nullable', 'string'],
        ];
    }
}
