<?php

namespace App\Modulos\Configuracion\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfiguracionCliente extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cliente';

    protected $fillable = [
        'cliente_id',
        'moneda',
        'simbolo_moneda',
        'formato_fecha',
        'formato_hora',
        'zona_horaria',
        'colores_ui',
        'color_primario',
        'color_secundario',
        'color_sidebar',
        'color_sidebar_activo',
        'tema',
        'nomenclatura_dental',
        'modo_disponibilidad_citas',
        'filas_por_pagina',
        'duracion_cita_default',
        'recordatorios_activos',
    ];

    protected function casts(): array
    {
        return [
            'colores_ui' => 'array',
            'filas_por_pagina' => 'integer',
            'duracion_cita_default' => 'integer',
            'recordatorios_activos' => 'boolean',
        ];
    }
}
