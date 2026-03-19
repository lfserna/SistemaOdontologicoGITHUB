<?php

namespace App\Modulos\Citas\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores';

    protected $fillable = [
        'cliente_id',
        'usuario_id',
        'registro_profesional',
        'firma_path',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function especialidades()
    {
        return $this->belongsToMany(Especialidad::class, 'doctor_especialidades', 'doctor_id', 'especialidad_id');
    }

    public function citas()
    {
        return $this->hasMany(Cita::class, 'doctor_id');
    }

    public function consultas()
    {
        return $this->hasMany(\App\Modulos\Consultas\Models\Consulta::class, 'doctor_id');
    }

    public function planesTratamiento()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\PlanTratamiento::class, 'doctor_id');
    }

    public function procedimientosRealizados()
    {
        return $this->hasMany(\App\Modulos\Tratamientos\Models\ProcedimientoRealizado::class, 'doctor_id');
    }

    public function getNombreMostrarAttribute(): string
    {
        if ($this->usuario) {
            return trim(($this->usuario->nombres ?? '').' '.($this->usuario->apellidos ?? ''));
        }

        return 'Doctor #'.$this->id;
    }
}
