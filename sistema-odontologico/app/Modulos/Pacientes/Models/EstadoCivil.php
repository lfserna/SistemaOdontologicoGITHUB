<?php

namespace App\Modulos\Pacientes\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    protected $table = 'estados_civiles';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];
}
