<?php

namespace App\Modulos\Tratamientos\Models;

use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcedimientoRealizado extends Model
{
    use HasFactory;

    protected $table = 'procedimientos_realizados';

    protected $fillable = [
        'cliente_id',
        'sucursal_id',
        'consulta_id',
        'plan_tratamiento_detalle_id',
        'tratamiento_catalogo_id',
        'paciente_id',
        'doctor_id',
        'pieza_dental_id',
        'fecha',
        'descripcion_procedimiento',
        'precio_aplicado',
        'cantidad',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'precio_aplicado' => 'decimal:2',
            'cantidad' => 'decimal:2',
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

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'consulta_id');
    }

    public function planDetalle()
    {
        return $this->belongsTo(PlanTratamientoDetalle::class, 'plan_tratamiento_detalle_id');
    }

    public function tratamientoCatalogo()
    {
        return $this->belongsTo(TratamientoCatalogo::class, 'tratamiento_catalogo_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function piezaDental()
    {
        return $this->belongsTo(PiezaDental::class, 'pieza_dental_id');
    }
}