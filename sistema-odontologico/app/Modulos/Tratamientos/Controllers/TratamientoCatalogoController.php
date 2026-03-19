<?php

namespace App\Modulos\Tratamientos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Especialidad;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TratamientoCatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $filtros = [
            'especialidad_id' => (int) $request->integer('especialidad_id'),
            'activo' => (string) $request->input('activo', '1'),
            'q' => trim((string) $request->input('q', '')),
        ];

        $catalogo = TratamientoCatalogo::query()
            ->with('especialidad:id,nombre')
            ->where('cliente_id', $clienteId)
            ->when($filtros['especialidad_id'] > 0, fn ($query) => $query->where('especialidad_id', $filtros['especialidad_id']))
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

        return view('tratamientos.catalogo.index', [
            'catalogo' => $catalogo,
            'filtros' => $filtros,
            'especialidades' => Especialidad::query()->where('cliente_id', $clienteId)->where('activo', true)->orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'especialidad_id' => ['nullable', 'integer'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio_base' => ['required', 'numeric', 'min:0'],
            'duracion_estimada_min' => ['required', 'integer', 'min:1', 'max:960'],
            'requiere_pieza_dental' => ['nullable', 'boolean'],
            'requiere_superficie_dental' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['especialidad_id'])) {
            Especialidad::query()->where('cliente_id', $clienteId)->where('activo', true)->findOrFail((int) $data['especialidad_id']);
        }

        TratamientoCatalogo::query()->create([
            'cliente_id' => $clienteId,
            'especialidad_id' => $data['especialidad_id'] ? (int) $data['especialidad_id'] : null,
            'codigo' => $this->nextCodigoForCliente($clienteId),
            'nombre' => trim((string) $data['nombre']),
            'descripcion' => $data['descripcion'] ?? null,
            'precio_base' => (float) $data['precio_base'],
            'duracion_estimada_min' => (int) $data['duracion_estimada_min'],
            'requiere_pieza_dental' => (bool) ($data['requiere_pieza_dental'] ?? false),
            'requiere_superficie_dental' => (bool) ($data['requiere_superficie_dental'] ?? false),
            'activo' => true,
        ]);

        return back()->with('success', 'Tratamiento de catálogo creado correctamente.');
    }

    public function update(Request $request, int $tratamiento): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = TratamientoCatalogo::query()->where('cliente_id', $clienteId)->findOrFail($tratamiento);

        $data = $request->validate([
            'especialidad_id' => ['nullable', 'integer'],
            'codigo' => ['required', 'string', 'max:30'],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio_base' => ['required', 'numeric', 'min:0'],
            'duracion_estimada_min' => ['required', 'integer', 'min:1', 'max:960'],
            'requiere_pieza_dental' => ['nullable', 'boolean'],
            'requiere_superficie_dental' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['especialidad_id'])) {
            Especialidad::query()->where('cliente_id', $clienteId)->where('activo', true)->findOrFail((int) $data['especialidad_id']);
        }

        $codigo = strtoupper(trim((string) $data['codigo']));
        $exists = TratamientoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', $codigo)
            ->where('id', '!=', $model->id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'codigo' => 'Ya existe un tratamiento con ese código para el cliente.',
            ])->withInput();
        }

        $model->fill([
            'especialidad_id' => $data['especialidad_id'] ? (int) $data['especialidad_id'] : null,
            'codigo' => $codigo,
            'nombre' => trim((string) $data['nombre']),
            'descripcion' => $data['descripcion'] ?? null,
            'precio_base' => (float) $data['precio_base'],
            'duracion_estimada_min' => (int) $data['duracion_estimada_min'],
            'requiere_pieza_dental' => (bool) ($data['requiere_pieza_dental'] ?? false),
            'requiere_superficie_dental' => (bool) ($data['requiere_superficie_dental'] ?? false),
        ]);
        $model->save();

        return back()->with('success', 'Tratamiento de catálogo actualizado correctamente.');
    }

    private function nextCodigoForCliente(int $clienteId): string
    {
        $lastCodigo = TratamientoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', 'like', 'TRAT-%')
            ->orderByDesc('id')
            ->value('codigo');

        $nextNumber = 1;

        if (is_string($lastCodigo) && preg_match('/^TRAT-(\d+)$/', strtoupper($lastCodigo), $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $codigo = 'TRAT-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = TratamientoCatalogo::query()
                ->where('cliente_id', $clienteId)
                ->where('codigo', $codigo)
                ->exists();
            $nextNumber++;
        } while ($exists);

        return $codigo;
    }

    public function toggleActivo(int $tratamiento): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = TratamientoCatalogo::query()->where('cliente_id', $clienteId)->findOrFail($tratamiento);
        $model->activo = ! $model->activo;
        $model->save();

        return back()->with('success', 'Estado del tratamiento actualizado correctamente.');
    }
}