<?php

namespace App\Modulos\Consultas\Models;

use App\Modulos\Citas\Models\Cita;
use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\HistoriasClinicas\Models\HistoriaClinica;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use HasFactory;

    protected $table = 'consultas';

    protected $fillable = [
        'cliente_id',
        'sucursal_id',
        'paciente_id',
        'historia_clinica_id',
        'cita_id',
        'doctor_id',
        'especialidad_id',
        'fecha_consulta',
        'motivo_consulta',
        'anamnesis_resumen',
        'examen_clinico',
        'observaciones',
        'proxima_cita_sugerida',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha_consulta' => 'datetime',
            'proxima_cita_sugerida' => 'datetime',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function historiaClinica()
    {
        return $this->belongsTo(HistoriaClinica::class, 'historia_clinica_id');
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'cita_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    public function actualizador()
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }

    public function evoluciones()
    {
        return $this->hasMany(EvolucionClinica::class, 'consulta_id')->orderByDesc('created_at');
    }

    public function odontogramaRegistros()
    {
        return $this->hasMany(\App\Modulos\Odontograma\Models\OdontogramaRegistro::class, 'consulta_id')->orderByDesc('fecha_registro')->orderByDesc('id');
    }

    public function diagnosticos()
    {
        return $this->hasMany(\App\Modulos\Diagnosticos\Models\Diagnostico::class, 'consulta_id')->orderByDesc('id');
    }

    public function planesTratamiento()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\PlanTratamiento::class, 'consulta_id')->orderByDesc('id');
    }

    public function procedimientosRealizados()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\ProcedimientoRealizado::class, 'consulta_id')->orderByDesc('fecha')->orderByDesc('id');
    }
}
