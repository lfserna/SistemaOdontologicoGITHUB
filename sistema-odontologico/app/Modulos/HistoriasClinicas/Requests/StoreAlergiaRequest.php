<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use App\Modulos\HistoriasClinicas\Models\PacienteAlergia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlergiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'alergia' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'nivel_alerta' => ['required', Rule::in(array_keys(PacienteAlergia::nivelesAlerta()))],
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
