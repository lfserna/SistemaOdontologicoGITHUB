<?php

namespace App\Modulos\Citas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Cita;
use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Citas\Models\EstadoCita;
use App\Modulos\Citas\Requests\ChangeEstadoCitaRequest;
use App\Modulos\Citas\Requests\StoreCitaRequest;
use App\Modulos\Citas\Requests\UpdateCitaRequest;
use App\Modulos\Citas\Services\CitaService;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function __construct(private readonly CitaService $citaService)
    {
    }

    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $filtros = [
            'fecha' => $request->input('fecha', now()->toDateString()),
            'doctor_id' => $request->input('doctor_id'),
            'estado_cita_id' => $request->input('estado_cita_id'),
        ];

        return view('citas.agenda', [
            'citas' => $this->citaService->agendaDelDia($clienteId, $filtros),
            'filtros' => $filtros,
            'doctores' => Doctor::query()->with('usuario:id,nombres,apellidos')->where('cliente_id', $clienteId)->where('activo', 1)->get(),
            'estados' => EstadoCita::query()->orderBy('id')->get(),
        ]);
    }

    public function agenda(Request $request): RedirectResponse
    {
        return redirect()->route('citas.index', $request->query());
    }

    public function listado(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $filtros = [
            'fecha' => $request->input('fecha'),
            'desde' => $request->input('desde'),
            'hasta' => $request->input('hasta'),
            'doctor_id' => $request->input('doctor_id'),
            'especialidad_id' => $request->input('especialidad_id'),
            'estado_cita_id' => $request->input('estado_cita_id'),
            'sucursal_id' => $request->input('sucursal_id'),
            'paciente_q' => trim((string) $request->input('paciente_q', '')),
        ];

        return view('citas.index', [
            'citas' => $this->citaService->listar($clienteId, $filtros),
            'filtros' => $filtros,
            'doctores' => Doctor::query()->with('usuario:id,nombres,apellidos')->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
            'estados' => EstadoCita::query()->orderBy('id')->get(),
            'sucursales' => Sucursal::query()->where('cliente_id', $clienteId)->where('estado', 'activa')->orderBy('nombre')->get(),
        ]);
    }

    public function calendario(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $estadoConfirmadaId = (int) (EstadoCita::query()->where('codigo', 'confirmada')->value('id') ?? 0);

        $filtros = [
            'fecha' => $request->input('fecha'),
            'doctor_id' => $request->input('doctor_id'),
            'estado_cita_id' => $request->input('estado_cita_id', $estadoConfirmadaId > 0 ? (string) $estadoConfirmadaId : null),
        ];

        $citas = $this->citaService->listarParaCalendario($clienteId, $filtros);

        $fechaBase = $filtros['fecha'] ?: now()->toDateString();
        $fechaCalendario = Carbon::parse((string) $fechaBase);
        $inicio = $fechaCalendario->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $fin = $fechaCalendario->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        $periodo = CarbonPeriod::create($inicio, '1 day', $fin);

        return view('citas.calendario', [
            'citas' => $citas,
            'filtros' => $filtros,
            'fechaCalendario' => $fechaCalendario,
            'periodo' => $periodo,
            'doctores' => Doctor::query()->with('usuario:id,nombres,apellidos')->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'estados' => EstadoCita::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $sucursalId = (int) session('tenant.sucursal_id');

        return view('citas.create', [
            'pacientes' => Paciente::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('primer_apellido')->orderBy('nombres')->get(),
            'doctores' => Doctor::query()->with(['usuario:id,nombres,apellidos', 'especialidades:id'])->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
            'estados' => EstadoCita::query()->orderBy('id')->get(),
            'sucursales' => Sucursal::query()->where('cliente_id', $clienteId)->where('estado', 'activa')->orderBy('nombre')->get(),
            'sucursalIdDefault' => $sucursalId,
        ]);
    }

    public function store(StoreCitaRequest $request): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $sucursalId = (int) session('tenant.sucursal_id');

        $data = $request->validated();
        if (! isset($data['estado_cita_id'])) {
            $estadoConfirmadaId = (int) (EstadoCita::query()->where('codigo', 'confirmada')->value('id') ?? 0);
            abort_if($estadoConfirmadaId <= 0, 422, 'No existe el estado de cita confirmada.');
            $data['estado_cita_id'] = $estadoConfirmadaId;
        }

        $this->citaService->validarPacienteCliente((int) $data['paciente_id'], $clienteId);

        $cita = $this->citaService->crear($data, $clienteId, $sucursalId, (int) $actor->id);

        return redirect()->route('citas.show', $cita->id)
            ->with('success', 'Cita registrada correctamente.');
    }

    public function show(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $cita = Cita::query()
            ->with(['paciente', 'doctor.usuario', 'especialidad', 'estado', 'sucursal', 'consulta'])
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        return view('citas.show', compact('cita'));
    }

    public function edit(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $cita = Cita::query()->where('cliente_id', $clienteId)->findOrFail($id);

        return view('citas.edit', [
            'cita' => $cita,
            'pacientes' => Paciente::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('primer_apellido')->orderBy('nombres')->get(),
            'doctores' => Doctor::query()->with(['usuario:id,nombres,apellidos', 'especialidades:id'])->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
            'estados' => EstadoCita::query()->orderBy('id')->get(),
            'sucursales' => Sucursal::query()->where('cliente_id', $clienteId)->where('estado', 'activa')->orderBy('nombre')->get(),
        ]);
    }

    public function update(UpdateCitaRequest $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $defaultSucursalId = (int) session('tenant.sucursal_id');

        $cita = Cita::query()->where('cliente_id', $clienteId)->findOrFail($id);
        $data = $request->validated();
        $this->citaService->validarPacienteCliente((int) $data['paciente_id'], $clienteId);

        $this->citaService->actualizar($cita, $data, $defaultSucursalId, (int) $actor->id);

        return redirect()->route('citas.show', $cita->id)
            ->with('success', 'Cita actualizada correctamente.');
    }

    public function cambiarEstado(ChangeEstadoCitaRequest $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $cita = Cita::query()->where('cliente_id', $clienteId)->findOrFail($id);

        $this->citaService->cambiarEstado($cita, (int) $request->validated('estado_cita_id'), (int) $actor->id);

        return redirect()->route('citas.show', $cita->id)
            ->with('success', 'Estado de la cita actualizado.');
    }

    public function disponibilidad(Request $request): JsonResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $fecha = (string) $request->input('fecha', '');
        $horaInicio = (string) $request->input('hora_inicio', '');
        $duracion = (int) $request->input('duracion_minutos', 30);
        $doctorId = (int) $request->input('doctor_id', 0);
        $especialidadId = (int) $request->input('especialidad_id', 0);
        $sucursalId = (int) $request->input('sucursal_id', 0);
        $citaId = $request->filled('cita_id') ? (int) $request->input('cita_id') : null;
        $modo = $this->citaService->obtenerModoDisponibilidadCitas($clienteId);

        if (! $fecha || ! $horaInicio) {
            return response()->json(['disponible' => true, 'mensaje' => '']);
        }

        if (($modo === 'POR_DOCTOR' || $modo === 'POR_DOCTOR_Y_ESPECIALIDAD') && $doctorId <= 0) {
            return response()->json(['disponible' => true, 'mensaje' => 'Selecciona un doctor para validar disponibilidad.']);
        }

        if (($modo === 'POR_ESPECIALIDAD' || $modo === 'POR_DOCTOR_Y_ESPECIALIDAD') && $especialidadId <= 0) {
            return response()->json(['disponible' => true, 'mensaje' => 'Selecciona una especialidad para validar disponibilidad.']);
        }

        try {
            $horaFin = $this->citaService->calcularHoraFin($horaInicio, $duracion);
        } catch (\Exception) {
            return response()->json(['disponible' => true, 'mensaje' => '']);
        }

        $conflicto = $this->citaService->consultarConflicto(
            $clienteId,
            $fecha,
            $horaInicio,
            $horaFin,
            $doctorId,
            $especialidadId,
            $sucursalId,
            $citaId
        );

        if ($conflicto) {
            $hI = optional($conflicto->hora_inicio)->format('H:i') ?? '--:--';
            $hF = optional($conflicto->hora_fin)->format('H:i') ?? '--:--';
            $paciente = $conflicto->paciente?->nombre_completo ?? 'otro paciente';

            return response()->json([
                'disponible' => false,
                'mensaje' => "Horario no disponible ({$modo}): existe una cita de {$hI} a {$hF} con {$paciente}.",
            ]);
        }

        return response()->json(['disponible' => true, 'mensaje' => "Horario disponible ({$modo})."]);
    }

    public function cancelar(int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $cita = Cita::query()->where('cliente_id', $clienteId)->findOrFail($id);

        $this->citaService->cancelar($cita, (int) $actor->id);

        return redirect()->route('citas.show', $cita->id)
            ->with('success', 'Cita cancelada correctamente.');
    }

    public function abrirConsulta(int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $cita = Cita::query()->where('cliente_id', $clienteId)->findOrFail($id);

        if ($cita->consulta) {
            return redirect()->route('consultas.show', $cita->consulta->id)
                ->with('success', 'La cita ya tiene una consulta asociada.');
        }

        return redirect()->route('consultas.create', ['cita_id' => $cita->id]);
    }
}
