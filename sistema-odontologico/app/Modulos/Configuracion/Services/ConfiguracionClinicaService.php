<?php

namespace App\Modulos\Configuracion\Services;

use App\Modulos\Configuracion\Models\ClienteEstadoOdontograma;
use App\Modulos\Configuracion\Models\ClientePiezaDentalNomenclatura;
use App\Modulos\Configuracion\Models\ClienteSuperficieDental;
use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Configuracion\Models\NomenclaturaDental;
use App\Modulos\Odontograma\Models\EstadoOdontograma;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Odontograma\Models\SuperficieDental;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConfiguracionClinicaService
{
    /** @var string[] */
    private const MODOS_DISPONIBILIDAD_CITAS = [
        'GLOBAL',
        'POR_DOCTOR',
        'POR_ESPECIALIDAD',
        'POR_DOCTOR_Y_ESPECIALIDAD',
    ];

    public function dataIndex(int $clienteId): array
    {
        $configuracion = ConfiguracionCliente::query()->where('cliente_id', $clienteId)->first();
        $nomenclaturaActual = strtoupper((string) ($configuracion?->nomenclatura_dental ?: 'PERSONALIZADO'));
        $modoDisponibilidadCitas = strtoupper((string) ($configuracion?->modo_disponibilidad_citas ?: 'POR_DOCTOR'));
        if (! in_array($modoDisponibilidadCitas, self::MODOS_DISPONIBILIDAD_CITAS, true)) {
            $modoDisponibilidadCitas = 'POR_DOCTOR';
        }

        $hasNomenclaturasTable = Schema::hasTable('nomenclaturas_dentales');
        $hasClientePiezasNomenclaturaTable = Schema::hasTable('cliente_pieza_dental_nomenclaturas');
        $hasClienteEstadosTable = Schema::hasTable('cliente_estados_odontograma');
        $hasClienteSuperficiesTable = Schema::hasTable('cliente_superficies_dentales');

        $nomenclaturas = $hasNomenclaturasTable
            ? NomenclaturaDental::query()->where('activo', 1)->orderBy('nombre')->get()
            : collect([
                (object) ['codigo' => 'FDI', 'nombre' => 'Federacion Dental Internacional'],
                (object) ['codigo' => 'UNIVERSAL', 'nombre' => 'Universal'],
                (object) ['codigo' => 'PALMER', 'nombre' => 'Palmer'],
                (object) ['codigo' => 'PERSONALIZADO', 'nombre' => 'Personalizado'],
            ]);

        if (! $nomenclaturas->pluck('codigo')->contains($nomenclaturaActual)) {
            $nomenclaturaActual = 'PERSONALIZADO';
        }

        $estadosBase = EstadoOdontograma::query()
            ->where('activo', 1)
            ->orderBy('tipo')
            ->orderBy('nombre')
            ->get();

        $estadosCliente = $hasClienteEstadosTable
            ? ClienteEstadoOdontograma::query()->where('cliente_id', $clienteId)->get()->keyBy('estado_odontograma_id')
            : collect();

        $estados = $estadosBase->map(function (EstadoOdontograma $estado) use ($estadosCliente) {
            $custom = $estadosCliente->get((int) $estado->id);

            return [
                'id' => (int) $estado->id,
                'codigo' => (string) $estado->codigo,
                'nombre' => (string) $estado->nombre,
                'tipo' => (string) $estado->tipo,
                'color_base' => (string) ($estado->color_hex ?: '#64748b'),
                'simbolo_base' => (string) ($estado->simbolo ?: ''),
                'color_hex' => (string) ($custom?->color_hex ?: $estado->color_hex ?: '#64748b'),
                'simbolo' => (string) ($custom?->simbolo ?: $estado->simbolo ?: ''),
                'nombre_personalizado' => (string) ($custom?->nombre_personalizado ?: ''),
                'activo' => (bool) ($custom?->activo ?? true),
            ];
        })->values();

        $superficiesBase = SuperficieDental::query()->where('activo', 1)->orderBy('id')->get();

        $superficiesCliente = $hasClienteSuperficiesTable
            ? ClienteSuperficieDental::query()->where('cliente_id', $clienteId)->get()->keyBy('superficie_dental_id')
            : collect();

        $superficies = $superficiesBase->map(function (SuperficieDental $superficie) use ($superficiesCliente) {
            $custom = $superficiesCliente->get((int) $superficie->id);

            return [
                'id' => (int) $superficie->id,
                'codigo_base' => (string) $superficie->codigo,
                'nombre_base' => (string) $superficie->nombre,
                'codigo_personalizado' => (string) ($custom?->codigo_personalizado ?: ''),
                'nombre_personalizado' => (string) ($custom?->nombre_personalizado ?: ''),
                'activo' => (bool) ($custom?->activo ?? true),
            ];
        })->values();

        $piezasBase = $this->queryPiezasConfigurables()->orderBy('codigo')->get();

        $piezasCliente = $hasClientePiezasNomenclaturaTable
            ? ClientePiezaDentalNomenclatura::query()
                ->select('cliente_pieza_dental_nomenclaturas.*')
                ->join('piezas_dentales', 'piezas_dentales.id', '=', 'cliente_pieza_dental_nomenclaturas.pieza_dental_id')
                ->where('cliente_pieza_dental_nomenclaturas.cliente_id', $clienteId)
                ->where('piezas_dentales.activo', 1)
                ->get()
                ->keyBy('pieza_dental_id')
            : collect();

        $piezasNomenclatura = $piezasBase->map(function (PiezaDental $pieza) use ($piezasCliente) {
            $custom = $piezasCliente->get((int) $pieza->id);

            return [
                'id' => (int) $pieza->id,
                'codigo_base' => (string) $pieza->codigo,
                'nombre_base' => (string) $pieza->nombre,
                'codigo_mostrado' => (string) ($custom?->codigo_mostrado ?: ''),
                'nombre_mostrado' => (string) ($custom?->nombre_mostrado ?: ''),
            ];
        })->values();

        return [
            'nomenclaturas' => $nomenclaturas,
            'nomenclaturaActual' => $nomenclaturaActual,
            'modoDisponibilidadCitas' => $modoDisponibilidadCitas,
            'piezasNomenclatura' => $piezasNomenclatura,
            'estados' => $estados,
            'superficies' => $superficies,
        ];
    }

    public function guardarModoDisponibilidadCitas(int $clienteId, string $modo): void
    {
        $modo = strtoupper(trim($modo));
        if (! in_array($modo, self::MODOS_DISPONIBILIDAD_CITAS, true)) {
            $modo = 'POR_DOCTOR';
        }

        ConfiguracionCliente::query()->updateOrCreate(
            ['cliente_id' => $clienteId],
            ['modo_disponibilidad_citas' => $modo]
        );
    }

    public function obtenerModoDisponibilidadCitas(int $clienteId): string
    {
        $modo = strtoupper((string) (ConfiguracionCliente::query()
            ->where('cliente_id', $clienteId)
            ->value('modo_disponibilidad_citas') ?: 'POR_DOCTOR'));

        if (! in_array($modo, self::MODOS_DISPONIBILIDAD_CITAS, true)) {
            return 'POR_DOCTOR';
        }

        return $modo;
    }

    public function guardarNomenclatura(int $clienteId, string $codigo): void
    {
        $codigo = strtoupper(trim($codigo));

        ConfiguracionCliente::query()->updateOrCreate(
            ['cliente_id' => $clienteId],
            ['nomenclatura_dental' => $codigo]
        );
    }

    public function guardarPiezasNomenclaturaPersonalizada(int $clienteId, array $piezas): void
    {
        if (! Schema::hasTable('cliente_pieza_dental_nomenclaturas')) {
            return;
        }

        $piezaIdsPermitidos = $this->queryPiezasConfigurables()->pluck('id')->map(fn ($id) => (int) $id)->all();
        $piezaIdsPermitidosLookup = array_fill_keys($piezaIdsPermitidos, true);

        DB::transaction(function () use ($clienteId, $piezas, $piezaIdsPermitidos, $piezaIdsPermitidosLookup): void {
            ClientePiezaDentalNomenclatura::query()
                ->where('cliente_id', $clienteId)
                ->whereNotIn('pieza_dental_id', $piezaIdsPermitidos)
                ->delete();

            foreach ($piezas as $fila) {
                $piezaId = (int) ($fila['id'] ?? 0);
                if ($piezaId <= 0 || ! isset($piezaIdsPermitidosLookup[$piezaId])) {
                    continue;
                }

                $codigoMostrado = trim((string) ($fila['codigo_mostrado'] ?? ''));
                $nombreMostrado = trim((string) ($fila['nombre_mostrado'] ?? ''));

                if ($codigoMostrado === '' && $nombreMostrado === '') {
                    ClientePiezaDentalNomenclatura::query()
                        ->where('cliente_id', $clienteId)
                        ->where('pieza_dental_id', $piezaId)
                        ->delete();

                    continue;
                }

                ClientePiezaDentalNomenclatura::query()->updateOrCreate(
                    [
                        'cliente_id' => $clienteId,
                        'pieza_dental_id' => $piezaId,
                    ],
                    [
                        'codigo_mostrado' => $codigoMostrado !== '' ? $codigoMostrado : null,
                        'nombre_mostrado' => $nombreMostrado !== '' ? $nombreMostrado : null,
                    ]
                );
            }
        });
    }

    private function queryPiezasConfigurables()
    {
        return PiezaDental::query()
            ->where('activo', 1);
    }

    public function guardarEstados(int $clienteId, array $estados): void
    {
        DB::transaction(function () use ($clienteId, $estados): void {
            foreach ($estados as $fila) {
                $estadoId = (int) ($fila['id'] ?? 0);
                if ($estadoId <= 0) {
                    continue;
                }

                ClienteEstadoOdontograma::query()->updateOrCreate(
                    [
                        'cliente_id' => $clienteId,
                        'estado_odontograma_id' => $estadoId,
                    ],
                    [
                        'color_hex' => isset($fila['color_hex']) ? strtoupper(trim((string) $fila['color_hex'])) : null,
                        'simbolo' => trim((string) ($fila['simbolo'] ?? '')) ?: null,
                        'nombre_personalizado' => trim((string) ($fila['nombre_personalizado'] ?? '')) ?: null,
                        'activo' => array_key_exists('activo', $fila) ? (bool) $fila['activo'] : true,
                    ]
                );
            }
        });
    }

    public function guardarSuperficies(int $clienteId, array $superficies): void
    {
        DB::transaction(function () use ($clienteId, $superficies): void {
            foreach ($superficies as $fila) {
                $superficieId = (int) ($fila['id'] ?? 0);
                if ($superficieId <= 0) {
                    continue;
                }

                ClienteSuperficieDental::query()->updateOrCreate(
                    [
                        'cliente_id' => $clienteId,
                        'superficie_dental_id' => $superficieId,
                    ],
                    [
                        'codigo_personalizado' => trim((string) ($fila['codigo_personalizado'] ?? '')) ?: null,
                        'nombre_personalizado' => trim((string) ($fila['nombre_personalizado'] ?? '')) ?: null,
                        'activo' => array_key_exists('activo', $fila) ? (bool) $fila['activo'] : true,
                    ]
                );
            }
        });
    }
}
