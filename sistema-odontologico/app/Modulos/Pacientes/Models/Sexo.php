<?php

namespace App\Modulos\Pacientes\Models;

use Illuminate\Database\Eloquent\Model;

class Sexo extends Model
{
    protected $table = 'sexos';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo',
    ];
}
