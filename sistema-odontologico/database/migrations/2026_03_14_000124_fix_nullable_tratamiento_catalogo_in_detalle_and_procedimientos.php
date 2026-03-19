<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('planes_tratamiento_detalle')) {
            DB::statement('ALTER TABLE `planes_tratamiento_detalle` MODIFY `tratamiento_catalogo_id` BIGINT UNSIGNED NULL');
        }

        if (Schema::hasTable('procedimientos_realizados')) {
            DB::statement('ALTER TABLE `procedimientos_realizados` MODIFY `tratamiento_catalogo_id` BIGINT UNSIGNED NULL');
        }
    }

    public function down(): void
    {
        // En esta fase el valor nulo es requerido para flujos manuales,
        // por lo que no se revierte a NOT NULL.
    }
};
