<?php

namespace App\Modulos\Configuracion\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteEstiloSistema extends Model
{
    use HasFactory;

    protected $table = 'cliente_estilos_sistema';

    protected $fillable = [
        'cliente_id',
        'nombre',
        'descripcion',
        'colores_ui',
        'es_activo',
        'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'colores_ui' => 'array',
            'es_activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }
}