<?php

namespace App\Modulos\Pacientes\Services;

use App\Modulos\HistoriasClinicas\Models\HistoriaClinica;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Pacientes\Models\PacienteContactoEmergencia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PacienteService
{
    public function crearPacienteConHistoria(array $data, int $clienteId, int $actorId): Paciente
    {
        return DB::transaction(function () use ($data, $clienteId, $actorId) {
            $paciente = Paciente::query()->create([
                'cliente_id' => $clienteId,
                'codigo_paciente' => $this->generarCodigoPaciente($clienteId),
                'tipo_identificacion_id' => $data['tipo_identificacion_id'],
                'numero_identificacion' => $data['numero_identificacion'],
                'primer_apellido' => $data['primer_apellido'],
                'segundo_apellido' => $data['segundo_apellido'] ?? null,
                'nombres' => $data['nombres'],
                'fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
                'edad' => $this->calcularEdad($data['fecha_nacimiento'] ?? null),
                'sexo_id' => $data['sexo_id'],
                'estado_civil_id' => $data['estado_civil_id'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'barrio_vereda' => $data['barrio_vereda'] ?? null,
                'ciudad' => $data['ciudad'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'email' => $data['email'] ?? null,
                'ocupacion' => $data['ocupacion'] ?? null,
                'regimen_salud' => $data['regimen_salud'] ?? null,
                'eps' => $data['eps'] ?? null,
                'subsidio' => $data['subsidio'] ?? null,
                'acompanante_nombre' => $data['acompanante_nombre'] ?? null,
                'acompanante_telefono' => $data['acompanante_telefono'] ?? null,
                'responsable_nombre' => $data['responsable_nombre'] ?? null,
                'responsable_telefono' => $data['responsable_telefono'] ?? null,
                'parentesco' => $data['parentesco'] ?? null,
                'observaciones' => $data['observaciones'] ?? null,
                'activo' => true,
            ]);

            HistoriaClinica::query()->create([
                'cliente_id' => $clienteId,
                'paciente_id' => $paciente->id,
                'numero_historia' => $this->generarNumeroHistoria($clienteId),
                'fecha_apertura' => now()->toDateString(),
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]);

            $this->guardarContactoEmergenciaSiCorresponde($paciente->id, $data);
            $this->registrarAuditoria('crear', $clienteId, $actorId, $paciente->id, [
                'codigo_paciente' => $paciente->codigo_paciente,
                'nombre' => $paciente->nombre_completo,
            ]);

            return $paciente;
        });
    }

    public function actualizarPaciente(Paciente $paciente, array $data, int $clienteId, int $actorId): Paciente
    {
        return DB::transaction(function () use ($paciente, $data, $clienteId, $actorId) {
            $paciente->fill([
                'tipo_identificacion_id' => $data['tipo_identificacion_id'],
                'numero_identificacion' => $data['numero_identificacion'],
                'primer_apellido' => $data['primer_apellido'],
                'segundo_apellido' => $data['segundo_apellido'] ?? null,
                'nombres' => $data['nombres'],
                'fecha_nacimiento' => $data['fecha_nacimiento'] ?? null,
                'edad' => $this->calcularEdad($data['fecha_nacimiento'] ?? null),
                'sexo_id' => $data['sexo_id'],
                'estado_civil_id' => $data['estado_civil_id'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'barrio_vereda' => $data['barrio_vereda'] ?? null,
                'ciudad' => $data['ciudad'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'email' => $data['email'] ?? null,
                'ocupacion' => $data['ocupacion'] ?? null,
                'regimen_salud' => $data['regimen_salud'] ?? null,
                'eps' => $data['eps'] ?? null,
                'subsidio' => $data['subsidio'] ?? null,
                'acompanante_nombre' => $data['acompanante_nombre'] ?? null,
                'acompanante_telefono' => $data['acompanante_telefono'] ?? null,
                'responsable_nombre' => $data['responsable_nombre'] ?? null,
                'responsable_telefono' => $data['responsable_telefono'] ?? null,
                'parentesco' => $data['parentesco'] ?? null,
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            $paciente->save();

            $contacto = PacienteContactoEmergencia::query()->where('paciente_id', $paciente->id)->first();
            $shouldHaveContact = $this->tieneDatosContactoEmergencia($data);

            if ($shouldHaveContact) {
                if (! $contacto) {
                    $contacto = new PacienteContactoEmergencia(['paciente_id' => $paciente->id, 'activo' => true]);
                }

                $contacto->fill([
                    'nombre' => $data['contacto_emergencia_nombre'] ?? null,
                    'telefono' => $data['contacto_emergencia_telefono'] ?? null,
                    'parentesco' => $data['contacto_emergencia_parentesco'] ?? null,
                    'observaciones' => $data['contacto_emergencia_observaciones'] ?? null,
                    'activo' => true,
                ]);
                $contacto->save();
            } elseif ($contacto) {
                $contacto->delete();
            }

            $this->registrarAuditoria('editar', $clienteId, $actorId, $paciente->id, [
                'codigo_paciente' => $paciente->codigo_paciente,
                'nombre' => $paciente->nombre_completo,
            ]);

            return $paciente;
        });
    }

    public function cambiarEstado(Paciente $paciente, bool $activo, int $clienteId, int $actorId): void
    {
        $paciente->update(['activo' => $activo]);

        $this->registrarAuditoria($activo ? 'editar' : 'anular', $clienteId, $actorId, $paciente->id, [
            'estado' => $activo ? 'activo' : 'inactivo',
        ]);
    }

    private function calcularEdad(?string $fechaNacimiento): ?int
    {
        if (! $fechaNacimiento) {
            return null;
        }

        return Carbon::parse($fechaNacimiento)->age;
    }

    private function generarCodigoPaciente(int $clienteId): string
    {
        $ultimoId = (int) Paciente::query()->where('cliente_id', $clienteId)->max('id');
        $correlativo = str_pad((string) ($ultimoId + 1), 6, '0', STR_PAD_LEFT);

        return 'PAC-'.$correlativo;
    }

    private function generarNumeroHistoria(int $clienteId): string
    {
        $ultimoId = (int) HistoriaClinica::query()->where('cliente_id', $clienteId)->max('id');
        $correlativo = str_pad((string) ($ultimoId + 1), 6, '0', STR_PAD_LEFT);

        return 'HC-'.$correlativo;
    }

    private function guardarContactoEmergenciaSiCorresponde(int $pacienteId, array $data): void
    {
        if (! $this->tieneDatosContactoEmergencia($data)) {
            return;
        }

        PacienteContactoEmergencia::query()->create([
            'paciente_id' => $pacienteId,
            'nombre' => $data['contacto_emergencia_nombre'] ?? null,
            'telefono' => $data['contacto_emergencia_telefono'] ?? null,
            'parentesco' => $data['contacto_emergencia_parentesco'] ?? null,
            'observaciones' => $data['contacto_emergencia_observaciones'] ?? null,
            'activo' => true,
        ]);
    }

    private function tieneDatosContactoEmergencia(array $data): bool
    {
        return ! empty($data['contacto_emergencia_nombre'])
            || ! empty($data['contacto_emergencia_telefono'])
            || ! empty($data['contacto_emergencia_parentesco'])
            || ! empty($data['contacto_emergencia_observaciones']);
    }

    private function registrarAuditoria(string $accion, int $clienteId, int $usuarioId, int $registroId, array $valoresNuevos): void
    {
        if (! DB::getSchemaBuilder()->hasTable('auditoria_logs')) {
            return;
        }

        DB::table('auditoria_logs')->insert([
            'cliente_id' => $clienteId,
            'usuario_id' => $usuarioId,
            'modulo' => 'Pacientes',
            'tabla_afectada' => 'pacientes',
            'registro_id' => $registroId,
            'accion' => $accion,
            'valores_nuevos' => json_encode($valoresNuevos, JSON_UNESCAPED_UNICODE),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
