<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteHigieneOral extends Model
{
    use HasFactory;

    protected $table = 'paciente_higiene_oral';

    protected $fillable = [
        'paciente_id',
        'nivel_higiene',
        'frecuencia_cepillado',
        'usa_seda_dental',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'usa_seda_dental' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public static function nivelesHigiene(): array
    {
        return [
            'buena' => 'Buena',
            'regular' => 'Regular',
            'mala' => 'Mala',
        ];
    }

    public static function frecuenciasCepillado(): array
    {
        return [
            'una_vez' => 'Una vez',
            'dos_veces' => 'Dos veces',
            'tres_veces' => 'Tres veces',
            'mas_de_tres' => 'Mas de tres',
        ];
    }
}
