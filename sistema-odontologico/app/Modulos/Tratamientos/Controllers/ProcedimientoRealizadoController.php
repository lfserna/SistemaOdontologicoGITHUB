<?php

namespace App\Modulos\Tratamientos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Tratamientos\Models\PlanTratamientoDetalle;
use App\Modulos\Tratamientos\Models\ProcedimientoRealizado;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcedimientoRealizadoController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $filtros = [
            'consulta_id' => (int) $request->integer('consulta_id'),
            'paciente_q' => trim((string) $request->input('paciente_q', '')),
            'fecha' => (string) $request->input('fecha', ''),
        ];

        $procedimientos = ProcedimientoRealizado::query()
            ->with([
                'consulta:id,fecha_consulta',
                'paciente:id,nombres,primer_apellido,segundo_apellido',
                'doctor.usuario:id,nombres,apellidos',
                'planDetalle:id,plan_tratamiento_id',
                'tratamientoCatalogo:id,nombre',
                'piezaDental:id,codigo,nombre',
            ])
            ->where('cliente_id', $clienteId)
            ->when($filtros['consulta_id'] > 0, fn ($query) => $query->where('consulta_id', $filtros['consulta_id']))
            ->when($filtros['fecha'] !== '', fn ($query) => $query->whereDate('fecha', $filtros['fecha']))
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
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('tratamientos.procedimientos.index', [
            'procedimientos' => $procedimientos,
            'filtros' => $filtros,
            'consultas' => Consulta::query()
                ->with('paciente:id,nombres,primer_apellido,segundo_apellido')
                ->where('cliente_id', $clienteId)
                ->orderByDesc('id')
                ->limit(120)
                ->get(['id', 'paciente_id', 'fecha_consulta']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $sucursalId = (int) session('tenant.sucursal_id');

        $data = $request->validate([
            'consulta_id' => ['required', 'integer'],
            'paciente_id' => ['required', 'integer'],
            'doctor_id' => ['nullable', 'integer'],
            'plan_tratamiento_detalle_id' => ['nullable', 'integer'],
            'tratamiento_catalogo_id' => ['nullable', 'integer'],
            'pieza_dental_id' => ['nullable', 'integer'],
            'fecha' => ['required', 'date'],
            'descripcion_procedimiento' => ['required', 'string', 'max:1500'],
            'precio_aplicado' => ['required', 'numeric', 'min:0'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $consulta = Consulta::query()
            ->where('cliente_id', $clienteId)
            ->where('id', (int) $data['consulta_id'])
            ->firstOrFail();

        abort_unless((int) $consulta->paciente_id === (int) $data['paciente_id'], 422, 'El paciente no corresponde a la consulta seleccionada.');

        if (! empty($data['tratamiento_catalogo_id'])) {
            TratamientoCatalogo::query()->where('cliente_id', $clienteId)->findOrFail((int) $data['tratamiento_catalogo_id']);
        }

        $planDetalleId = null;
        if (! empty($data['plan_tratamiento_detalle_id'])) {
            $detalle = PlanTratamientoDetalle::query()->findOrFail((int) $data['plan_tratamiento_detalle_id']);
            abort_unless($detalle->plan?->cliente_id === $clienteId, 422, 'El detalle del plan no pertenece al cliente actual.');
            $planDetalleId = (int) $detalle->id;
        }

        ProcedimientoRealizado::query()->create([
            'cliente_id' => $clienteId,
            'sucursal_id' => $sucursalId,
            'consulta_id' => (int) $consulta->id,
            'plan_tratamiento_detalle_id' => $planDetalleId,
            'tratamiento_catalogo_id' => $data['tratamiento_catalogo_id'] ? (int) $data['tratamiento_catalogo_id'] : null,
            'paciente_id' => (int) $consulta->paciente_id,
            'doctor_id' => $data['doctor_id'] ? (int) $data['doctor_id'] : ($consulta->doctor_id ? (int) $consulta->doctor_id : null),
            'pieza_dental_id' => $data['pieza_dental_id'] ? (int) $data['pieza_dental_id'] : null,
            'fecha' => $data['fecha'],
            'descripcion_procedimiento' => trim((string) $data['descripcion_procedimiento']),
            'precio_aplicado' => (float) $data['precio_aplicado'],
            'cantidad' => (float) $data['cantidad'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        if ($planDetalleId) {
            $detalle = PlanTratamientoDetalle::query()->find($planDetalleId);
            if ($detalle) {
                $detalle->estado = 'realizado';
                $detalle->save();
                if ($detalle->plan) {
                    PlanTratamientoController::recalcularTotales($detalle->plan);
                }
            }
        }

        return back()->with('success', 'Procedimiento realizado registrado correctamente.');
    }

    public function update(Request $request, int $procedimiento): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = ProcedimientoRealizado::query()->where('cliente_id', $clienteId)->findOrFail($procedimiento);

        $data = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion_procedimiento' => ['required', 'string', 'max:1500'],
            'precio_aplicado' => ['required', 'numeric', 'min:0'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $model->fill([
            'fecha' => $data['fecha'],
            'descripcion_procedimiento' => trim((string) $data['descripcion_procedimiento']),
            'precio_aplicado' => (float) $data['precio_aplicado'],
            'cantidad' => (float) $data['cantidad'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);
        $model->save();

        return back()->with('success', 'Procedimiento realizado actualizado correctamente.');
    }

    public function destroy(int $procedimiento): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $model = ProcedimientoRealizado::query()->where('cliente_id', $clienteId)->findOrFail($procedimiento);
        $model->delete();

        return back()->with('success', 'Procedimiento realizado eliminado correctamente.');
    }
}