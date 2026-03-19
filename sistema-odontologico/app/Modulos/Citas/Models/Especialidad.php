<?php

namespace App\Modulos\Citas\Models;

use App\Modulos\Clientes\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    use HasFactory;

    protected $table = 'especialidades';

    protected $fillable = [
        'cliente_id',
        'nombre',
        'descripcion',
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

    public function citas()
    {
        return $this->hasMany(Cita::class, 'especialidad_id');
    }

    public function consultas()
    {
        return $this->hasMany(\App\Modulos\Consultas\Models\Consulta::class, 'especialidad_id');
    }
}
