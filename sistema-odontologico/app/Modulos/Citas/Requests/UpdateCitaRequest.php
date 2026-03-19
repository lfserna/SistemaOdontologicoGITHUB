<?php

namespace App\Modulos\Citas\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('citas.editar');
    }

    public function rules(): array
    {
        return [
            'paciente_id' => ['required', 'integer', 'exists:pacientes,id'],
            'doctor_id' => [
                'required',
                'integer',
                'exists:doctores,id',
                Rule::exists('doctor_especialidades', 'doctor_id')->where(fn ($q) => $q->where('especialidad_id', (int) $this->input('especialidad_id'))),
            ],
            'especialidad_id' => ['required', 'integer', 'exists:especialidades,id'],
            'estado_cita_id' => ['required', 'integer', 'exists:estados_cita,id'],
            'fecha' => ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion_minutos' => ['required', 'integer', 'min:5', 'max:480'],
            'motivo' => ['nullable', 'string', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.exists' => 'El doctor seleccionado no es valido.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($validator->errors()->any()) {
                return;
            }

            $fecha = (string) $this->input('fecha', '');
            $horaInicio = (string) $this->input('hora_inicio', '');
            $duracion = (int) $this->input('duracion_minutos', 30);
            $doctorId = (int) $this->input('doctor_id', 0);
            $especialidadId = (int) $this->input('especialidad_id', 0);
            $sucursalId = (int) $this->input('sucursal_id', (int) session('tenant.sucursal_id', 0));
            $clienteId = (int) session('tenant.cliente_id', 0);
            $citaActualId = (int) $this->route('id');

            if (! $fecha || ! $horaInicio || ! $clienteId) {
                return;
            }

            try {
                $horaFin = \Carbon\Carbon::createFromFormat('H:i', $horaInicio)
                    ->addMinutes($duracion)
                    ->format('H:i');
            } catch (\Exception) {
                return;
            }

            /** @var \App\Modulos\Citas\Services\CitaService $citaService */
            $citaService = app(\App\Modulos\Citas\Services\CitaService::class);
            $modo = $citaService->obtenerModoDisponibilidadCitas($clienteId);

            if (($modo === 'POR_DOCTOR' || $modo === 'POR_DOCTOR_Y_ESPECIALIDAD') && $doctorId <= 0) {
                return;
            }

            if (($modo === 'POR_ESPECIALIDAD' || $modo === 'POR_DOCTOR_Y_ESPECIALIDAD') && $especialidadId <= 0) {
                return;
            }

            $conflicto = $citaService->consultarConflicto(
                $clienteId,
                $fecha,
                $horaInicio,
                $horaFin,
                $doctorId,
                $especialidadId,
                $sucursalId,
                $citaActualId > 0 ? $citaActualId : null
            );

            if ($conflicto) {
                $validator->errors()->add(
                    'hora_inicio',
                    'Horario no disponible: hay una cita existente que se cruza con el horario seleccionado.'
                );
            }
        });
    }
}
