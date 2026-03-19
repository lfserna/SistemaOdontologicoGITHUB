<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cliente_pieza_dental_nomenclaturas', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('pieza_dental_id');
            $table->string('codigo_mostrado', 20)->nullable();
            $table->string('nombre_mostrado', 150)->nullable();
            $table->timestamps();

            $table->unique(['cliente_id', 'pieza_dental_id'], 'uq_cliente_pieza_dental_nomenclatura');
            $table->foreign('cliente_id')->references('id')->on('clientes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('pieza_dental_id')->references('id')->on('piezas_dentales')->cascadeOnUpdate()->cascadeOnDelete();
        });

        if (Schema::hasTable('nomenclaturas_dentales')) {
            DB::table('nomenclaturas_dentales')->updateOrInsert(
                ['codigo' => 'PERSONALIZADO'],
                [
                    'nombre' => 'Personalizado',
                    'descripcion' => 'Nomenclatura personalizada por cliente y pieza dental.',
                    'activo' => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_pieza_dental_nomenclaturas');

        if (Schema::hasTable('nomenclaturas_dentales')) {
            DB::table('nomenclaturas_dentales')->where('codigo', 'PERSONALIZADO')->delete();
        }
    }
};
