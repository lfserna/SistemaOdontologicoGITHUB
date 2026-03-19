<?php

namespace App\Modulos\Tratamientos\Models;

use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanTratamiento extends Model
{
    use HasFactory;

    protected $table = 'planes_tratamiento';

    protected $fillable = [
        'cliente_id',
        'sucursal_id',
        'paciente_id',
        'consulta_id',
        'doctor_id',
        'fecha',
        'estado',
        'subtotal',
        'descuento',
        'total',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'subtotal' => 'decimal:2',
            'descuento' => 'decimal:2',
            'total' => 'decimal:2',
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

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'consulta_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function detalles()
    {
        return $this->hasMany(PlanTratamientoDetalle::class, 'plan_tratamiento_id');
    }
}