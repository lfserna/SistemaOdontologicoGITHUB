<?php

namespace App\Modulos\Citas\Services;

use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Citas\Models\Cita;
use App\Modulos\Citas\Models\EstadoCita;
use App\Modulos\Pacientes\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class CitaService
{
    /** @var string[] */
    private const MODOS_DISPONIBILIDAD = [
        'GLOBAL',
        'POR_DOCTOR',
        'POR_ESPECIALIDAD',
        'POR_DOCTOR_Y_ESPECIALIDAD',
    ];

    public function listar(int $clienteId, array $filtros): LengthAwarePaginator
    {
        return Cita::query()
            ->with(['paciente', 'doctor.usuario', 'especialidad', 'estado', 'sucursal', 'consulta'])
            ->where('cliente_id', $clienteId)
            ->when(! empty($filtros['fecha']), fn (Builder $q) => $q->whereDate('fecha', $filtros['fecha']))
            ->when(! empty($filtros['desde']), fn (Builder $q) => $q->whereDate('fecha', '>=', $filtros['desde']))
            ->when(! empty($filtros['hasta']), fn (Builder $q) => $q->whereDate('fecha', '<=', $filtros['hasta']))
            ->when(! empty($filtros['doctor_id']), fn (Builder $q) => $q->where('doctor_id', (int) $filtros['doctor_id']))
            ->when(! empty($filtros['especialidad_id']), fn (Builder $q) => $q->where('especialidad_id', (int) $filtros['especialidad_id']))
            ->when(! empty($filtros['estado_cita_id']), fn (Builder $q) => $q->where('estado_cita_id', (int) $filtros['estado_cita_id']))
            ->when(! empty($filtros['sucursal_id']), fn (Builder $q) => $q->where('sucursal_id', (int) $filtros['sucursal_id']))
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
            ->orderByDesc('fecha')
            ->orderBy('hora_inicio')
            ->paginate(20)
            ->withQueryString();
    }

    public function crear(array $data, int $clienteId, int $sucursalId, int $actorId): Cita
    {
        $duracionMinutos = (int) $data['duracion_minutos'];
        $horaFin = $this->calcularHoraFin($data['hora_inicio'], $duracionMinutos);
        $sucursalIdFinal = (int) ($data['sucursal_id'] ?? $sucursalId);

        // Re-validación en capa de servicio para blindar creación fuera de formularios web.
        $conflicto = $this->consultarConflicto(
            $clienteId,
            (string) $data['fecha'],
            (string) $data['hora_inicio'],
            $horaFin,
            (int) ($data['doctor_id'] ?? 0),
            (int) ($data['especialidad_id'] ?? 0),
            $sucursalIdFinal,
            null
        );
        if ($conflicto) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'Horario no disponible: existe una cita que se cruza con el horario seleccionado.',
            ]);
        }

        return Cita::query()->create([
            'cliente_id' => $clienteId,
            'sucursal_id' => $sucursalIdFinal,
            'paciente_id' => (int) $data['paciente_id'],
            'doctor_id' => (int) $data['doctor_id'],
            'especialidad_id' => (int) $data['especialidad_id'],
            'estado_cita_id' => (int) $data['estado_cita_id'],
            'fecha' => $data['fecha'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $horaFin,
            'duracion_minutos' => $duracionMinutos,
            'motivo' => $data['motivo'] ?? null,
            'observaciones' => $data['observaciones'] ?? null,
            'recordatorio_enviado' => false,
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]);
    }

    public function actualizar(Cita $cita, array $data, int $defaultSucursalId, int $actorId): void
    {
        $duracionMinutos = (int) $data['duracion_minutos'];
        $horaFin = $this->calcularHoraFin($data['hora_inicio'], $duracionMinutos);
        $sucursalIdFinal = (int) ($data['sucursal_id'] ?? $defaultSucursalId);

        // Re-validación en capa de servicio para blindar actualizaciones fuera de formularios web.
        $conflicto = $this->consultarConflicto(
            (int) $cita->cliente_id,
            (string) $data['fecha'],
            (string) $data['hora_inicio'],
            $horaFin,
            (int) ($data['doctor_id'] ?? 0),
            (int) ($data['especialidad_id'] ?? 0),
            $sucursalIdFinal,
            (int) $cita->id
        );
        if ($conflicto) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'Horario no disponible: existe una cita que se cruza con el horario seleccionado.',
            ]);
        }

        $cita->fill([
            'sucursal_id' => $sucursalIdFinal,
            'paciente_id' => (int) $data['paciente_id'],
            'doctor_id' => (int) $data['doctor_id'],
            'especialidad_id' => (int) $data['especialidad_id'],
            'estado_cita_id' => (int) $data['estado_cita_id'],
            'fecha' => $data['fecha'],
            'hora_inicio' => $data['hora_inicio'],
            'hora_fin' => $horaFin,
            'duracion_minutos' => $duracionMinutos,
            'motivo' => $data['motivo'] ?? null,
            'observaciones' => $data['observaciones'] ?? null,
            'updated_by' => $actorId,
        ]);

        $cita->save();
    }

    public function cambiarEstado(Cita $cita, int $estadoId, int $actorId): void
    {
        $cita->estado_cita_id = $estadoId;
        $cita->updated_by = $actorId;
        $cita->save();
    }

    public function cancelar(Cita $cita, int $actorId): void
    {
        $estadoCancelada = EstadoCita::query()->where('codigo', 'cancelada')->first();
        if ($estadoCancelada) {
            $this->cambiarEstado($cita, (int) $estadoCancelada->id, $actorId);
        }
    }

    public function agendaDelDia(int $clienteId, array $filtros): LengthAwarePaginator
    {
        $fecha = $filtros['fecha'] ?? now()->toDateString();

        return Cita::query()
            ->with(['paciente', 'doctor.usuario', 'especialidad', 'estado'])
            ->where('cliente_id', $clienteId)
            ->whereDate('fecha', $fecha)
            ->when(! empty($filtros['doctor_id']), fn (Builder $q) => $q->where('doctor_id', (int) $filtros['doctor_id']))
            ->when(! empty($filtros['estado_cita_id']), fn (Builder $q) => $q->where('estado_cita_id', (int) $filtros['estado_cita_id']))
            ->orderBy('hora_inicio')
            ->paginate(30)
            ->withQueryString();
    }

    public function listarParaCalendario(int $clienteId, array $filtros): Collection
    {
        return Cita::query()
            ->with(['paciente', 'doctor.usuario', 'especialidad', 'estado', 'sucursal'])
            ->where('cliente_id', $clienteId)
            ->when(! empty($filtros['fecha']), fn (Builder $q) => $q->whereDate('fecha', $filtros['fecha']))
            ->when(! empty($filtros['desde']), fn (Builder $q) => $q->whereDate('fecha', '>=', $filtros['desde']))
            ->when(! empty($filtros['hasta']), fn (Builder $q) => $q->whereDate('fecha', '<=', $filtros['hasta']))
            ->when(! empty($filtros['doctor_id']), fn (Builder $q) => $q->where('doctor_id', (int) $filtros['doctor_id']))
            ->when(! empty($filtros['especialidad_id']), fn (Builder $q) => $q->where('especialidad_id', (int) $filtros['especialidad_id']))
            ->when(! empty($filtros['estado_cita_id']), fn (Builder $q) => $q->where('estado_cita_id', (int) $filtros['estado_cita_id']))
            ->when(! empty($filtros['sucursal_id']), fn (Builder $q) => $q->where('sucursal_id', (int) $filtros['sucursal_id']))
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
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();
    }

    public function validarPacienteCliente(int $pacienteId, int $clienteId): void
    {
        Paciente::query()->where('cliente_id', $clienteId)->findOrFail($pacienteId);
    }

    /**
     * Devuelve la primera cita que se solaparía con el horario indicado.
     * Los estados excluidos (cancelada, no_asistio, atendida) no bloquean.
     */
    public function consultarConflicto(
        int $clienteId,
        string $fecha,
        string $horaInicio,
        string $horaFin,
        int $doctorId,
        int $especialidadId,
        int $sucursalId,
        ?int $excludeId = null
    ): ?Cita {
        $estadosNoBloquean = ['cancelada', 'no_asistio', 'atendida'];
        $modoDisponibilidad = $this->obtenerModoDisponibilidadCitas($clienteId);

        $query = Cita::query()
            ->with(['paciente:id,nombres,primer_apellido'])
            ->whereHas('estado', fn (Builder $q) => $q->whereNotIn('codigo', $estadosNoBloquean))
            ->where('cliente_id', $clienteId)
            ->whereDate('fecha', $fecha)
            ->where('hora_inicio', '<', $horaFin)
            ->where('hora_fin', '>', $horaInicio)
            ->when($sucursalId > 0, fn (Builder $q) => $q->where('sucursal_id', $sucursalId))
            ->when($excludeId !== null, fn (Builder $q) => $q->where('id', '!=', $excludeId));

        if ($modoDisponibilidad === 'POR_DOCTOR') {
            $query->where('doctor_id', $doctorId);
        }

        if ($modoDisponibilidad === 'POR_ESPECIALIDAD') {
            $query->where('especialidad_id', $especialidadId);
        }

        if ($modoDisponibilidad === 'POR_DOCTOR_Y_ESPECIALIDAD') {
            $query->where('doctor_id', $doctorId)
                ->where('especialidad_id', $especialidadId);
        }

        return $query->first();
    }

    public function obtenerModoDisponibilidadCitas(int $clienteId): string
    {
        $modo = strtoupper((string) (ConfiguracionCliente::query()
            ->where('cliente_id', $clienteId)
            ->value('modo_disponibilidad_citas') ?: 'POR_DOCTOR'));

        if (! in_array($modo, self::MODOS_DISPONIBILIDAD, true)) {
            return 'POR_DOCTOR';
        }

        return $modo;
    }

    public function calcularHoraFin(string $horaInicio, int $duracionMinutos): string
    {
        return Carbon::createFromFormat('H:i', $horaInicio)
            ->addMinutes($duracionMinutos)
            ->format('H:i');
    }
}
