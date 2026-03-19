<?php

namespace App\Modulos\Pacientes\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\HistoriasClinicas\Models\HistoriaClinica;
use App\Modulos\Pacientes\Models\EstadoCivil;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Pacientes\Models\Sexo;
use App\Modulos\Pacientes\Models\TipoIdentificacion;
use App\Modulos\Pacientes\Requests\StorePacienteRequest;
use App\Modulos\Pacientes\Requests\UpdatePacienteRequest;
use App\Modulos\Pacientes\Services\PacienteService;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function __construct(private readonly PacienteService $pacienteService)
    {
    }

    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $search = trim((string) $request->input('q', ''));

        $pacientes = Paciente::query()
            ->where('cliente_id', $clienteId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('codigo_paciente', 'like', '%'.$search.'%')
                        ->orWhere('numero_identificacion', 'like', '%'.$search.'%')
                        ->orWhere('nombres', 'like', '%'.$search.'%')
                        ->orWhere('primer_apellido', 'like', '%'.$search.'%')
                        ->orWhere('segundo_apellido', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('primer_apellido')
            ->orderBy('segundo_apellido')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('pacientes.index', compact('pacientes', 'search'));
    }

    public function create(): View
    {
        return view('pacientes.create', $this->formData());
    }

    public function store(StorePacienteRequest $request): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');
        $paciente = $this->pacienteService->crearPacienteConHistoria($request->validated(), $clienteId, (int) $actor->id);

        return redirect()
            ->route('pacientes.show', $paciente->id)
            ->with('success', 'Paciente registrado correctamente. Se creo su historia clinica general.');
    }

    public function show(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $paciente = Paciente::query()
            ->with(['tipoIdentificacion', 'sexo', 'estadoCivil', 'contactosEmergencia'])
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $historiaClinica = HistoriaClinica::query()
            ->where('cliente_id', $clienteId)
            ->where('paciente_id', $paciente->id)
            ->first();

        return view('pacientes.show', compact('paciente', 'historiaClinica'));
    }

    public function edit(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $paciente = Paciente::query()
            ->with('contactosEmergencia')
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        return view('pacientes.edit', array_merge(['paciente' => $paciente], $this->formData()));
    }

    public function update(UpdatePacienteRequest $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $clienteId = (int) session('tenant.cliente_id');

        $paciente = Paciente::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $this->pacienteService->actualizarPaciente($paciente, $request->validated(), $clienteId, (int) $actor->id);

        return redirect()
            ->route('pacientes.show', $paciente->id)
            ->with('success', 'Paciente actualizado correctamente.');
    }

    public function changeState(Request $request, int $id): RedirectResponse
    {
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);

        $data = $request->validate([
            'activo' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');

        $paciente = Paciente::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $this->pacienteService->cambiarEstado($paciente, (bool) $data['activo'], $clienteId, (int) $actor->id);

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Estado del paciente actualizado.');
    }

    private function formData(): array
    {
        return [
            'tiposIdentificacion' => TipoIdentificacion::query()->orderBy('nombre')->get(),
            'sexos' => Sexo::query()->orderBy('nombre')->get(),
            'estadosCiviles' => EstadoCivil::query()->orderBy('nombre')->get(),
        ];
    }
}
