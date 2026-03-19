<?php

namespace App\Modulos\Seguridad\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'cliente_id',
        'nombres',
        'apellidos',
        'username',
        'email',
        'telefono',
        'password',
        'activo',
        'ultimo_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'activo' => 'boolean',
            'ultimo_login_at' => 'datetime',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function sucursales()
    {
        return $this->belongsToMany(Sucursal::class, 'usuario_sucursales', 'usuario_id', 'sucursal_id');
    }

    public function permisosDirectos()
    {
        return $this->belongsToMany(Permiso::class, 'usuario_permiso', 'usuario_id', 'permiso_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'usuario_id', 'rol_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->getPermisosSlugsCached()->contains('super.admin');
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        return $this->getPermisosSlugsCached()->contains($slug);
    }

    public function hasAnyPermission(array $slugs): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $all = $this->getPermisosSlugsCached();
        foreach ($slugs as $slug) {
            if ($all->contains($slug)) {
                return true;
            }
        }

        return false;
    }

    private function getPermisosSlugsCached(): Collection
    {
        static $cache = [];
        $key = 'u_' . $this->id;
        if (! isset($cache[$key])) {
            $directos = DB::table('usuario_permiso')
                ->join('permisos', 'permisos.id', '=', 'usuario_permiso.permiso_id')
                ->where('usuario_permiso.usuario_id', $this->id)
                ->pluck('permisos.slug');

            $porRol = DB::table('usuario_rol')
                ->join('rol_permiso', 'rol_permiso.rol_id', '=', 'usuario_rol.rol_id')
                ->join('permisos', 'permisos.id', '=', 'rol_permiso.permiso_id')
                ->where('usuario_rol.usuario_id', $this->id)
                ->pluck('permisos.slug');

            $cache[$key] = $directos->merge($porRol)->unique()->values();
        }
        return $cache[$key];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres.' '.$this->apellidos);
    }
}
