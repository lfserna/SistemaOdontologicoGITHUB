<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    use HasFactory;

    protected $table = 'historias_clinicas';

    protected $fillable = [
        'cliente_id',
        'paciente_id',
        'numero_historia',
        'fecha_apertura',
        'motivo_consulta_inicial',
        'antecedentes_odontologicos',
        'alteraciones_atm',
        'otros_antecedentes',
        'interpretacion_radiografica_general',
        'diagnosticos_definitivos_texto',
        'observaciones_generales',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'date',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    public function actualizador()
    {
        return $this->belongsTo(Usuario::class, 'updated_by');
    }

    public function consultas()
    {
        return $this->hasMany(\App\Modulos\Consultas\Models\Consulta::class, 'historia_clinica_id');
    }
}
