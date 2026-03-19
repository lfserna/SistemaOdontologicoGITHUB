<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nomenclaturas_dentales', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 120);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('pieza_dental_nomenclaturas', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('pieza_dental_id');
            $table->unsignedBigInteger('nomenclatura_dental_id');
            $table->string('codigo_mostrado', 20);
            $table->string('nombre_mostrado', 150)->nullable();
            $table->timestamps();

            $table->unique(['pieza_dental_id', 'nomenclatura_dental_id'], 'uq_pieza_nomenclatura');
            $table->foreign('pieza_dental_id')->references('id')->on('piezas_dentales')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('nomenclatura_dental_id')->references('id')->on('nomenclaturas_dentales')->cascadeOnUpdate()->cascadeOnDelete();
        });

        DB::table('nomenclaturas_dentales')->insert([
            [
                'codigo' => 'FDI',
                'nombre' => 'Federacion Dental Internacional',
                'descripcion' => 'Nomenclatura numerica por cuadrante y posicion.',
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'UNIVERSAL',
                'nombre' => 'Universal',
                'descripcion' => 'Sistema numerico 1-32 para denticion permanente.',
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codigo' => 'PALMER',
                'nombre' => 'Palmer',
                'descripcion' => 'Sistema por cuadrante y posicion relativa desde linea media.',
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        if (! Schema::hasTable('piezas_dentales')) {
            return;
        }

        $nomenclaturas = DB::table('nomenclaturas_dentales')->pluck('id', 'codigo');
        $piezas = DB::table('piezas_dentales')
            ->where('tipo_denticion', 'permanente')
            ->where('activo', 1)
            ->get(['id', 'codigo', 'nombre']);

        $universalMap = [
            '18' => '1', '17' => '2', '16' => '3', '15' => '4', '14' => '5', '13' => '6', '12' => '7', '11' => '8',
            '21' => '9', '22' => '10', '23' => '11', '24' => '12', '25' => '13', '26' => '14', '27' => '15', '28' => '16',
            '38' => '17', '37' => '18', '36' => '19', '35' => '20', '34' => '21', '33' => '22', '32' => '23', '31' => '24',
            '41' => '25', '42' => '26', '43' => '27', '44' => '28', '45' => '29', '46' => '30', '47' => '31', '48' => '32',
        ];

        $rows = [];
        foreach ($piezas as $pieza) {
            $codigo = (string) $pieza->codigo;
            $q = (int) substr($codigo, 0, 1);
            $pos = (int) substr($codigo, 1, 1);

            $palmerCuadrante = match ($q) {
                1, 5 => 'UR',
                2, 6 => 'UL',
                3, 7 => 'LL',
                4, 8 => 'LR',
                default => 'Q',
            };

            $palmerPos = match (true) {
                $q >= 1 && $q <= 4 => (string) $pos,
                default => (string) $pos,
            };

            $rows[] = [
                'pieza_dental_id' => $pieza->id,
                'nomenclatura_dental_id' => $nomenclaturas['FDI'],
                'codigo_mostrado' => $codigo,
                'nombre_mostrado' => $pieza->nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $rows[] = [
                'pieza_dental_id' => $pieza->id,
                'nomenclatura_dental_id' => $nomenclaturas['UNIVERSAL'],
                'codigo_mostrado' => $universalMap[$codigo] ?? $codigo,
                'nombre_mostrado' => $pieza->nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $rows[] = [
                'pieza_dental_id' => $pieza->id,
                'nomenclatura_dental_id' => $nomenclaturas['PALMER'],
                'codigo_mostrado' => $palmerCuadrante.'-'.$palmerPos,
                'nombre_mostrado' => $pieza->nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($rows, 300) as $chunk) {
            DB::table('pieza_dental_nomenclaturas')->insert($chunk);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pieza_dental_nomenclaturas');
        Schema::dropIfExists('nomenclaturas_dentales');
    }
};
