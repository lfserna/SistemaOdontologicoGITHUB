<?php

namespace App\Modulos\Consultas\Services;

use App\Modulos\Citas\Models\Cita;
use App\Modulos\Citas\Models\EstadoCita;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Consultas\Models\EvolucionClinica;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ConsultaService
{
    public function listar(int $clienteId, array $filtros): LengthAwarePaginator
    {
        return Consulta::query()
            ->with(['paciente', 'doctor.usuario', 'especialidad', 'sucursal', 'cita'])
            ->where('cliente_id', $clienteId)
            ->when(! empty($filtros['fecha']), fn (Builder $q) => $q->whereDate('fecha_consulta', $filtros['fecha']))
            ->when(! empty($filtros['doctor_id']), fn (Builder $q) => $q->where('doctor_id', (int) $filtros['doctor_id']))
            ->when(! empty($filtros['especialidad_id']), fn (Builder $q) => $q->where('especialidad_id', (int) $filtros['especialidad_id']))
            ->when(! empty($filtros['paciente_q']), function (Builder $q) use ($filtros) {
                $term = trim((string) $filtros['paciente_q']);
                $q->whereHas('paciente', function (Builder $pq) use ($term) {
                    $pq->where('nombres', 'like', "%{$term}%")
                        ->orWhere('primer_apellido', 'like', "%{$term}%")
                        ->orWhere('segundo_apellido', 'like', "%{$term}%")
                        ->orWhere('codigo_paciente', 'like', "%{$term}%")
                        ->orWhere('numero_identificacion', 'like', "%{$term}%");
                });
            })
            ->orderByDesc('fecha_consulta')
            ->paginate(20)
            ->withQueryString();
    }

    public function crear(array $data, int $clienteId, int $sucursalId, int $actorId): Consulta
    {
        $paciente = Paciente::query()->where('cliente_id', $clienteId)->with('historiaClinica')->findOrFail((int) $data['paciente_id']);
        abort_unless($paciente->historiaClinica, 422, 'El paciente no tiene historia clínica.');

        $consulta = Consulta::query()->create([
            'cliente_id' => $clienteId,
            'sucursal_id' => $sucursalId,
            'paciente_id' => (int) $paciente->id,
            'historia_clinica_id' => (int) $paciente->historiaClinica->id,
            'cita_id' => isset($data['cita_id']) ? (int) $data['cita_id'] : null,
            'doctor_id' => (int) $data['doctor_id'],
            'especialidad_id' => (int) $data['especialidad_id'],
            'fecha_consulta' => Carbon::now(),
            'motivo_consulta' => $data['motivo_consulta'] ?? null,
            'anamnesis_resumen' => $data['anamnesis_resumen'] ?? null,
            'examen_clinico' => $data['examen_clinico'] ?? null,
            'observaciones' => $data['observaciones'] ?? null,
            'proxima_cita_sugerida' => $data['proxima_cita_sugerida'] ?? null,
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]);

        if (! empty($data['cita_id'])) {
            $this->marcarCitaAtendida((int) $data['cita_id'], $clienteId, $actorId);
        }

        $this->crearCitaDeSeguimientoSiAplica($consulta, $data, $actorId);

        return $consulta;
    }

    public function actualizar(Consulta $consulta, array $data, int $actorId): void
    {
        $consulta->fill([
            'doctor_id' => (int) $data['doctor_id'],
            'especialidad_id' => (int) $data['especialidad_id'],
            'motivo_consulta' => $data['motivo_consulta'] ?? null,
            'anamnesis_resumen' => $data['anamnesis_resumen'] ?? null,
            'examen_clinico' => $data['examen_clinico'] ?? null,
            'observaciones' => $data['observaciones'] ?? null,
            'proxima_cita_sugerida' => $data['proxima_cita_sugerida'] ?? null,
            'updated_by' => $actorId,
        ]);
        $consulta->save();
    }

    public function agregarEvolucion(Consulta $consulta, string $descripcion, int $actorId): EvolucionClinica
    {
        return $consulta->evoluciones()->create([
            'descripcion' => $descripcion,
            'created_by' => $actorId,
        ]);
    }

    public function prepararDesdeCita(int $citaId, int $clienteId): array
    {
        $cita = Cita::query()
            ->with(['paciente.historiaClinica', 'doctor.usuario', 'especialidad', 'estado'])
            ->where('cliente_id', $clienteId)
            ->findOrFail($citaId);

        return [
            'cita' => $cita,
            'paciente' => $cita->paciente,
            'doctor_id' => $cita->doctor_id,
            'especialidad_id' => $cita->especialidad_id,
            'motivo_consulta' => $cita->motivo,
        ];
    }

    private function marcarCitaAtendida(int $citaId, int $clienteId, int $actorId): void
    {
        $cita = Cita::query()->where('cliente_id', $clienteId)->find($citaId);
        if (! $cita) {
            return;
        }

        $estadoAtendida = EstadoCita::query()->where('codigo', 'atendida')->first();
        if (! $estadoAtendida) {
            return;
        }

        $cita->estado_cita_id = (int) $estadoAtendida->id;
        $cita->updated_by = $actorId;
        $cita->save();
    }

    private function crearCitaDeSeguimientoSiAplica(Consulta $consulta, array $data, int $actorId): void
    {
        if (empty($data['proxima_cita_sugerida'])) {
            return;
        }

        $usuario = Usuario::query()->find($actorId);
        if (! $usuario || ! $usuario->hasPermission('citas.crear')) {
            return;
        }

        $estadoPendiente = EstadoCita::query()->where('codigo', 'pendiente')->first();
        if (! $estadoPendiente) {
            return;
        }

        $horaInicio = (string) ($data['proxima_cita_hora_inicio'] ?? '');
        $duracionMinutos = (int) ($data['proxima_cita_duracion_minutos'] ?? 0);
        if ($horaInicio === '' || $duracionMinutos <= 0) {
            return;
        }

        $horaFin = Carbon::createFromFormat('H:i', $horaInicio)
            ->addMinutes($duracionMinutos)
            ->format('H:i');

        Cita::query()->create([
            'cliente_id' => (int) $consulta->cliente_id,
            'sucursal_id' => (int) $consulta->sucursal_id,
            'paciente_id' => (int) $consulta->paciente_id,
            'doctor_id' => (int) $consulta->doctor_id,
            'especialidad_id' => (int) $consulta->especialidad_id,
            'estado_cita_id' => (int) $estadoPendiente->id,
            'fecha' => $data['proxima_cita_sugerida'],
            'hora_inicio' => $horaInicio,
            'hora_fin' => $horaFin,
            'duracion_minutos' => $duracionMinutos,
            'motivo' => 'Control / Seguimiento',
            'observaciones' => null,
            'recordatorio_enviado' => false,
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]);
    }
}
