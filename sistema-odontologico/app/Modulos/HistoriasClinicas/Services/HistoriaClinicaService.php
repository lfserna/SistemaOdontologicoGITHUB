<?php

namespace App\Modulos\HistoriasClinicas\Services;

use App\Modulos\HistoriasClinicas\Models\HistoriaClinica;
use App\Modulos\HistoriasClinicas\Models\NotaPaciente;
use App\Modulos\HistoriasClinicas\Models\PacienteAlergia;
use App\Modulos\HistoriasClinicas\Models\PacienteAlerta;
use App\Modulos\HistoriasClinicas\Models\PacienteAntecedenteMedico;
use App\Modulos\HistoriasClinicas\Models\PacienteHabitoOral;
use App\Modulos\HistoriasClinicas\Models\PacienteHigieneOral;
use App\Modulos\HistoriasClinicas\Models\PacienteMedicamento;
use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Support\Facades\DB;

class HistoriaClinicaService
{
    public function cargarContextoPaciente(int $pacienteId, int $clienteId): Paciente
    {
        return Paciente::query()
            ->with([
                'historiaClinica',
                'consultas' => fn ($q) => $q
                    ->with(['doctor.usuario:id,nombres,apellidos', 'especialidad', 'cita.estado'])
                    ->orderByDesc('fecha_consulta')
                    ->orderByDesc('id'),
                'antecedentesMedicos',
                'medicamentos' => fn ($q) => $q->orderByDesc('activo')->orderByDesc('created_at'),
                'alergias' => fn ($q) => $q->orderByDesc('activa')->orderByDesc('created_at'),
                'habitoOral',
                'higieneOral',
                'alertas' => fn ($q) => $q->orderByDesc('activa')->orderByDesc('created_at'),
                'notas' => fn ($q) => $q->with('creador:id,nombres,apellidos')->orderByDesc('created_at'),
            ])
            ->where('cliente_id', $clienteId)
            ->findOrFail($pacienteId);
    }

    public function actualizarResumenHistoria(Paciente $paciente, array $data, int $actorId): void
    {
        $historiaClinica = $this->obtenerHistoria($paciente);

        $historiaClinica->fill($data);
        $historiaClinica->updated_by = $actorId;
        $historiaClinica->save();
    }

    public function guardarAntecedentes(Paciente $paciente, array $antecedentes): void
    {
        DB::transaction(function () use ($paciente, $antecedentes) {
            $existentes = $paciente->antecedentesMedicos()->get()->keyBy('tipo');

            foreach ($antecedentes as $item) {
                $registro = $existentes->get($item['tipo']) ?? new PacienteAntecedenteMedico([
                    'paciente_id' => $paciente->id,
                    'tipo' => $item['tipo'],
                    'activo' => true,
                ]);

                $registro->respuesta = (bool) $item['respuesta'];
                $registro->observaciones = $item['observaciones'] ?? null;
                $registro->activo = true;
                $registro->save();
            }
        });
    }

    public function crearMedicamento(Paciente $paciente, array $data): void
    {
        $paciente->medicamentos()->create([
            'medicamento' => $data['medicamento'],
            'dosis' => $data['dosis'] ?? null,
            'frecuencia' => $data['frecuencia'] ?? null,
            'fecha_inicio' => $data['fecha_inicio'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? null,
            'activo' => (bool) ($data['activo'] ?? true),
            'observaciones' => $data['observaciones'] ?? null,
        ]);
    }

    public function actualizarMedicamento(Paciente $paciente, int $id, array $data): void
    {
        $medicamento = $paciente->medicamentos()->findOrFail($id);

        $medicamento->fill([
            'medicamento' => $data['medicamento'],
            'dosis' => $data['dosis'] ?? null,
            'frecuencia' => $data['frecuencia'] ?? null,
            'fecha_inicio' => $data['fecha_inicio'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? null,
            'activo' => (bool) ($data['activo'] ?? true),
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        $medicamento->save();
    }

    public function cambiarEstadoMedicamento(Paciente $paciente, int $id, bool $activo): void
    {
        $paciente->medicamentos()->findOrFail($id)->update(['activo' => $activo]);
    }

    public function crearAlergia(Paciente $paciente, array $data): void
    {
        $paciente->alergias()->create([
            'alergia' => $data['alergia'],
            'descripcion' => $data['descripcion'] ?? null,
            'nivel_alerta' => $data['nivel_alerta'],
            'activa' => (bool) ($data['activa'] ?? true),
        ]);
    }

    public function actualizarAlergia(Paciente $paciente, int $id, array $data): void
    {
        $alergia = $paciente->alergias()->findOrFail($id);

        $alergia->fill([
            'alergia' => $data['alergia'],
            'descripcion' => $data['descripcion'] ?? null,
            'nivel_alerta' => $data['nivel_alerta'],
            'activa' => (bool) ($data['activa'] ?? true),
        ]);

        $alergia->save();
    }

    public function cambiarEstadoAlergia(Paciente $paciente, int $id, bool $activa): void
    {
        $paciente->alergias()->findOrFail($id)->update(['activa' => $activa]);
    }

    public function guardarHabitosOrales(Paciente $paciente, array $data): void
    {
        $registro = $paciente->habitoOral ?: new PacienteHabitoOral(['paciente_id' => $paciente->id]);

        $registro->fill([
            'respiracion_bucal' => (bool) $data['respiracion_bucal'],
            'queilofagia' => (bool) $data['queilofagia'],
            'succion_digital' => (bool) $data['succion_digital'],
            'lengua_protractil' => (bool) $data['lengua_protractil'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        $registro->save();
    }

    public function guardarHigieneOral(Paciente $paciente, array $data): void
    {
        $registro = $paciente->higieneOral ?: new PacienteHigieneOral(['paciente_id' => $paciente->id]);

        $registro->fill([
            'nivel_higiene' => $data['nivel_higiene'],
            'frecuencia_cepillado' => $data['frecuencia_cepillado'],
            'usa_seda_dental' => (bool) $data['usa_seda_dental'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        $registro->save();
    }

    public function crearAlerta(Paciente $paciente, array $data): void
    {
        $paciente->alertas()->create([
            'tipo' => $data['tipo'],
            'mensaje' => $data['mensaje'],
            'nivel' => $data['nivel'],
            'activa' => (bool) ($data['activa'] ?? true),
        ]);
    }

    public function actualizarAlerta(Paciente $paciente, int $id, array $data): void
    {
        $alerta = $paciente->alertas()->findOrFail($id);

        $alerta->fill([
            'tipo' => $data['tipo'],
            'mensaje' => $data['mensaje'],
            'nivel' => $data['nivel'],
            'activa' => (bool) ($data['activa'] ?? true),
        ]);

        $alerta->save();
    }

    public function cambiarEstadoAlerta(Paciente $paciente, int $id, bool $activa): void
    {
        $paciente->alertas()->findOrFail($id)->update(['activa' => $activa]);
    }

    public function crearNota(Paciente $paciente, array $data, int $actorId): void
    {
        $paciente->notas()->create([
            'titulo' => $data['titulo'],
            'descripcion' => $data['descripcion'],
            'created_by' => $actorId,
        ]);
    }

    private function obtenerHistoria(Paciente $paciente): HistoriaClinica
    {
        $historia = $paciente->historiaClinica;
        abort_unless($historia instanceof HistoriaClinica, 404);

        return $historia;
    }
}
