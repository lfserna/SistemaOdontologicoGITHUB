<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('diagnosticos_catalogo')) {
            Schema::create('diagnosticos_catalogo', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
                $table->string('codigo', 30);
                $table->string('nombre', 150);
                $table->text('descripcion')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();

                $table->unique(['cliente_id', 'codigo']);
                $table->index(['cliente_id', 'activo']);
            });
        }

        if (! Schema::hasTable('diagnosticos')) {
            Schema::create('diagnosticos', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
                $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
                $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
                $table->foreignId('diagnostico_catalogo_id')->nullable()->constrained('diagnosticos_catalogo')->nullOnDelete();
                $table->foreignId('pieza_dental_id')->nullable()->constrained('piezas_dentales')->nullOnDelete();
                $table->text('descripcion');
                $table->string('tipo', 20)->default('presuntivo');
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->index(['cliente_id', 'consulta_id']);
                $table->index(['cliente_id', 'paciente_id']);
                $table->index(['cliente_id', 'tipo']);
            });
        }

        if (! Schema::hasTable('tratamientos_catalogo')) {
            Schema::create('tratamientos_catalogo', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
                $table->foreignId('especialidad_id')->nullable()->constrained('especialidades')->nullOnDelete();
                $table->string('codigo', 30);
                $table->string('nombre', 150);
                $table->text('descripcion')->nullable();
                $table->decimal('precio_base', 12, 2)->default(0);
                $table->unsignedInteger('duracion_estimada_min')->default(30);
                $table->boolean('requiere_pieza_dental')->default(false);
                $table->boolean('requiere_superficie_dental')->default(false);
                $table->boolean('activo')->default(true);
                $table->timestamps();

                $table->unique(['cliente_id', 'codigo']);
                $table->index(['cliente_id', 'activo']);
                $table->index(['cliente_id', 'especialidad_id']);
            });
        }

        if (! Schema::hasTable('planes_tratamiento')) {
            Schema::create('planes_tratamiento', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
                $table->foreignId('sucursal_id')->constrained('sucursales')->cascadeOnDelete();
                $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
                $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
                $table->foreignId('doctor_id')->nullable()->constrained('doctores')->nullOnDelete();
                $table->date('fecha');
                $table->string('estado', 25)->default('borrador');
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('descuento', 12, 2)->default(0);
                $table->decimal('total', 12, 2)->default(0);
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->index(['cliente_id', 'paciente_id']);
                $table->index(['cliente_id', 'consulta_id']);
                $table->index(['cliente_id', 'estado']);
            });
        }

        if (! Schema::hasTable('planes_tratamiento_detalle')) {
            Schema::create('planes_tratamiento_detalle', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('plan_tratamiento_id')->constrained('planes_tratamiento')->cascadeOnDelete();
                $table->foreignId('tratamiento_catalogo_id')->nullable()->constrained('tratamientos_catalogo')->nullOnDelete();
                $table->foreignId('pieza_dental_id')->nullable()->constrained('piezas_dentales')->nullOnDelete();
                $table->foreignId('superficie_dental_id')->nullable()->constrained('superficies_dentales')->nullOnDelete();
                $table->text('descripcion_personalizada')->nullable();
                $table->decimal('cantidad', 10, 2)->default(1);
                $table->decimal('precio_unitario', 12, 2)->default(0);
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->string('estado', 25)->default('pendiente');
                $table->unsignedTinyInteger('prioridad')->default(3);
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->index(['plan_tratamiento_id', 'estado']);
                $table->index(['pieza_dental_id']);
                $table->index(['superficie_dental_id']);
            });
        }

        if (! Schema::hasTable('procedimientos_realizados')) {
            Schema::create('procedimientos_realizados', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
                $table->foreignId('sucursal_id')->constrained('sucursales')->cascadeOnDelete();
                $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
                $table->foreignId('plan_tratamiento_detalle_id')->nullable()->constrained('planes_tratamiento_detalle')->nullOnDelete();
                $table->foreignId('tratamiento_catalogo_id')->nullable()->constrained('tratamientos_catalogo')->nullOnDelete();
                $table->foreignId('paciente_id')->constrained('pacientes')->cascadeOnDelete();
                $table->foreignId('doctor_id')->nullable()->constrained('doctores')->nullOnDelete();
                $table->foreignId('pieza_dental_id')->nullable()->constrained('piezas_dentales')->nullOnDelete();
                $table->date('fecha');
                $table->text('descripcion_procedimiento');
                $table->decimal('precio_aplicado', 12, 2)->default(0);
                $table->decimal('cantidad', 10, 2)->default(1);
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->index(['cliente_id', 'consulta_id']);
                $table->index(['cliente_id', 'paciente_id']);
                $table->index(['plan_tratamiento_detalle_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('procedimientos_realizados');
        Schema::dropIfExists('planes_tratamiento_detalle');
        Schema::dropIfExists('planes_tratamiento');
        Schema::dropIfExists('tratamientos_catalogo');
        Schema::dropIfExists('diagnosticos');
        Schema::dropIfExists('diagnosticos_catalogo');
    }
};