<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();

        $permisos = [
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.editar', 'nombre' => 'Editar diagnosticos', 'descripcion' => 'Puede actualizar diagnosticos clinicos.'],
            ['modulo' => 'Diagnosticos', 'slug' => 'diagnosticos.eliminar', 'nombre' => 'Eliminar diagnosticos', 'descripcion' => 'Puede eliminar diagnosticos clinicos.'],

            ['modulo' => 'Tratamientos', 'slug' => 'tratamientos.eliminar', 'nombre' => 'Eliminar tratamientos de catalogo', 'descripcion' => 'Puede activar o desactivar tratamientos de catalogo.'],

            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.ver', 'nombre' => 'Ver planes de tratamiento', 'descripcion' => 'Puede consultar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.crear', 'nombre' => 'Crear planes de tratamiento', 'descripcion' => 'Puede crear planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.editar', 'nombre' => 'Editar planes de tratamiento', 'descripcion' => 'Puede editar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.aprobar', 'nombre' => 'Aprobar planes de tratamiento', 'descripcion' => 'Puede aprobar planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.cancelar', 'nombre' => 'Cancelar planes de tratamiento', 'descripcion' => 'Puede cancelar planes de tratamiento.'],

            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.agregar', 'nombre' => 'Agregar detalle al plan', 'descripcion' => 'Puede agregar detalles a planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.editar', 'nombre' => 'Editar detalle del plan', 'descripcion' => 'Puede editar detalles de planes de tratamiento.'],
            ['modulo' => 'PlanesTratamiento', 'slug' => 'planes_tratamiento.detalle.eliminar', 'nombre' => 'Eliminar detalle del plan', 'descripcion' => 'Puede eliminar detalles de planes de tratamiento.'],

            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.ver', 'nombre' => 'Ver procedimientos realizados', 'descripcion' => 'Puede consultar procedimientos realizados.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.crear', 'nombre' => 'Registrar procedimientos realizados', 'descripcion' => 'Puede registrar procedimientos realizados.'],
            ['modulo' => 'Procedimientos', 'slug' => 'procedimientos_realizados.editar', 'nombre' => 'Editar procedimientos realizados', 'descripcion' => 'Puede editar procedimientos realizados.'],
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
            'diagnosticos.editar',
            'diagnosticos.eliminar',
            'tratamientos.eliminar',
            'planes_tratamiento.ver',
            'planes_tratamiento.crear',
            'planes_tratamiento.editar',
            'planes_tratamiento.aprobar',
            'planes_tratamiento.cancelar',
            'planes_tratamiento.detalle.agregar',
            'planes_tratamiento.detalle.editar',
            'planes_tratamiento.detalle.eliminar',
            'procedimientos_realizados.ver',
            'procedimientos_realizados.crear',
            'procedimientos_realizados.editar',
        ])->delete();
    }
};
