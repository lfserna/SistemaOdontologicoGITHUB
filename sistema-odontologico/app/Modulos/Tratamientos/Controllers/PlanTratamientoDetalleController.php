<?php

namespace App\Modulos\Tratamientos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Odontograma\Models\SuperficieDental;
use App\Modulos\Tratamientos\Models\PlanTratamiento;
use App\Modulos\Tratamientos\Models\PlanTratamientoDetalle;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanTratamientoDetalleController extends Controller
{
    public function store(Request $request, int $plan): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $planModel = PlanTratamiento::query()->where('cliente_id', $clienteId)->findOrFail($plan);

        $data = $request->validate([
            'modo' => ['required', 'in:catalogo,manual'],
            'tratamiento_catalogo_id' => ['nullable', 'integer'],
            'pieza_dental_id' => ['nullable', 'integer'],
            'superficie_dental_id' => ['nullable', 'integer'],
            'descripcion_personalizada' => ['nullable', 'string', 'max:1500'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'precio_unitario' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['required', 'in:pendiente,aprobado,realizado,cancelado'],
            'prioridad' => ['required', 'integer', 'min:1', 'max:5'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $catalogo = null;
        if ($data['modo'] === 'catalogo') {
            $catalogo = TratamientoCatalogo::query()
                ->where('cliente_id', $clienteId)
                ->where('activo', true)
                ->findOrFail((int) $data['tratamiento_catalogo_id']);
        }

        if (! empty($data['pieza_dental_id'])) {
            PiezaDental::query()->where('activo', true)->findOrFail((int) $data['pieza_dental_id']);
        }
        if (! empty($data['superficie_dental_id'])) {
            SuperficieDental::query()->where('activo', true)->findOrFail((int) $data['superficie_dental_id']);
        }

        if ($catalogo && $catalogo->requiere_pieza_dental && empty($data['pieza_dental_id'])) {
            abort(422, 'El tratamiento seleccionado requiere pieza dental.');
        }
        if ($catalogo && $catalogo->requiere_superficie_dental && empty($data['superficie_dental_id'])) {
            abort(422, 'El tratamiento seleccionado requiere superficie dental.');
        }

        $descripcion = trim((string) ($data['descripcion_personalizada'] ?? ''));
        if ($catalogo && $descripcion === '') {
            $descripcion = $catalogo->nombre;
        }
        if ($descripcion === '') {
            abort(422, 'Debes ingresar una descripción para el detalle del plan.');
        }

        $cantidad = (float) $data['cantidad'];
        $precioUnitario = (float) ($data['precio_unitario'] ?? ($catalogo?->precio_base ?? 0));

        PlanTratamientoDetalle::query()->create([
            'plan_tratamiento_id' => (int) $planModel->id,
            'tratamiento_catalogo_id' => $catalogo?->id,
            'pieza_dental_id' => $data['pieza_dental_id'] ? (int) $data['pieza_dental_id'] : null,
            'superficie_dental_id' => $data['superficie_dental_id'] ? (int) $data['superficie_dental_id'] : null,
            'descripcion_personalizada' => $descripcion,
            'cantidad' => $cantidad,
            'precio_unitario' => $precioUnitario,
            'subtotal' => round($cantidad * $precioUnitario, 2),
            'estado' => $data['estado'],
            'prioridad' => (int) $data['prioridad'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        PlanTratamientoController::recalcularTotales($planModel);

        return back()->with('success', 'Detalle de plan agregado correctamente.');
    }

    public function update(Request $request, int $plan, int $detalle): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $planModel = PlanTratamiento::query()->where('cliente_id', $clienteId)->findOrFail($plan);

        $detalleModel = PlanTratamientoDetalle::query()
            ->where('plan_tratamiento_id', $planModel->id)
            ->findOrFail($detalle);

        $data = $request->validate([
            'pieza_dental_id' => ['nullable', 'integer'],
            'superficie_dental_id' => ['nullable', 'integer'],
            'descripcion_personalizada' => ['required', 'string', 'max:1500'],
            'cantidad' => ['required', 'numeric', 'min:0.01'],
            'precio_unitario' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:pendiente,aprobado,realizado,cancelado'],
            'prioridad' => ['required', 'integer', 'min:1', 'max:5'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $cantidad = (float) $data['cantidad'];
        $precio = (float) $data['precio_unitario'];

        $detalleModel->fill([
            'pieza_dental_id' => $data['pieza_dental_id'] ? (int) $data['pieza_dental_id'] : null,
            'superficie_dental_id' => $data['superficie_dental_id'] ? (int) $data['superficie_dental_id'] : null,
            'descripcion_personalizada' => trim((string) $data['descripcion_personalizada']),
            'cantidad' => $cantidad,
            'precio_unitario' => $precio,
            'subtotal' => round($cantidad * $precio, 2),
            'estado' => $data['estado'],
            'prioridad' => (int) $data['prioridad'],
            'observaciones' => $data['observaciones'] ?? null,
        ]);
        $detalleModel->save();

        PlanTratamientoController::recalcularTotales($planModel);

        return back()->with('success', 'Detalle de plan actualizado correctamente.');
    }

    public function updateEstado(Request $request, int $plan, int $detalle): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $planModel = PlanTratamiento::query()->where('cliente_id', $clienteId)->findOrFail($plan);
        $detalleModel = PlanTratamientoDetalle::query()->where('plan_tratamiento_id', $planModel->id)->findOrFail($detalle);

        $data = $request->validate([
            'estado' => ['required', 'in:pendiente,aprobado,realizado,cancelado'],
        ]);

        $detalleModel->estado = $data['estado'];
        $detalleModel->save();

        PlanTratamientoController::recalcularTotales($planModel);

        return back()->with('success', 'Estado del detalle actualizado correctamente.');
    }

    public function destroy(int $plan, int $detalle): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $planModel = PlanTratamiento::query()->where('cliente_id', $clienteId)->findOrFail($plan);
        $detalleModel = PlanTratamientoDetalle::query()->where('plan_tratamiento_id', $planModel->id)->findOrFail($detalle);

        $detalleModel->delete();
        PlanTratamientoController::recalcularTotales($planModel);

        return back()->with('success', 'Detalle eliminado correctamente.');
    }
}