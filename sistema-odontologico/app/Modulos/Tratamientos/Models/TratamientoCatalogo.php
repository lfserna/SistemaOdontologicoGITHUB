<?php

namespace App\Modulos\Tratamientos\Models;

use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Clientes\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TratamientoCatalogo extends Model
{
    use HasFactory;

    protected $table = 'tratamientos_catalogo';

    protected $fillable = [
        'cliente_id',
        'especialidad_id',
        'codigo',
        'nombre',
        'descripcion',
        'precio_base',
        'duracion_estimada_min',
        'requiere_pieza_dental',
        'requiere_superficie_dental',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_base' => 'decimal:2',
            'duracion_estimada_min' => 'integer',
            'requiere_pieza_dental' => 'boolean',
            'requiere_superficie_dental' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    public function detallesPlan()
    {
        return $this->hasMany(PlanTratamientoDetalle::class, 'tratamiento_catalogo_id');
    }
}