<?php

namespace App\Modulos\Pacientes\Models;

use Illuminate\Database\Eloquent\Model;

class TipoIdentificacion extends Model
{
    protected $table = 'tipos_identificacion';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo',
    ];
}
