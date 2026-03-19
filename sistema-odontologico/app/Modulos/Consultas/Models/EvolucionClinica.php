<?php

namespace App\Modulos\Consultas\Models;

use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvolucionClinica extends Model
{
    use HasFactory;

    protected $table = 'evoluciones_clinicas';

    protected $fillable = [
        'consulta_id',
        'descripcion',
        'created_by',
    ];

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'consulta_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }
}
