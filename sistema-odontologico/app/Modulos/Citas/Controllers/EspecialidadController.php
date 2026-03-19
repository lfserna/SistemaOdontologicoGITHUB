<?php

namespace App\Modulos\Citas\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Citas\Requests\StoreEspecialidadRequest;
use App\Modulos\Citas\Requests\UpdateEspecialidadRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EspecialidadController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $search = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $especialidades = Especialidad::query()
            ->where('cliente_id', $clienteId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('nombre', 'like', '%'.$search.'%')
                        ->orWhere('descripcion', 'like', '%'.$search.'%');
                });
            })
            ->when($estado === 'activas', fn ($query) => $query->where('activo', 1))
            ->when($estado === 'inactivas', fn ($query) => $query->where('activo', 0))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('especialidades.index', compact('especialidades', 'search', 'estado'));
    }

    public function create(): View
    {
        return view('especialidades.create', [
            'especialidad' => new Especialidad(),
        ]);
    }

    public function store(StoreEspecialidadRequest $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $data = $request->validated();

        Especialidad::query()->create([
            'cliente_id' => $clienteId,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => $data['activo'] ?? true,
        ]);

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Especialidad registrada correctamente.');
    }

    public function edit(int $id): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $especialidad = Especialidad::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        return view('especialidades.edit', compact('especialidad'));
    }

    public function update(UpdateEspecialidadRequest $request, int $id): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $data = $request->validated();

        $especialidad = Especialidad::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $especialidad->fill([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => $data['activo'] ?? false,
        ]);
        $especialidad->save();

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    public function changeState(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'activo' => ['required', 'boolean'],
        ]);

        $clienteId = (int) session('tenant.cliente_id');

        $especialidad = Especialidad::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($id);

        $especialidad->activo = (bool) $data['activo'];
        $especialidad->save();

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Estado de la especialidad actualizado.');
    }
}