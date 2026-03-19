<?php

namespace App\Modulos\Odontograma\Services;

use App\Modulos\Configuracion\Models\ClienteEstadoOdontograma;
use App\Modulos\Configuracion\Models\ClientePiezaDentalNomenclatura;
use App\Modulos\Configuracion\Models\ClienteSuperficieDental;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Diagnosticos\Models\Diagnostico;
use App\Modulos\HistoriasClinicas\Services\HistoriaClinicaService;
use App\Modulos\Odontograma\Models\EstadoOdontograma;
use App\Modulos\Odontograma\Models\OdontogramaRegistro;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Odontograma\Models\SuperficieDental;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Tratamientos\Models\PlanTratamiento;
use App\Modulos\Tratamientos\Models\PlanTratamientoDetalle;
use App\Modulos\Tratamientos\Models\ProcedimientoRealizado;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OdontogramaService
{
    /** @var array<int, array<string, mixed>> */
    private array $visualConfigCache = [];

    public function __construct(private readonly HistoriaClinicaService $historiaClinicaService)
    {
    }

    public function cargarConsultaContexto(int $consultaId, int $clienteId): Consulta
    {
        return Consulta::query()
            ->with([
                'paciente.historiaClinica',
                'paciente.sexo',
                'historiaClinica',
                'doctor.usuario',
                'especialidad',
                'sucursal',
                'cita.estado',
            ])
            ->where('cliente_id', $clienteId)
            ->findOrFail($consultaId);
    }

    public function cargarPacienteContexto(int $pacienteId, int $clienteId): Paciente
    {
        return $this->historiaClinicaService->cargarContextoPaciente($pacienteId, $clienteId);
    }

    public function catalogos(int $clienteId): array
    {
        $visualConfig = $this->obtenerConfigVisual($clienteId);

        $piezas = PiezaDental::query()->where('activo', 1)->get()->map(function (PiezaDental $pieza) use ($visualConfig) {
            $piezaVisual = $this->resolverVisualPieza($visualConfig, $pieza);
            $pieza->setAttribute('codigo_mostrado', $piezaVisual['codigo_mostrado']);
            $pieza->setAttribute('nombre_mostrado', $piezaVisual['nombre_mostrado']);

            return $pieza;
        });

        $superficies = SuperficieDental::query()->where('activo', 1)->orderBy('id')->get()->map(function (SuperficieDental $superficie) use ($visualConfig) {
            $superficieVisual = $visualConfig['superficies'][$superficie->id] ?? null;
            $superficie->setAttribute('codigo_mostrado', $superficieVisual['codigo_mostrado'] ?? $superficie->codigo);
            $superficie->setAttribute('nombre_mostrado', $superficieVisual['nombre_mostrado'] ?? $superficie->nombre);

            return $superficie;
        });

        $estados = EstadoOdontograma::query()->where('activo', 1)->orderBy('tipo')->orderBy('nombre')->get()->map(function (EstadoOdontograma $estado) use ($visualConfig) {
            $estadoVisual = $visualConfig['estados'][$estado->id] ?? null;
            $estado->setAttribute('nombre', $estadoVisual['nombre_mostrado'] ?? $estado->nombre);
            $estado->setAttribute('color_hex', $estadoVisual['color_hex'] ?? $estado->color_hex);
            $estado->setAttribute('simbolo', $estadoVisual['simbolo'] ?? $estado->simbolo);

            return $estado;
        });

        return [
            'piezas' => $piezas,
            'superficies' => $superficies,
            'estados' => $estados,
        ];
    }

    public function registrosPaciente(int $pacienteId, int $clienteId): Collection
    {
        return OdontogramaRegistro::query()
            ->with([
                'piezaDental',
                'superficieDental',
                'estadoOdontograma',
                'doctor.usuario',
                'consulta:id,fecha_consulta',
            ])
            ->where('cliente_id', $clienteId)
            ->where('paciente_id', $pacienteId)
            ->orderByDesc('fecha_registro')
            ->orderByDesc('id')
            ->get();
    }

    public function diagnosticosPaciente(int $pacienteId, int $clienteId): Collection
    {
        return Diagnostico::query()
            ->with([
                'diagnosticoCatalogo:id,codigo,nombre',
                'piezaDental:id,codigo,nombre',
                'consulta:id,fecha_consulta',
            ])
            ->where('cliente_id', $clienteId)
            ->where('paciente_id', $pacienteId)
            ->orderByDesc('id')
            ->get();
    }

    public function planActivoConsulta(int $consultaId, int $clienteId): ?PlanTratamiento
    {
        return PlanTratamiento::query()
            ->with('detalles:id,plan_tratamiento_id')
            ->where('cliente_id', $clienteId)
            ->where('consulta_id', $consultaId)
            ->whereIn('estado', ['borrador', 'propuesto', 'aprobado', 'en_proceso'])
            ->orderByDesc('id')
            ->first();
    }

    public function detallesPlanPaciente(int $pacienteId, int $clienteId): Collection
    {
        return PlanTratamientoDetalle::query()
            ->with([
                'plan:id,consulta_id,estado',
                'tratamientoCatalogo:id,codigo,nombre',
                'piezaDental:id,codigo,nombre',
                'superficieDental:id,codigo,nombre',
            ])
            ->whereHas('plan', function ($query) use ($pacienteId, $clienteId): void {
                $query->where('cliente_id', $clienteId)
                    ->where('paciente_id', $pacienteId);
            })
            ->orderByDesc('id')
            ->get();
    }

    public function procedimientosPaciente(int $pacienteId, int $clienteId): Collection
    {
        return ProcedimientoRealizado::query()
            ->with([
                'planDetalle:id,plan_tratamiento_id,superficie_dental_id',
                'planDetalle.superficieDental:id,codigo,nombre',
                'tratamientoCatalogo:id,codigo,nombre',
                'piezaDental:id,codigo,nombre',
                'consulta:id,fecha_consulta',
                'doctor.usuario:id,nombres,apellidos',
            ])
            ->where('cliente_id', $clienteId)
            ->where('paciente_id', $pacienteId)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();
    }

    public function guardarRegistros(Consulta $consulta, array $data): Collection
    {
        $selectionMode = (string) $data['selection_mode'];
        $superficies = $selectionMode === 'surfaces'
            ? collect((array) ($data['superficies'] ?? []))->filter()->map(fn ($id) => (int) $id)->unique()->values()->all()
            : [null];

        $fechaRegistro = Carbon::now();

        $guardados = DB::transaction(function () use ($consulta, $data, $superficies, $fechaRegistro) {
            $guardados = collect();

            foreach ($superficies as $superficieId) {
                $queryDuplicado = OdontogramaRegistro::query()
                    ->where('consulta_id', $consulta->id)
                    ->where('pieza_dental_id', (int) $data['pieza_dental_id'])
                    ->where('estado_odontograma_id', (int) $data['estado_odontograma_id'])
                    ->where('tipo_registro', (string) $data['tipo_registro'])
                    ->where('activo', 1)
                    ->where('doctor_id', (int) $consulta->doctor_id)
                    ->whereBetween('created_at', [$fechaRegistro->copy()->subSeconds(10), $fechaRegistro->copy()->addSecond()]);

                if ($superficieId === null) {
                    $queryDuplicado->whereNull('superficie_dental_id');
                } else {
                    $queryDuplicado->where('superficie_dental_id', $superficieId);
                }

                $descripcion = trim((string) ($data['descripcion'] ?? ''));
                if ($descripcion === '') {
                    $queryDuplicado->where(function ($q) {
                        $q->whereNull('descripcion')->orWhere('descripcion', '');
                    });
                } else {
                    $queryDuplicado->where('descripcion', $descripcion);
                }

                $duplicado = $queryDuplicado->first();
                if ($duplicado) {
                    $guardados->push($duplicado);
                    continue;
                }

                $guardados->push(OdontogramaRegistro::query()->create([
                    'cliente_id' => (int) $consulta->cliente_id,
                    'paciente_id' => (int) $consulta->paciente_id,
                    'consulta_id' => (int) $consulta->id,
                    'pieza_dental_id' => (int) $data['pieza_dental_id'],
                    'superficie_dental_id' => $superficieId,
                    'estado_odontograma_id' => (int) $data['estado_odontograma_id'],
                    'tipo_registro' => (string) $data['tipo_registro'],
                    'descripcion' => $descripcion !== '' ? $descripcion : null,
                    'fecha_registro' => $fechaRegistro,
                    'doctor_id' => (int) $consulta->doctor_id,
                    'activo' => true,
                ]));
            }

            return $guardados;
        });

        return (new EloquentCollection($guardados->all()))->load([
            'piezaDental',
            'superficieDental',
            'estadoOdontograma',
            'doctor.usuario',
            'consulta:id,fecha_consulta',
        ]);
    }

    public function construirPiezasParaVista(Collection $piezas, ?int $edad): array
    {
        $grupos = [
            'permanente' => [
                'superior' => ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'],
                'inferior' => ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'],
            ],
            'temporal' => [
                'superior' => ['55','54','53','52','51','61','62','63','64','65'],
                'inferior' => ['85','84','83','82','81','71','72','73','74','75'],
            ],
        ];

        $porCodigo = $piezas->keyBy('codigo');
        $mostrarTemporal = $edad !== null ? $edad <= 12 : true;

        return [
            'permanente_superior' => collect($grupos['permanente']['superior'])->map(fn ($codigo) => $porCodigo->get($codigo))->filter()->values(),
            'permanente_inferior' => collect($grupos['permanente']['inferior'])->map(fn ($codigo) => $porCodigo->get($codigo))->filter()->values(),
            'temporal_superior' => $mostrarTemporal ? collect($grupos['temporal']['superior'])->map(fn ($codigo) => $porCodigo->get($codigo))->filter()->values() : collect(),
            'temporal_inferior' => $mostrarTemporal ? collect($grupos['temporal']['inferior'])->map(fn ($codigo) => $porCodigo->get($codigo))->filter()->values() : collect(),
            'mostrar_temporal' => $mostrarTemporal,
        ];
    }

    public function serializarRegistros(Collection $registros, int $clienteId): array
    {
        $visualConfig = $this->obtenerConfigVisual($clienteId);

        return $registros->map(function (OdontogramaRegistro $registro) use ($visualConfig) {
            $piezaVisual = $registro->piezaDental
                ? $this->resolverVisualPieza($visualConfig, $registro->piezaDental)
                : [
                    'codigo_mostrado' => $registro->piezaDental?->codigo,
                    'nombre_mostrado' => $registro->piezaDental?->nombre,
                ];
            $superficieVisual = $registro->superficie_dental_id !== null
                ? ($visualConfig['superficies'][(int) $registro->superficie_dental_id] ?? null)
                : null;
            $estadoVisual = $visualConfig['estados'][(int) $registro->estado_odontograma_id] ?? null;

            return [
                'id' => (int) $registro->id,
                'paciente_id' => (int) $registro->paciente_id,
                'consulta_id' => (int) $registro->consulta_id,
                'pieza_dental_id' => (int) $registro->pieza_dental_id,
                'pieza_codigo' => $piezaVisual['codigo_mostrado'] ?? $registro->piezaDental?->codigo,
                'pieza_nombre' => $piezaVisual['nombre_mostrado'] ?? $registro->piezaDental?->nombre,
                'superficie_dental_id' => $registro->superficie_dental_id !== null ? (int) $registro->superficie_dental_id : null,
                'superficie_codigo' => $registro->superficieDental?->codigo,
                'superficie_codigo_mostrado' => $superficieVisual['codigo_mostrado'] ?? $registro->superficieDental?->codigo,
                'superficie_nombre' => $superficieVisual['nombre_mostrado'] ?? $registro->superficieDental?->nombre,
                'estado_odontograma_id' => (int) $registro->estado_odontograma_id,
                'estado_codigo' => $registro->estadoOdontograma?->codigo,
                'estado_nombre' => $estadoVisual['nombre_mostrado'] ?? $registro->estadoOdontograma?->nombre,
                'estado_color' => $estadoVisual['color_hex'] ?? $registro->estadoOdontograma?->color_hex ?? '#64748b',
                'estado_simbolo' => $estadoVisual['simbolo'] ?? $registro->estadoOdontograma?->simbolo,
                'tipo_registro' => $registro->tipo_registro,
                'descripcion' => $registro->descripcion,
                'fecha_registro' => optional($registro->fecha_registro)->format('Y-m-d H:i:s'),
                'fecha_registro_humano' => optional($registro->fecha_registro)->format('d/m/Y H:i'),
                'doctor_nombre' => $registro->doctor?->nombre_mostrar,
                'consulta_fecha' => optional($registro->consulta?->fecha_consulta)->format('d/m/Y H:i'),
                'activo' => (bool) $registro->activo,
            ];
        })->values()->all();
    }

    public function serializarDiagnosticos(Collection $diagnosticos): array
    {
        return $diagnosticos->map(function (Diagnostico $diagnostico) {
            return [
                'id' => (int) $diagnostico->id,
                'consulta_id' => (int) $diagnostico->consulta_id,
                'pieza_dental_id' => $diagnostico->pieza_dental_id !== null ? (int) $diagnostico->pieza_dental_id : null,
                'pieza_codigo' => $diagnostico->piezaDental?->codigo,
                'pieza_nombre' => $diagnostico->piezaDental?->nombre,
                'catalogo_codigo' => $diagnostico->diagnosticoCatalogo?->codigo,
                'catalogo_nombre' => $diagnostico->diagnosticoCatalogo?->nombre,
                'descripcion' => $diagnostico->descripcion,
                'tipo' => $diagnostico->tipo,
                'observaciones' => $diagnostico->observaciones,
                'consulta_fecha' => optional($diagnostico->consulta?->fecha_consulta)->format('d/m/Y H:i'),
                'created_at_humano' => optional($diagnostico->created_at)->format('d/m/Y H:i'),
            ];
        })->values()->all();
    }

    public function serializarDetallesPlan(Collection $detalles): array
    {
        return $detalles->map(function (PlanTratamientoDetalle $detalle) {
            return [
                'id' => (int) $detalle->id,
                'plan_id' => (int) $detalle->plan_tratamiento_id,
                'consulta_id' => (int) ($detalle->plan?->consulta_id ?? 0),
                'plan_estado' => (string) ($detalle->plan?->estado ?? ''),
                'tratamiento_catalogo_id' => $detalle->tratamiento_catalogo_id !== null ? (int) $detalle->tratamiento_catalogo_id : null,
                'tratamiento_codigo' => $detalle->tratamientoCatalogo?->codigo,
                'tratamiento_nombre' => $detalle->tratamientoCatalogo?->nombre,
                'pieza_dental_id' => $detalle->pieza_dental_id !== null ? (int) $detalle->pieza_dental_id : null,
                'pieza_codigo' => $detalle->piezaDental?->codigo,
                'pieza_nombre' => $detalle->piezaDental?->nombre,
                'superficie_dental_id' => $detalle->superficie_dental_id !== null ? (int) $detalle->superficie_dental_id : null,
                'superficie_codigo' => $detalle->superficieDental?->codigo,
                'superficie_nombre' => $detalle->superficieDental?->nombre,
                'descripcion' => $detalle->descripcion_personalizada,
                'cantidad' => (float) $detalle->cantidad,
                'precio_unitario' => (float) $detalle->precio_unitario,
                'subtotal' => (float) $detalle->subtotal,
                'estado' => $detalle->estado,
                'prioridad' => $detalle->prioridad,
                'observaciones' => $detalle->observaciones,
                'created_at_humano' => optional($detalle->created_at)->format('d/m/Y H:i'),
            ];
        })->values()->all();
    }

    public function serializarProcedimientos(Collection $procedimientos): array
    {
        return $procedimientos->map(function (ProcedimientoRealizado $procedimiento) {
            return [
                'id' => (int) $procedimiento->id,
                'consulta_id' => (int) $procedimiento->consulta_id,
                'plan_tratamiento_detalle_id' => $procedimiento->plan_tratamiento_detalle_id !== null ? (int) $procedimiento->plan_tratamiento_detalle_id : null,
                'tratamiento_catalogo_id' => $procedimiento->tratamiento_catalogo_id !== null ? (int) $procedimiento->tratamiento_catalogo_id : null,
                'tratamiento_codigo' => $procedimiento->tratamientoCatalogo?->codigo,
                'tratamiento_nombre' => $procedimiento->tratamientoCatalogo?->nombre,
                'pieza_dental_id' => $procedimiento->pieza_dental_id !== null ? (int) $procedimiento->pieza_dental_id : null,
                'pieza_codigo' => $procedimiento->piezaDental?->codigo,
                'pieza_nombre' => $procedimiento->piezaDental?->nombre,
                'superficie_dental_id' => $procedimiento->planDetalle?->superficie_dental_id !== null ? (int) $procedimiento->planDetalle?->superficie_dental_id : null,
                'superficie_codigo' => $procedimiento->planDetalle?->superficieDental?->codigo,
                'superficie_nombre' => $procedimiento->planDetalle?->superficieDental?->nombre,
                'doctor_nombre' => $procedimiento->doctor?->nombre_mostrar,
                'fecha' => optional($procedimiento->fecha)->format('Y-m-d'),
                'fecha_humano' => optional($procedimiento->fecha)->format('d/m/Y'),
                'descripcion' => $procedimiento->descripcion_procedimiento,
                'precio_aplicado' => (float) $procedimiento->precio_aplicado,
                'cantidad' => (float) $procedimiento->cantidad,
                'observaciones' => $procedimiento->observaciones,
                'consulta_fecha' => optional($procedimiento->consulta?->fecha_consulta)->format('d/m/Y H:i'),
                'created_at_humano' => optional($procedimiento->created_at)->format('d/m/Y H:i'),
            ];
        })->values()->all();
    }

    public function serializarTratamientosCatalogo(Collection $catalogo): array
    {
        return $catalogo->map(function (TratamientoCatalogo $item) {
            return [
                'id' => (int) $item->id,
                'codigo' => $item->codigo,
                'nombre' => $item->nombre,
                'descripcion' => $item->descripcion,
                'precio_base' => (float) $item->precio_base,
                'requiere_pieza_dental' => (bool) $item->requiere_pieza_dental,
                'requiere_superficie_dental' => (bool) $item->requiere_superficie_dental,
            ];
        })->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function obtenerConfigVisual(int $clienteId): array
    {
        if (isset($this->visualConfigCache[$clienteId])) {
            return $this->visualConfigCache[$clienteId];
        }

        $hasClientePiezasNomenclaturaTable = Schema::hasTable('cliente_pieza_dental_nomenclaturas');
        $hasClienteSuperficiesTable = Schema::hasTable('cliente_superficies_dentales');
        $hasClienteEstadosTable = Schema::hasTable('cliente_estados_odontograma');

        $piezasVisual = [];
        if ($hasClientePiezasNomenclaturaTable) {
            $piezasVisual = ClientePiezaDentalNomenclatura::query()
                ->select('cliente_pieza_dental_nomenclaturas.*')
                ->join('piezas_dentales', 'piezas_dentales.id', '=', 'cliente_pieza_dental_nomenclaturas.pieza_dental_id')
                ->where('cliente_pieza_dental_nomenclaturas.cliente_id', $clienteId)
                ->where('piezas_dentales.activo', 1)
                ->get(['pieza_dental_id', 'codigo_mostrado', 'nombre_mostrado'])
                ->keyBy('pieza_dental_id')
                ->map(fn (ClientePiezaDentalNomenclatura $row) => [
                    'codigo_mostrado' => trim((string) ($row->codigo_mostrado ?? '')),
                    'nombre_mostrado' => trim((string) ($row->nombre_mostrado ?? '')),
                ])
                ->all();
        }

        $superficiesVisual = $hasClienteSuperficiesTable
            ? ClienteSuperficieDental::query()
                ->where('cliente_id', $clienteId)
                ->get(['superficie_dental_id', 'codigo_personalizado', 'nombre_personalizado'])
                ->keyBy('superficie_dental_id')
                ->map(fn (ClienteSuperficieDental $row) => [
                    'codigo_mostrado' => $row->codigo_personalizado,
                    'nombre_mostrado' => $row->nombre_personalizado,
                ])
                ->all()
            : [];

        $estadosVisual = $hasClienteEstadosTable
            ? ClienteEstadoOdontograma::query()
                ->where('cliente_id', $clienteId)
                ->get(['estado_odontograma_id', 'color_hex', 'simbolo', 'nombre_personalizado'])
                ->keyBy('estado_odontograma_id')
                ->map(fn (ClienteEstadoOdontograma $row) => [
                    'color_hex' => $row->color_hex,
                    'simbolo' => $row->simbolo,
                    'nombre_mostrado' => $row->nombre_personalizado,
                ])
                ->all()
            : [];

        $this->visualConfigCache[$clienteId] = [
            'piezas' => $piezasVisual,
            'superficies' => $superficiesVisual,
            'estados' => $estadosVisual,
        ];

        return $this->visualConfigCache[$clienteId];
    }

    /**
     * @param  array<string, mixed>  $visualConfig
     * @return array{codigo_mostrado: string, nombre_mostrado: string}
     */
    private function resolverVisualPieza(array $visualConfig, PiezaDental $pieza): array
    {
        $piezaVisual = $visualConfig['piezas'][(int) $pieza->id] ?? [];

        $codigoMostrado = trim((string) ($piezaVisual['codigo_mostrado'] ?? ''));
        $nombreMostrado = trim((string) ($piezaVisual['nombre_mostrado'] ?? ''));

        return [
            'codigo_mostrado' => $codigoMostrado !== '' ? $codigoMostrado : (string) $pieza->codigo,
            'nombre_mostrado' => $nombreMostrado !== '' ? $nombreMostrado : (string) $pieza->nombre,
        ];
    }
}