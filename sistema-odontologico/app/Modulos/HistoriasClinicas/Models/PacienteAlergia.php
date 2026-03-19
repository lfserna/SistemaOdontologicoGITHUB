<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteAlergia extends Model
{
    use HasFactory;

    protected $table = 'paciente_alergias';

    protected $fillable = [
        'paciente_id',
        'alergia',
        'descripcion',
        'nivel_alerta',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public static function nivelesAlerta(): array
    {
        return [
            'bajo' => 'Bajo',
            'medio' => 'Medio',
            'alto' => 'Alto',
            'critico' => 'Critico',
        ];
    }
}
