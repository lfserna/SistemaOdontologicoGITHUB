<?php

namespace App\Modulos\HistoriasClinicas\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsertHabitoOralRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('historias.editar');
    }

    public function rules(): array
    {
        return [
            'respiracion_bucal' => ['required', 'boolean'],
            'queilofagia' => ['required', 'boolean'],
            'succion_digital' => ['required', 'boolean'],
            'lengua_protractil' => ['required', 'boolean'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
