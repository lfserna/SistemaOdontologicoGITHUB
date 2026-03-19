<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('configuraciones_cliente')) {
            return;
        }

        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            if (! Schema::hasColumn('configuraciones_cliente', 'modo_disponibilidad_citas')) {
                $table->string('modo_disponibilidad_citas', 40)
                    ->default('POR_DOCTOR')
                    ->after('nomenclatura_dental');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('configuraciones_cliente')) {
            return;
        }

        Schema::table('configuraciones_cliente', function (Blueprint $table): void {
            if (Schema::hasColumn('configuraciones_cliente', 'modo_disponibilidad_citas')) {
                $table->dropColumn('modo_disponibilidad_citas');
            }
        });
    }
};
