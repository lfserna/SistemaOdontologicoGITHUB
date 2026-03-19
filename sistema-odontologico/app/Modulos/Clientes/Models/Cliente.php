<?php

namespace App\Modulos\Clientes\Models;

use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'codigo',
        'nombre_comercial',
        'razon_social',
        'nit',
        'telefono',
        'email',
        'direccion',
        'ciudad',
        'pais',
        'logo_path',
        'estado',
    ];

    public function sucursales()
    {
        return $this->hasMany(Sucursal::class, 'cliente_id');
    }

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'cliente_id');
    }
}
