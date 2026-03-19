<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteAntecedenteMedico extends Model
{
    use HasFactory;

    protected $table = 'paciente_antecedentes_medicos';

    protected $fillable = [
        'paciente_id',
        'tipo',
        'respuesta',
        'observaciones',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'respuesta' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public static function tiposCatalogo(): array
    {
        return [
            'tratamiento_medico_actual' => 'Tratamiento medico actual',
            'ingesta_medicamentos' => 'Ingesta de medicamentos',
            'reacciones_alergicas' => 'Reacciones alergicas',
            'problemas_sanguineos' => 'Problemas sanguineos',
            'tension_arterial' => 'Tension arterial',
            'enfermedades_respiratorias' => 'Enfermedades respiratorias',
            'cardiopatias' => 'Cardiopatias',
            'diabetes' => 'Diabetes',
            'gastritis' => 'Gastritis',
            'hepatitis' => 'Hepatitis',
            'enfermedades_renales' => 'Enfermedades renales',
            'embarazo' => 'Embarazo',
            'cirugias' => 'Cirugias',
            'otras' => 'Otras',
        ];
    }
}
