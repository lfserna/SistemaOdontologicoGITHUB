<?php

namespace App\Modulos\Pacientes\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('pacientes.crear');
    }

    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:120'],
            'primer_apellido' => ['required', 'string', 'max:80'],
            'segundo_apellido' => ['nullable', 'string', 'max:80'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'sexo_id' => ['required', 'integer', 'exists:sexos,id'],
            'estado_civil_id' => ['nullable', 'integer', 'exists:estados_civiles,id'],
            'tipo_identificacion_id' => ['required', 'integer', 'exists:tipos_identificacion,id'],
            'numero_identificacion' => ['required', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'barrio_vereda' => ['nullable', 'string', 'max:150'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'ocupacion' => ['nullable', 'string', 'max:120'],
            'regimen_salud' => ['nullable', 'string', 'max:100'],
            'eps' => ['nullable', 'string', 'max:120'],
            'subsidio' => ['nullable', 'string', 'max:120'],
            'acompanante_nombre' => ['nullable', 'string', 'max:150'],
            'acompanante_telefono' => ['nullable', 'string', 'max:30'],
            'responsable_nombre' => ['nullable', 'string', 'max:150'],
            'responsable_telefono' => ['nullable', 'string', 'max:30'],
            'parentesco' => ['nullable', 'string', 'max:80'],
            'observaciones' => ['nullable', 'string'],

            'contacto_emergencia_nombre' => ['nullable', 'string', 'max:150'],
            'contacto_emergencia_telefono' => ['nullable', 'string', 'max:30'],
            'contacto_emergencia_parentesco' => ['nullable', 'string', 'max:80'],
            'contacto_emergencia_observaciones' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'tipo_identificacion_id.required' => 'El tipo de identificacion es obligatorio.',
            'numero_identificacion.required' => 'El numero de identificacion es obligatorio.',
            'sexo_id.required' => 'El sexo es obligatorio.',
        ];
    }
}
