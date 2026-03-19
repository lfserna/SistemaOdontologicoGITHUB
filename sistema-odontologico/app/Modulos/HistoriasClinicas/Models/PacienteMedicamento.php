<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteMedicamento extends Model
{
    use HasFactory;

    protected $table = 'paciente_medicamentos';

    protected $fillable = [
        'paciente_id',
        'medicamento',
        'dosis',
        'frecuencia',
        'fecha_inicio',
        'fecha_fin',
        'activo',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'activo' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}
