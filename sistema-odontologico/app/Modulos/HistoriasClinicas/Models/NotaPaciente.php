<?php

namespace App\Modulos\HistoriasClinicas\Models;

use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotaPaciente extends Model
{
    use HasFactory;

    protected $table = 'notas_paciente';

    protected $fillable = [
        'paciente_id',
        'titulo',
        'descripcion',
        'created_by',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }
}
