<?php

namespace App\Modulos\Diagnosticos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Diagnosticos\Models\DiagnosticoCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosticoCatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $filtros = [
            'activo' => (string) $request->input('activo', '1'),
            'q' => trim((string) $request->input('q', '')),
        ];

        $catalogo = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->when($filtros['activo'] !== '', fn ($query) => $query->where('activo', $filtros['activo'] === '1'))
            ->when($filtros['q'] !== '', function ($query) use ($filtros): void {
                $q = $filtros['q'];
                $query->where(function ($inner) use ($q): void {
                    $inner->where('codigo', 'like', '%'.$q.'%')
                        ->orWhere('nombre', 'like', '%'.$q.'%')
                        ->orWhere('descripcion', 'like', '%'.$q.'%');
                });
            })
            ->orderBy('nombre')
            ->paginate(25)
            ->withQueryString();

        return view('diagnosticos.catalogo.index', [
            'catalogo' => $catalogo,
            'filtros' => $filtros,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        DiagnosticoCatalogo::query()->create([
            'cliente_id' => $clienteId,
            'codigo' => $this->nextCodigoForCliente($clienteId),
            'nombre' => trim((string) $data['nombre']),
            'descripcion' => $data['descripcion'] ? trim((string) $data['descripcion']) : null,
            'activo' => true,
        ]);

        return back()->with('success', 'Diagnóstico de catálogo creado correctamente.');
    }

    private function nextCodigoForCliente(int $clienteId): string
    {
        $last = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', 'like', 'DX-%')
            ->max('codigo');

        $next = $last ? ((int) substr($last, 3)) + 1 : 1;

        return 'DX-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function update(Request $request, int $catalogo): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $model = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($catalogo);

        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        $codigo = strtoupper(trim((string) $data['codigo']));
        $exists = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', $codigo)
            ->where('id', '!=', $model->id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'codigo' => 'Ya existe un diagnóstico de catálogo con ese código para el cliente.',
            ])->withInput();
        }

        $model->fill([
            'codigo' => $codigo,
            'nombre' => trim((string) $data['nombre']),
            'descripcion' => $data['descripcion'] ? trim((string) $data['descripcion']) : null,
        ]);
        $model->save();

        return back()->with('success', 'Diagnóstico de catálogo actualizado correctamente.');
    }

    public function toggleActivo(int $catalogo): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $model = DiagnosticoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->findOrFail($catalogo);

        $model->activo = ! $model->activo;
        $model->save();

        return back()->with('success', 'Estado del diagnóstico de catálogo actualizado correctamente.');
    }
}
