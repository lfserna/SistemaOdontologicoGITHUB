<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteHabitoOral extends Model
{
    use HasFactory;

    protected $table = 'paciente_habitos_orales';

    protected $fillable = [
        'paciente_id',
        'respiracion_bucal',
        'queilofagia',
        'succion_digital',
        'lengua_protractil',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'respiracion_bucal' => 'boolean',
            'queilofagia' => 'boolean',
            'succion_digital' => 'boolean',
            'lengua_protractil' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}
