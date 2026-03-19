<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('configuraciones_cliente')) {
            return;
        }

        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            if (! Schema::hasColumn('configuraciones_cliente', 'color_primario')) {
                $table->string('color_primario', 7)->nullable()->after('zona_horaria');
            }
            if (! Schema::hasColumn('configuraciones_cliente', 'color_secundario')) {
                $table->string('color_secundario', 7)->nullable()->after('color_primario');
            }
            if (! Schema::hasColumn('configuraciones_cliente', 'color_sidebar')) {
                $table->string('color_sidebar', 7)->nullable()->after('color_secundario');
            }
            if (! Schema::hasColumn('configuraciones_cliente', 'color_sidebar_activo')) {
                $table->string('color_sidebar_activo', 7)->nullable()->after('color_sidebar');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('configuraciones_cliente')) {
            return;
        }

        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            foreach (['color_primario', 'color_secundario', 'color_sidebar', 'color_sidebar_activo'] as $column) {
                if (Schema::hasColumn('configuraciones_cliente', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
