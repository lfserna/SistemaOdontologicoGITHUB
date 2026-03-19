<?php

namespace App\Modulos\Configuracion\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteSuperficieDental extends Model
{
    use HasFactory;

    protected $table = 'cliente_superficies_dentales';

    protected $fillable = [
        'cliente_id',
        'superficie_dental_id',
        'codigo_personalizado',
        'nombre_personalizado',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }
}
