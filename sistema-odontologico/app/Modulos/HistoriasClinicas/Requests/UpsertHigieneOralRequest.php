<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use App\Modulos\HistoriasClinicas\Models\PacienteHigieneOral;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertHigieneOralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'nivel_higiene' => ['required', Rule::in(array_keys(PacienteHigieneOral::nivelesHigiene()))],
            'frecuencia_cepillado' => ['required', Rule::in(array_keys(PacienteHigieneOral::frecuenciasCepillado()))],
            'usa_seda_dental' => ['required', 'boolean'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
