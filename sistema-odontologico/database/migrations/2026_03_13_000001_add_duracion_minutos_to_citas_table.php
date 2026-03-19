<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->unsignedSmallInteger('duracion_minutos')->nullable()->after('hora_fin');
        });

        DB::table('citas')
            ->select(['id', 'hora_inicio', 'hora_fin'])
            ->orderBy('id')
            ->chunkById(200, function ($citas): void {
                foreach ($citas as $cita) {
                    if (empty($cita->hora_inicio) || empty($cita->hora_fin)) {
                        continue;
                    }

                    $inicio = Carbon::parse($cita->hora_inicio);
                    $fin = Carbon::parse($cita->hora_fin);
                    $duracion = max(5, $inicio->diffInMinutes($fin));

                    DB::table('citas')
                        ->where('id', $cita->id)
                        ->update(['duracion_minutos' => $duracion]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table): void {
            $table->dropColumn('duracion_minutos');
        });
    }
};