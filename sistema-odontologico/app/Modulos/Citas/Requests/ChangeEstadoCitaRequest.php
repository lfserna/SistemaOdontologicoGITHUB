<?php

namespace App\Modulos\Citas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeEstadoCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyPermission(['citas.editar', 'citas.cancelar']);
    }

    public function rules(): array
    {
        return [
            'estado_cita_id' => ['required', 'integer', 'exists:estados_cita,id'],
        ];
    }
}
