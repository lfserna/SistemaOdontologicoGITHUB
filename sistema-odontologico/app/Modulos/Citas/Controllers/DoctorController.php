<?php

namespace App\Modulos\Citas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Citas\Requests\StoreDoctorRequest;
use App\Modulos\Citas\Requests\UpdateDoctorRequest;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $search = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');
        $especialidadId = $request->input('especialidad_id');

        $doctores = Doctor::query()
            ->with(['usuario:id,nombres,apellidos,email,telefono', 'especialidades:id,nombre'])
            ->where('cliente_id', $clienteId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('registro_profesional', 'like', '%'.$search.'%')
                        ->orWhereHas('usuario', function ($usuarioQuery) use ($search) {
                            $usuarioQuery
                                ->where('nombres', 'like', '%'.$search.'%')
                                ->orWhere('apellidos', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%')
                                ->orWhere('username', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($estado === 'activos', fn ($query) => $query->where('activo', 1))
            ->when($estado === 'inactivos', fn ($query) => $query->where('activo', 0))
            ->when(! empty($especialidadId), fn ($query) => $query->whereHas('especialidades', fn ($especialidadesQuery) => $especialidadesQuery->where('especialidades.id', (int) $especialidadId)))
            ->orderByDesc('activo')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('doctores.index', [
            'doctores' => $doctores,
            'search' => $search,
            'estado' => $estado,
            'especialidadId' => $especialidadId,
            'especialidadesFiltro' => Especialidad::query()
                ->where('cliente_id', $clienteId)
                ->orderBy('nombre')
                ->get(),
        ]);
    }

    public function create(): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        return view('doctores.create', array_merge([
            'doctor' => new Doctor(),
        ], $this->formData($clienteId)));
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $data = $request->validated();

        DB::transaction(function () use ($clienteId, $data): void {
            $doctor = Doctor::query()->create([
                'cliente_id' => $clienteId,
                'usuario_id' => (int) $data['usuario_id'],
                'registro_profesional' => $data['registro_profesional'] ?? null,
                'activo' => $data['activo'] ?? true,
            ]);

            $doctor->especialidades()->sync($data['especialidad_ids']);
        });

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Doctor registrado correctamente.');
    }

    public function edit(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $doctor = Doctor::query()
            ->with(['especialidades:id,nombre'])
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        return view('doctores.edit', array_merge([
            'doctor' => $doctor,
        ], $this->formData($clienteId, $doctor)));
    }

    public function update(UpdateDoctorRequest $request, int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $data = $request->validated();

        $doctor = Doctor::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        DB::transaction(function () use ($doctor, $data): void {
            $doctor->fill([
                'usuario_id' => (int) $data['usuario_id'],
                'registro_profesional' => $data['registro_profesional'] ?? null,
                'activo' => $data['activo'] ?? false,
            ]);
            $doctor->save();

            $doctor->especialidades()->sync($data['especialidad_ids']);
        });

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Doctor actualizado correctamente.');
    }

    public function changeState(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'activo' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');

        $doctor = Doctor::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $doctor->activo = (bool) $data['activo'];
        $doctor->save();

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Estado del doctor actualizado.');
    }

    private function formData(int $clienteId, ?Doctor $doctor = null): array
    {
        $usuariosAsignados = Doctor::query()
            ->where('cliente_id', $clienteId)
            ->when($doctor, fn ($query) => $query->where('id', '!=', $doctor->id))
            ->pluck('usuario_id');

        return [
            'usuarios' => Usuario::query()
                ->where('cliente_id', $clienteId)
                ->where(function ($query) use ($doctor) {
                    $query->where('activo', 1);

                    if ($doctor) {
                        $query->orWhere('id', $doctor->usuario_id);
                    }
                })
                ->when($usuariosAsignados->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $usuariosAsignados))
                ->orderBy('nombres')
                ->orderBy('apellidos')
                ->get(),
            'especialidades' => Especialidad::query()
                ->where('cliente_id', $clienteId)
                ->orderByDesc('activo')
                ->orderBy('nombre')
                ->get(),
        ];
    }
}