<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pieza_dental_nomenclaturas') && Schema::hasTable('piezas_dentales')) {
            DB::statement("DELETE pdn FROM pieza_dental_nomenclaturas pdn INNER JOIN piezas_dentales pd ON pd.id = pdn.pieza_dental_id WHERE pd.tipo_denticion <> 'permanente'");
        }

        if (Schema::hasTable('cliente_pieza_dental_nomenclaturas') && Schema::hasTable('piezas_dentales')) {
            DB::statement("DELETE cpdn FROM cliente_pieza_dental_nomenclaturas cpdn INNER JOIN piezas_dentales pd ON pd.id = cpdn.pieza_dental_id WHERE pd.tipo_denticion <> 'permanente'");
        }

        if (Schema::hasTable('nomenclaturas_dentales')) {
            DB::table('nomenclaturas_dentales')
                ->where('codigo', 'UNIVERSAL')
                ->update([
                    'descripcion' => 'Sistema numerico 1-32 para denticion permanente.',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
    }
};