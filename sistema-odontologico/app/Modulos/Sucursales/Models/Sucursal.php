<?php

namespace App\Modulos\Sucursales\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    use HasFactory;

    protected $table = 'sucursales';

    protected $fillable = [
        'cliente_id',
        'codigo',
        'nombre',
        'direccion',
        'telefono',
        'email',
        'ciudad',
        'responsable',
        'hora_apertura',
        'hora_cierre',
        'estado',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_sucursales', 'sucursal_id', 'usuario_id');
    }
}
