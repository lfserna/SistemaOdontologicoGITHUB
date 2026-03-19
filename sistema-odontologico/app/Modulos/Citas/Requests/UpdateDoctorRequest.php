<?php

namespace App\Modulos\Citas\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('doctores.editar');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'activo' => $this->boolean('activo'),
        ]);
    }

    public function rules(): array
    {
        $clienteId = (int) session('tenant.cliente_id');
        $doctorId = (int) $this->route('id');

        return [
            'usuario_id' => [
                'required',
                'integer',
                Rule::exists('usuarios', 'id')->where(fn ($query) => $query->where('cliente_id', $clienteId)),
                Rule::unique('doctores', 'usuario_id')
                    ->where(fn ($query) => $query->where('cliente_id', $clienteId))
                    ->ignore($doctorId),
            ],
            'registro_profesional' => ['nullable', 'string', 'max:120'],
            'especialidad_ids' => ['required', 'array', 'min:1'],
            'especialidad_ids.*' => [
                'integer',
                Rule::exists('especialidades', 'id')->where(fn ($query) => $query->where('cliente_id', $clienteId)),
            ],
            'activo' => ['required', 'boolean'],
        ];
    }
}