<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cliente_estados_odontograma', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('estado_odontograma_id');
            $table->string('color_hex', 20)->nullable();
            $table->string('simbolo', 20)->nullable();
            $table->string('nombre_personalizado', 120)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['cliente_id', 'estado_odontograma_id'], 'uq_cliente_estado_odontograma');
            $table->foreign('cliente_id')->references('id')->on('clientes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('estado_odontograma_id')->references('id')->on('estados_odontograma')->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::create('cliente_superficies_dentales', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('superficie_dental_id');
            $table->string('codigo_personalizado', 10)->nullable();
            $table->string('nombre_personalizado', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['cliente_id', 'superficie_dental_id'], 'uq_cliente_superficie_dental');
            $table->foreign('cliente_id')->references('id')->on('clientes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('superficie_dental_id')->references('id')->on('superficies_dentales')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_superficies_dentales');
        Schema::dropIfExists('cliente_estados_odontograma');
    }
};
