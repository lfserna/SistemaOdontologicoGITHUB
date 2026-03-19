<?php

namespace App\Modulos\Consultas\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('consultas.editar');
    }

    public function rules(): array
    {
        return [
            'doctor_id' => [
                'required',
                'integer',
                'exists:doctores,id',
                Rule::exists('doctor_especialidades', 'doctor_id')->where(fn ($q) => $q->where('especialidad_id', (int) $this->input('especialidad_id'))),
            ],
            'especialidad_id' => ['required', 'integer', 'exists:especialidades,id'],
            'motivo_consulta' => ['nullable', 'string', 'max:3000'],
            'anamnesis_resumen' => ['nullable', 'string', 'max:10000'],
            'examen_clinico' => ['nullable', 'string', 'max:10000'],
            'observaciones' => ['nullable', 'string', 'max:10000'],
            'proxima_cita_sugerida' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.exists' => 'El doctor seleccionado no es valido para la especialidad elegida.',
        ];
    }
}
