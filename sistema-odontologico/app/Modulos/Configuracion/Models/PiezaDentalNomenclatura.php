<?php

namespace App\Modulos\Configuracion\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiezaDentalNomenclatura extends Model
{
    use HasFactory;

    protected $table = 'pieza_dental_nomenclaturas';

    protected $fillable = [
        'pieza_dental_id',
        'nomenclatura_dental_id',
        'codigo_mostrado',
        'nombre_mostrado',
    ];
}
