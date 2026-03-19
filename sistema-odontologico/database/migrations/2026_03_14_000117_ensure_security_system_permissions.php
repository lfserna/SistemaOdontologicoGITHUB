<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $permisos = [
            ['slug' => 'seguridad.clientes.editar', 'modulo' => 'Seguridad', 'nombre' => 'Editar clientes', 'descripcion' => 'Puede editar clientes.'],
            ['slug' => 'seguridad.clientes.eliminar', 'modulo' => 'Seguridad', 'nombre' => 'Desactivar clientes', 'descripcion' => 'Puede activar o desactivar clientes.'],
            ['slug' => 'seguridad.sucursales.editar', 'modulo' => 'Seguridad', 'nombre' => 'Editar sucursales', 'descripcion' => 'Puede editar sucursales.'],
            ['slug' => 'seguridad.sucursales.eliminar', 'modulo' => 'Seguridad', 'nombre' => 'Desactivar sucursales', 'descripcion' => 'Puede activar o desactivar sucursales.'],
            ['slug' => 'seguridad.usuarios.editar', 'modulo' => 'Seguridad', 'nombre' => 'Editar usuarios', 'descripcion' => 'Puede editar usuarios.'],
            ['slug' => 'seguridad.usuarios.eliminar', 'modulo' => 'Seguridad', 'nombre' => 'Desactivar usuarios', 'descripcion' => 'Puede activar o desactivar usuarios.'],
            ['slug' => 'configuracion.sistema.ver', 'modulo' => 'Configuracion', 'nombre' => 'Ver configuracion del sistema', 'descripcion' => 'Puede visualizar configuracion del sistema del cliente.'],
            ['slug' => 'configuracion.sistema.editar', 'modulo' => 'Configuracion', 'nombre' => 'Editar configuracion del sistema', 'descripcion' => 'Puede editar zona horaria y colores del sistema.'],
        ];

        foreach ($permisos as $permiso) {
            DB::table('permisos')->updateOrInsert(
                ['slug' => $permiso['slug']],
                [
                    'modulo' => $permiso['modulo'],
                    'nombre' => $permiso['nombre'],
                    'descripcion' => $permiso['descripcion'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('permisos')->whereIn('slug', [
            'seguridad.clientes.editar',
            'seguridad.clientes.eliminar',
            'seguridad.sucursales.editar',
            'seguridad.sucursales.eliminar',
            'seguridad.usuarios.editar',
            'seguridad.usuarios.eliminar',
            'configuracion.sistema.ver',
            'configuracion.sistema.editar',
        ])->delete();
    }
};
