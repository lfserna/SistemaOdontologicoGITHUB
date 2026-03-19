<?php

namespace App\Modulos\Pacientes\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\HistoriasClinicas\Models\HistoriaClinica;
use App\Modulos\HistoriasClinicas\Models\NotaPaciente;
use App\Modulos\HistoriasClinicas\Models\PacienteAlergia;
use App\Modulos\HistoriasClinicas\Models\PacienteAlerta;
use App\Modulos\HistoriasClinicas\Models\PacienteAntecedenteMedico;
use App\Modulos\HistoriasClinicas\Models\PacienteHabitoOral;
use App\Modulos\HistoriasClinicas\Models\PacienteHigieneOral;
use App\Modulos\HistoriasClinicas\Models\PacienteMedicamento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';

    protected $fillable = [
        'cliente_id',
        'codigo_paciente',
        'tipo_identificacion_id',
        'numero_identificacion',
        'primer_apellido',
        'segundo_apellido',
        'nombres',
        'fecha_nacimiento',
        'edad',
        'sexo_id',
        'estado_civil_id',
        'direccion',
        'barrio_vereda',
        'ciudad',
        'telefono',
        'email',
        'ocupacion',
        'regimen_salud',
        'eps',
        'subsidio',
        'acompanante_nombre',
        'acompanante_telefono',
        'responsable_nombre',
        'responsable_telefono',
        'parentesco',
        'observaciones',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function tipoIdentificacion()
    {
        return $this->belongsTo(TipoIdentificacion::class, 'tipo_identificacion_id');
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'sexo_id');
    }

    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class, 'estado_civil_id');
    }

    public function historiaClinica()
    {
        return $this->hasOne(HistoriaClinica::class, 'paciente_id');
    }

    public function contactosEmergencia()
    {
        return $this->hasMany(PacienteContactoEmergencia::class, 'paciente_id');
    }

    public function antecedentesMedicos()
    {
        return $this->hasMany(PacienteAntecedenteMedico::class, 'paciente_id');
    }

    public function medicamentos()
    {
        return $this->hasMany(PacienteMedicamento::class, 'paciente_id');
    }

    public function alergias()
    {
        return $this->hasMany(PacienteAlergia::class, 'paciente_id');
    }

    public function habitoOral()
    {
        return $this->hasOne(PacienteHabitoOral::class, 'paciente_id');
    }

    public function higieneOral()
    {
        return $this->hasOne(PacienteHigieneOral::class, 'paciente_id');
    }

    public function alertas()
    {
        return $this->hasMany(PacienteAlerta::class, 'paciente_id');
    }

    public function notas()
    {
        return $this->hasMany(NotaPaciente::class, 'paciente_id');
    }

    public function citas()
    {
        return $this->hasMany(\App\Modulos\Citas\Models\Cita::class, 'paciente_id');
    }

    public function consultas()
    {
        return $this->hasMany(\App\Modulos\Consultas\Models\Consulta::class, 'paciente_id');
    }

    public function odontogramaRegistros()
    {
        return $this->hasMany(\App\Modulos\Odontograma\Models\OdontogramaRegistro::class, 'paciente_id');
    }

    public function diagnosticos()
    {
        return $this->hasMany(\App\Modulos\Diagnosticos\Models\Diagnostico::class, 'paciente_id')->orderByDesc('id');
    }

    public function planesTratamiento()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\PlanTratamiento::class, 'paciente_id')->orderByDesc('id');
    }

    public function procedimientosRealizados()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\ProcedimientoRealizado::class, 'paciente_id')->orderByDesc('fecha')->orderByDesc('id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres.' '.$this->primer_apellido.' '.($this->segundo_apellido ?? ''));
    }
}
