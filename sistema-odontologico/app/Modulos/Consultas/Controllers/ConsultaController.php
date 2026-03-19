<?php

namespace App\Modulos\Consultas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Consultas\Requests\StoreConsultaRequest;
use App\Modulos\Consultas\Requests\StoreEvolucionClinicaRequest;
use App\Modulos\Consultas\Requests\UpdateConsultaRequest;
use App\Modulos\Consultas\Services\ConsultaService;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConsultaController extends Controller
{
    public function __construct(private readonly ConsultaService $consultaService)
    {
    }

    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $filtros = [
            'fecha' => $request->input('fecha'),
            'doctor_id' => $request->input('doctor_id'),
            'especialidad_id' => $request->input('especialidad_id'),
            'paciente_q' => trim((string) $request->input('paciente_q', '')),
        ];

        return view('consultas.index', [
            'consultas' => $this->consultaService->listar($clienteId, $filtros),
            'filtros' => $filtros,
            'doctores' => Doctor::query()->with('usuario:id,nombres,apellidos')->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $actor = Auth::user();

        $prefill = null;
        if ($request->filled('cita_id')) {
            $prefill = $this->consultaService->prepararDesdeCita((int) $request->integer('cita_id'), $clienteId);
        }

        if ($request->filled('paciente_id')) {
            $paciente = Paciente::query()
                ->with('historiaClinica:id,paciente_id,numero_historia')
                ->where('cliente_id', $clienteId)
                ->findOrFail((int) $request->integer('paciente_id'));

            abort_unless($paciente->historiaClinica, 422, 'El paciente no tiene historia clínica.');

            $prefill = array_merge($prefill ?? [], [
                'paciente' => $paciente,
                'paciente_id' => (int) $paciente->id,
                'historia_clinica_id' => (int) $paciente->historiaClinica->id,
            ]);
        }

        if ($actor instanceof Usuario && empty($prefill['doctor_id'])) {
            $doctorSesion = Doctor::query()
                ->where('cliente_id', $clienteId)
                ->where('usuario_id', (int) $actor->id)
                ->where('activo', 1)
                ->first();

            if ($doctorSesion) {
                $prefill = array_merge($prefill ?? [], [
                    'doctor_id' => (int) $doctorSesion->id,
                ]);
            }
        }

        return view('consultas.create', [
            'pacientes' => Paciente::query()->with('historiaClinica:id,paciente_id,numero_historia')->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('primer_apellido')->orderBy('nombres')->get(),
            'doctores' => Doctor::query()->with(['usuario:id,nombres,apellidos', 'especialidades:id'])->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
            'prefill' => $prefill,
        ]);
    }

    public function store(StoreConsultaRequest $request): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $sucursalId = (int) session('tenant.sucursal_id');

        $consulta = $this->consultaService->crear($request->validated(), $clienteId, $sucursalId, (int) $actor->id);

        return redirect()->route('consultas.show', $consulta->id)
            ->with('success', 'Consulta registrada correctamente.');
    }

    public function show(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $consulta = Consulta::query()
            ->with(['paciente', 'historiaClinica', 'doctor.usuario', 'especialidad', 'sucursal', 'cita.estado', 'evoluciones.creador'])
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        return view('consultas.show', compact('consulta'));
    }

    public function edit(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $consulta = Consulta::query()->where('cliente_id', $clienteId)->findOrFail($id);

        return view('consultas.edit', [
            'consulta' => $consulta,
            'doctores' => Doctor::query()->with(['usuario:id,nombres,apellidos', 'especialidades:id'])->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('id')->get(),
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', 1)->orderBy('nombre')->get(),
        ]);
    }

    public function update(UpdateConsultaRequest $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $consulta = Consulta::query()->where('cliente_id', $clienteId)->findOrFail($id);
        $backTo = $this->resolveBackTo($request);

        $this->consultaService->actualizar($consulta, $request->validated(), (int) $actor->id);

        return redirect()->route('consultas.show', $this->buildShowRouteParameters((int) $consulta->id, $backTo))
            ->with('success', 'Consulta actualizada correctamente.');
    }

    public function storeEvolucion(StoreEvolucionClinicaRequest $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $consulta = Consulta::query()->where('cliente_id', $clienteId)->findOrFail($id);
        $backTo = $this->resolveBackTo($request);

        $this->consultaService->agregarEvolucion($consulta, (string) $request->validated('descripcion'), (int) $actor->id);

        return redirect()->route('consultas.show', $this->buildShowRouteParameters((int) $consulta->id, $backTo))
            ->with('success', 'Evolución clínica registrada correctamente.');
    }

    private function resolveBackTo(Request $request): ?string
    {
        $backTo = trim((string) $request->input('back_to', $request->input('volver', '')));

        if ($backTo !== '' && Str::startsWith($backTo, url('/'))) {
            return $backTo;
        }

        return null;
    }

    private function buildShowRouteParameters(int $consultaId, ?string $backTo): array
    {
        $params = ['id' => $consultaId];

        if ($backTo !== null) {
            $params['back_to'] = $backTo;
        }

        return $params;
    }
}
