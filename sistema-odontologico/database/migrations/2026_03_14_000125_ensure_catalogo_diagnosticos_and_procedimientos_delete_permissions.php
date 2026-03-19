<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $permisos = [
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.ver', 'nombre' => 'Ver catálogo de diagnósticos', 'descripcion' => 'Puede consultar el catálogo de diagnósticos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.crear', 'nombre' => 'Crear catálogo de diagnósticos', 'descripcion' => 'Puede registrar diagnósticos de catálogo.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.editar', 'nombre' => 'Editar catálogo de diagnósticos', 'descripcion' => 'Puede editar diagnósticos de catálogo.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.catalogo.eliminar', 'nombre' => 'Eliminar catálogo de diagnósticos', 'descripcion' => 'Puede activar o inactivar diagnósticos de catálogo.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.eliminar', 'nombre' => 'Eliminar procedimientos realizados', 'descripcion' => 'Puede eliminar procedimientos realizados.'],
        ];

        foreach ($permisos as $permiso) {
            DB::table('permisos')->updateOrInsert(
                ['slug' => $permiso['slug']],
                [
                    'nombre' => $permiso['nombre'],
                    'modulo' => $permiso['modulo'],
                    'descripcion' => $permiso['descripcion'],
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('permisos')->whereIn('slug', [
            'diagnosticos.catalogo.ver',
            'diagnosticos.catalogo.crear',
            'diagnosticos.catalogo.editar',
            'diagnosticos.catalogo.eliminar',
            'procedimientos_realizados.eliminar',
        ])->delete();
    }
};
