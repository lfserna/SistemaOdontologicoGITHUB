<?php

namespace App\Modulos\Configuracion\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteEstadoOdontograma extends Model
{
    use HasFactory;

    protected $table = 'cliente_estados_odontograma';

    protected $fillable = [
        'cliente_id',
        'estado_odontograma_id',
        'color_hex',
        'simbolo',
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
