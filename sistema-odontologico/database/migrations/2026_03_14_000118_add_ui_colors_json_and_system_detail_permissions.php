<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            if (! Schema::hasColumn('configuraciones_cliente', 'colores_ui')) {
                $table->json('colores_ui')->nullable()->after('zona_horaria');
            }
        });

        foreach ([
            [
                'slug' => 'configuracion.sistema.colores.editar',
                'modulo' => 'Configuracion',
                'nombre' => 'Editar colores del sistema',
                'descripcion' => 'Puede modificar la paleta visual del sistema para el cliente.',
            ],
            [
                'slug' => 'configuracion.sistema.zona_horaria.editar',
                'modulo' => 'Configuracion',
                'nombre' => 'Editar zona horaria del sistema',
                'descripcion' => 'Puede modificar la zona horaria del cliente dentro del modulo de configuracion del sistema.',
            ],
        ] as $permiso) {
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
        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            if (Schema::hasColumn('configuraciones_cliente', 'colores_ui')) {
                $table->dropColumn('colores_ui');
            }
        });

        DB::table('permisos')->whereIn('slug', [
            'configuracion.sistema.colores.editar',
            'configuracion.sistema.zona_horaria.editar',
        ])->delete();
    }
};