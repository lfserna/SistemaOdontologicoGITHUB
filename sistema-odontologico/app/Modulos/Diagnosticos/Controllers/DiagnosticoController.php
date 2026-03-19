<?php

namespace App\Modulos\Diagnosticos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Diagnosticos\Models\Diagnostico;
use App\Modulos\Diagnosticos\Models\DiagnosticoCatalogo;
use App\Modulos\Odontograma\Models\PiezaDental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosticoController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $filtros = [
            'consulta_id' => (int) $request->integer('consulta_id'),
            'paciente_q' => trim((string) $request->input('paciente_q', '')),
            'tipo' => (string) $request->input('tipo', ''),
        ];

        $diagnosticos = Diagnostico::query()
            ->with([
                'consulta:id,fecha_consulta',
                'paciente:id,nombres,primer_apellido,segundo_apellido',
                'diagnosticoCatalogo:id,codigo,nombre',
                'piezaDental:id,codigo,nombre',
            ])
            ->where('cliente_id', $clienteId)
            ->when($filtros['consulta_id'] > 0, fn ($query) => $query->where('consulta_id', $filtros['consulta_id']))
            ->when($filtros['tipo'] !== '', fn ($query) => $query->where('tipo', $filtros['tipo']))
            ->when($filtros['paciente_q'] !== '', function ($query) use ($filtros): void {
                $q = $filtros['paciente_q'];
                $query->whereHas('paciente', function ($patientQuery) use ($q): void {
                    $patientQuery->where(function ($inner) use ($q): void {
                        $inner->where('nombres', 'like', '%'.$q.'%')
                            ->orWhere('primer_apellido', 'like', '%'.$q.'%')
                            ->orWhere('segundo_apellido', 'like', '%'.$q.'%');
                    });
                });
            })
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $consultas = Consulta::query()
            ->with('paciente:id,nombres,primer_apellido,segundo_apellido')
            ->where('cliente_id', $clienteId)
            ->orderByDesc('id')
            ->limit(120)
            ->get(['id', 'paciente_id', 'fecha_consulta']);

        $consultaSeleccionada = $filtros['consulta_id'] > 0
            ? Consulta::query()->where('cliente_id', $clienteId)->find($filtros['consulta_id'])
            : null;

        return view('diagnosticos.index', [
            'diagnosticos' => $diagnosticos,
            'catalogoDiagnosticos' => DiagnosticoCatalogo::query()->where('cliente_id', $clienteId)->where('activo', true)->orderBy('nombre')->get(),
            'consultas' => $consultas,
            'consultaSeleccionada' => $consultaSeleccionada,
            'piezasDentales' => PiezaDental::query()->where('activo', true)->orderBy('codigo')->get(['id', 'codigo', 'nombre']),
            'filtros' => $filtros,
            'tiposDiagnostico' => ['presuntivo', 'definitivo'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'consulta_id' => ['required', 'integer'],
            'paciente_id' => ['required', 'integer'],
            'diagnostico_catalogo_id' => ['nullable', 'integer'],
            'pieza_dental_id' => ['nullable', 'integer'],
            'descripcion' => ['nullable', 'string', 'max:1200'],
            'tipo' => ['required', 'in:presuntivo,definitivo'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $consulta = Consulta::query()
            ->where('cliente_id', $clienteId)
            ->where('id', (int) $data['consulta_id'])
            ->firstOrFail();

        abort_unless((int) $consulta->paciente_id === (int) $data['paciente_id'], 422, 'El paciente no corresponde a la consulta seleccionada.');

        $catalogo = null;
        if (! empty($data['diagnostico_catalogo_id'])) {
            $catalogo = DiagnosticoCatalogo::query()
                ->where('cliente_id', $clienteId)
                ->where('activo', true)
                ->findOrFail((int) $data['diagnostico_catalogo_id']);
        }

        $descripcion = trim((string) ($data['descripcion'] ?? ''));
        if ($descripcion === '' && $catalogo) {
            $descripcion = $catalogo->nombre;
        }

        abort_if($descripcion === '', 422, 'Debes seleccionar un diagnóstico del catálogo o escribir una descripción.');

        Diagnostico::query()->create([
            'cliente_id' => $clienteId,
            'consulta_id' => (int) $consulta->id,
            'paciente_id' => (int) $consulta->paciente_id,
            'diagnostico_catalogo_id' => $catalogo?->id,
            'pieza_dental_id' => $data['pieza_dental_id'] ? (int) $data['pieza_dental_id'] : null,
            'descripcion' => $descripcion,
            'tipo' => $data['tipo'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        return back()->with('success', 'Diagnóstico registrado correctamente.');
    }

    public function update(Request $request, int $diagnostico): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = Diagnostico::query()->where('cliente_id', $clienteId)->findOrFail($diagnostico);

        $data = $request->validate([
            'diagnostico_catalogo_id' => ['nullable', 'integer'],
            'pieza_dental_id' => ['nullable', 'integer'],
            'descripcion' => ['required', 'string', 'max:1200'],
            'tipo' => ['required', 'in:presuntivo,definitivo'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        if (! empty($data['diagnostico_catalogo_id'])) {
            DiagnosticoCatalogo::query()
                ->where('cliente_id', $clienteId)
                ->where('activo', true)
                ->findOrFail((int) $data['diagnostico_catalogo_id']);
        }

        $model->fill([
            'diagnostico_catalogo_id' => $data['diagnostico_catalogo_id'] ? (int) $data['diagnostico_catalogo_id'] : null,
            'pieza_dental_id' => $data['pieza_dental_id'] ? (int) $data['pieza_dental_id'] : null,
            'descripcion' => trim((string) $data['descripcion']),
            'tipo' => $data['tipo'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);
        $model->save();

        return back()->with('success', 'Diagnóstico actualizado correctamente.');
    }

    public function destroy(int $diagnostico): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = Diagnostico::query()->where('cliente_id', $clienteId)->findOrFail($diagnostico);
        $model->delete();

        return back()->with('success', 'Diagnóstico eliminado correctamente.');
    }
}