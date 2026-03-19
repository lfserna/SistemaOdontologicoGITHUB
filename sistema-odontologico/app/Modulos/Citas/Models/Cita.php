<?php

namespace App\Modulos\Citas\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'cliente_id',
        'sucursal_id',
        'paciente_id',
        'doctor_id',
        'especialidad_id',
        'estado_cita_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'duracion_minutos',
        'motivo',
        'observaciones',
        'recordatorio_enviado',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'hora_inicio' => 'datetime:H:i',
            'hora_fin' => 'datetime:H:i',
            'duracion_minutos' => 'integer',
            'recordatorio_enviado' => 'boolean',
        ];
    }

    public function getDuracionMinutosCalculadaAttribute(): ?int
    {
        if (! empty($this->duracion_minutos)) {
            return (int) $this->duracion_minutos;
        }

        if (! $this->hora_inicio || ! $this->hora_fin) {
            return null;
        }

        return Carbon::parse($this->hora_inicio)->diffInMinutes(Carbon::parse($this->hora_fin));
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

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoCita::class, 'estado_cita_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    public function actualizador()
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }

    public function consulta()
    {
        return $this->hasOne(\App\Modulos\Consultas\Models\Consulta::class, 'cita_id');
    }
}
