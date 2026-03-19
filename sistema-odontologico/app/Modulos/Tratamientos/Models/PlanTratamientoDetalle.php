<?php

namespace App\Modulos\Tratamientos\Models;

use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Odontograma\Models\SuperficieDental;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanTratamientoDetalle extends Model
{
    use HasFactory;

    protected $table = 'planes_tratamiento_detalle';

    protected $fillable = [
        'plan_tratamiento_id',
        'tratamiento_catalogo_id',
        'pieza_dental_id',
        'superficie_dental_id',
        'descripcion_personalizada',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'estado',
        'prioridad',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'decimal:2',
            'precio_unitario' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'prioridad' => 'integer',
        ];
    }

    public function plan()
    {
        return $this->belongsTo(PlanTratamiento::class, 'plan_tratamiento_id');
    }

    public function tratamientoCatalogo()
    {
        return $this->belongsTo(TratamientoCatalogo::class, 'tratamiento_catalogo_id');
    }

    public function piezaDental()
    {
        return $this->belongsTo(PiezaDental::class, 'pieza_dental_id');
    }

    public function superficieDental()
    {
        return $this->belongsTo(SuperficieDental::class, 'superficie_dental_id');
    }

    public function procedimientosRealizados()
    {
        return $this->hasMany(ProcedimientoRealizado::class, 'plan_tratamiento_detalle_id');
    }
}