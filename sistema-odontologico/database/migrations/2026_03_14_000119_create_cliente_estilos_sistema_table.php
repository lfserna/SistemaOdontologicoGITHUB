<?php

use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Support\TenantTheme;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente_estilos_sistema', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('nombre', 120);
            $table->string('descripcion', 180)->nullable();
            $table->json('colores_ui');
            $table->boolean('es_activo')->default(false);
            $table->foreignId('creado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();

            $table->index(['cliente_id', 'es_activo']);
            $table->index(['cliente_id', 'nombre']);
        });

        $now = now();

        ConfiguracionCliente::query()
            ->orderBy('cliente_id')
            ->get()
            ->each(function (ConfiguracionCliente $configuracion) use ($now): void {
                $theme = TenantTheme::resolve($configuracion);

                DB::table('cliente_estilos_sistema')->insert([
                    'cliente_id' => $configuracion->cliente_id,
                    'nombre' => 'Estilo principal',
                    'descripcion' => 'Estilo migrado desde la configuracion actual del cliente.',
                    'colores_ui' => json_encode($theme, JSON_UNESCAPED_UNICODE),
                    'es_activo' => true,
                    'creado_por' => Usuario::query()
                        ->where('cliente_id', $configuracion->cliente_id)
                        ->orderBy('id')
                        ->value('id'),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_estilos_sistema');
    }
};