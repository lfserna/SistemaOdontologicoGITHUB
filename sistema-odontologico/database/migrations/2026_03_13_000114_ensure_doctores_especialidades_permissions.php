<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $permisos = [
            [
                'slug' => 'doctores.ver',
                'modulo' => 'Doctores',
                'nombre' => 'Ver doctores',
                'descripcion' => 'Puede consultar el directorio de doctores.',
            ],
            [
                'slug' => 'doctores.crear',
                'modulo' => 'Doctores',
                'nombre' => 'Crear doctores',
                'descripcion' => 'Puede registrar nuevos doctores.',
            ],
            [
                'slug' => 'doctores.editar',
                'modulo' => 'Doctores',
                'nombre' => 'Editar doctores',
                'descripcion' => 'Puede modificar doctores existentes.',
            ],
            [
                'slug' => 'doctores.eliminar',
                'modulo' => 'Doctores',
                'nombre' => 'Eliminar doctores',
                'descripcion' => 'Puede eliminar o desactivar doctores.',
            ],
            [
                'slug' => 'especialidades.ver',
                'modulo' => 'Especialidades',
                'nombre' => 'Ver especialidades',
                'descripcion' => 'Puede consultar el catálogo de especialidades.',
            ],
            [
                'slug' => 'especialidades.crear',
                'modulo' => 'Especialidades',
                'nombre' => 'Crear especialidades',
                'descripcion' => 'Puede registrar nuevas especialidades clínicas.',
            ],
            [
                'slug' => 'especialidades.editar',
                'modulo' => 'Especialidades',
                'nombre' => 'Editar especialidades',
                'descripcion' => 'Puede modificar especialidades clínicas.',
            ],
            [
                'slug' => 'especialidades.eliminar',
                'modulo' => 'Especialidades',
                'nombre' => 'Eliminar especialidades',
                'descripcion' => 'Puede eliminar o desactivar especialidades clínicas.',
            ],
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
        DB::table('permisos')
            ->whereIn('slug', [
                'doctores.ver',
                'doctores.crear',
                'doctores.editar',
                'doctores.eliminar',
                'especialidades.ver',
                'especialidades.crear',
                'especialidades.editar',
                'especialidades.eliminar',
            ])
            ->delete();
    }
};
