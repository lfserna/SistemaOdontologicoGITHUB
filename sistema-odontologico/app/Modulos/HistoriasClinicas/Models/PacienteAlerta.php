<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteAlerta extends Model
{
    use HasFactory;

    protected $table = 'paciente_alertas';

    protected $fillable = [
        'paciente_id',
        'tipo',
        'mensaje',
        'nivel',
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

    public static function niveles(): array
    {
        return [
            'info' => 'Info',
            'warning' => 'Warning',
            'danger' => 'Danger',
        ];
    }
}
