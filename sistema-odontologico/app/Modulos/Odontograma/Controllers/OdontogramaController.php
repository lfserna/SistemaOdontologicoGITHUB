<?php

namespace App\Modulos\Odontograma\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Diagnosticos\Models\DiagnosticoCatalogo;
use App\Modulos\Odontograma\Requests\StoreOdontogramaRegistroRequest;
use App\Modulos\Odontograma\Services\OdontogramaService;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OdontogramaController extends Controller
{
    public function __construct(private readonly OdontogramaService $odontogramaService)
    {
    }

    public function showConsulta(int $consultaId): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $consulta = $this->odontogramaService->cargarConsultaContexto($consultaId, $clienteId);
        $catalogos = $this->odontogramaService->catalogos($clienteId);
        $registros = $this->odontogramaService->registrosPaciente((int) $consulta->paciente_id, $clienteId);
        $diagnosticos = $this->odontogramaService->diagnosticosPaciente((int) $consulta->paciente_id, $clienteId);
        $detallesPlan = $this->odontogramaService->detallesPlanPaciente((int) $consulta->paciente_id, $clienteId);
        $procedimientos = $this->odontogramaService->procedimientosPaciente((int) $consulta->paciente_id, $clienteId);
        $planActivo = $this->odontogramaService->planActivoConsulta((int) $consulta->id, $clienteId);
        $usuarioActual = Auth::user();

        $canEditOdontograma = $usuarioActual instanceof Usuario && $usuarioActual->hasPermission('odontograma.editar');
        $canCreateDiagnostico = $usuarioActual instanceof Usuario && $usuarioActual->hasPermission('diagnosticos.crear');
        $canAddPlanDetalle = $usuarioActual instanceof Usuario && $usuarioActual->hasPermission('planes_tratamiento.detalle.agregar');
        $canCreateProcedimiento = $usuarioActual instanceof Usuario && $usuarioActual->hasPermission('procedimientos_realizados.crear');

        $catalogoDiagnosticos = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'codigo', 'nombre', 'descripcion']);

        $catalogoTratamientos = TratamientoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get([
                'id',
                'codigo',
                'nombre',
                'descripcion',
                'precio_base',
                'requiere_pieza_dental',
                'requiere_superficie_dental',
            ]);

        return view('odontograma.show', [
            'modo' => 'consulta',
            'consulta' => $consulta,
            'paciente' => $consulta->paciente,
            'historiaClinica' => $consulta->historiaClinica,
            'doctorActual' => $consulta->doctor,
            'canEdit' => $canEditOdontograma,
            'canCreateDiagnostico' => $canCreateDiagnostico,
            'canAddPlanDetalle' => $canAddPlanDetalle,
            'canCreateProcedimiento' => $canCreateProcedimiento,
            'planActivoConsulta' => $planActivo,
            'catalogoDiagnosticos' => $catalogoDiagnosticos,
            'catalogoTratamientos' => $catalogoTratamientos,
            'catalogoPiezas' => $catalogos['piezas'],
            'catalogoSuperficies' => $catalogos['superficies'],
            'catalogoEstados' => $catalogos['estados'],
            'registrosSerializados' => $this->odontogramaService->serializarRegistros($registros, $clienteId),
            'diagnosticosSerializados' => $this->odontogramaService->serializarDiagnosticos($diagnosticos),
            'detallesPlanSerializados' => $this->odontogramaService->serializarDetallesPlan($detallesPlan),
            'procedimientosSerializados' => $this->odontogramaService->serializarProcedimientos($procedimientos),
            'catalogoTratamientosSerializado' => $this->odontogramaService->serializarTratamientosCatalogo($catalogoTratamientos),
            'piezasPorVista' => $this->odontogramaService->construirPiezasParaVista($catalogos['piezas'], $consulta->paciente?->edad),
        ]);
    }

    public function showHistoria(int $pacienteId): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->odontogramaService->cargarPacienteContexto($pacienteId, $clienteId);
        $catalogos = $this->odontogramaService->catalogos($clienteId);
        $registros = $this->odontogramaService->registrosPaciente((int) $paciente->id, $clienteId);
        $diagnosticos = $this->odontogramaService->diagnosticosPaciente((int) $paciente->id, $clienteId);
        $detallesPlan = $this->odontogramaService->detallesPlanPaciente((int) $paciente->id, $clienteId);
        $procedimientos = $this->odontogramaService->procedimientosPaciente((int) $paciente->id, $clienteId);
        $consulta = $paciente->consultas->first();

        return view('odontograma.show', [
            'modo' => 'historia',
            'consulta' => null,
            'paciente' => $paciente,
            'historiaClinica' => $paciente->historiaClinica,
            'doctorActual' => $consulta?->doctor,
            'canEdit' => false,
            'canCreateDiagnostico' => false,
            'canAddPlanDetalle' => false,
            'canCreateProcedimiento' => false,
            'planActivoConsulta' => null,
            'catalogoDiagnosticos' => collect(),
            'catalogoTratamientos' => collect(),
            'catalogoPiezas' => $catalogos['piezas'],
            'catalogoSuperficies' => $catalogos['superficies'],
            'catalogoEstados' => $catalogos['estados'],
            'registrosSerializados' => $this->odontogramaService->serializarRegistros($registros, $clienteId),
            'diagnosticosSerializados' => $this->odontogramaService->serializarDiagnosticos($diagnosticos),
            'detallesPlanSerializados' => $this->odontogramaService->serializarDetallesPlan($detallesPlan),
            'procedimientosSerializados' => $this->odontogramaService->serializarProcedimientos($procedimientos),
            'catalogoTratamientosSerializado' => [],
            'piezasPorVista' => $this->odontogramaService->construirPiezasParaVista($catalogos['piezas'], $paciente->edad),
        ]);
    }

    public function store(StoreOdontogramaRegistroRequest $request, int $consultaId): JsonResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $consulta = $this->odontogramaService->cargarConsultaContexto($consultaId, $clienteId);
        $registrosGuardados = $this->odontogramaService->guardarRegistros($consulta, $request->validated());
        $registrosPaciente = $this->odontogramaService->registrosPaciente((int) $consulta->paciente_id, $clienteId);

        return response()->json([
            'message' => 'Odontograma actualizado correctamente.',
            'saved_records' => $this->odontogramaService->serializarRegistros($registrosGuardados, $clienteId),
            'all_records' => $this->odontogramaService->serializarRegistros($registrosPaciente, $clienteId),
        ]);
    }
}