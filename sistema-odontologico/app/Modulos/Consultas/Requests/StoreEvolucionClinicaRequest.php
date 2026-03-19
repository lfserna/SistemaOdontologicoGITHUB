<?php

namespace App\Modulos\Consultas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvolucionClinicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyPermission(['consultas.crear', 'consultas.editar']);
    }

    public function rules(): array
    {
        return [
            'descripcion' => ['required', 'string', 'max:10000'],
        ];
    }
}
