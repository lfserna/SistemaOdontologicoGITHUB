<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use App\Modulos\HistoriasClinicas\Models\PacienteAlerta;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlertaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'tipo' => ['required', 'string', 'max:80'],
            'mensaje' => ['required', 'string', 'max:255'],
            'nivel' => ['required', Rule::in(array_keys(PacienteAlerta::niveles()))],
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
