<?php

namespace App\Modulos\Citas\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEspecialidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('especialidades.crear');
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

        return [
            'nombre' => [
                'required',
                'string',
                'max:120',
                Rule::unique('especialidades', 'nombre')->where(fn ($query) => $query->where('cliente_id', $clienteId)),
            ],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'activo' => ['required', 'boolean'],
        ];
    }
}