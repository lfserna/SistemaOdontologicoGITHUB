<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use App\Modulos\HistoriasClinicas\Models\PacienteAntecedenteMedico;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SyncAntecedentesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        $tipos = array_keys(PacienteAntecedenteMedico::tiposCatalogo());

        return [
            'antecedentes' => ['required', 'array'],
            'antecedentes.*.tipo' => ['required', Rule::in($tipos)],
            'antecedentes.*.respuesta' => ['required', 'boolean'],
            'antecedentes.*.observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
