<?php

namespace App\Modulos\Seguridad\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    protected $table = 'permisos';

    protected $fillable = [
        'nombre',
        'slug',
        'modulo',
        'descripcion',
    ];

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'usuario_permiso', 'permiso_id', 'usuario_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_permiso', 'permiso_id', 'rol_id');
    }
}
