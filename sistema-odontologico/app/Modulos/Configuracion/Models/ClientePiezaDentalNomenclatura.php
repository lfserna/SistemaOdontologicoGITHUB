<?php

namespace App\Modulos\Configuracion\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientePiezaDentalNomenclatura extends Model
{
    use HasFactory;

    protected $table = 'cliente_pieza_dental_nomenclaturas';

    protected $fillable = [
        'cliente_id',
        'pieza_dental_id',
        'codigo_mostrado',
        'nombre_mostrado',
    ];
}
