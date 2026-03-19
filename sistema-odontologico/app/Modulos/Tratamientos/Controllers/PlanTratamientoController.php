<?php

namespace App\Modulos\Tratamientos\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Odontograma\Models\SuperficieDental;
use App\Modulos\Pacientes\Models\Paciente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Tratamientos\Models\PlanTratamiento;
use App\Modulos\Tratamientos\Models\ProcedimientoRealizado;
use App\Modulos\Tratamientos\Models\TratamientoCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlanTratamientoController extends Controller
{
    public function index(Request $request): View
    {
        $clienteId = (int) session('tenant.cliente_id');
        $consultaId = (int) $request->integer('consulta_id');

        $filtros = [
            'consulta_id' => $consultaId,
            'estado' => (string) $request->input('estado', ''),
            'paciente_q' => trim((string) $request->input('paciente_q', '')),
        ];

        $planes = PlanTratamiento::query()
            ->with([
                'paciente:id,nombres,primer_apellido,segundo_apellido',
                'doctor.usuario:id,nombres,apellidos',
                'consulta:id,fecha_consulta',
                'detalles:id,plan_tratamiento_id,estado',
            ])
            ->where('cliente_id', $clienteId)
            ->when($filtros['consulta_id'] > 0, fn ($query) => $query->where('consulta_id', $filtros['consulta_id']))
            ->when($filtros['estado'] !== '', fn ($query) => $query->where('estado', $filtros['estado']))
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
            ->paginate(20)
            ->withQueryString();

        $consultas = Consulta::query()
            ->with('paciente:id,nombres,primer_apellido,segundo_apellido')
            ->where('cliente_id', $clienteId)
            ->orderByDesc('id')
            ->limit(140)
            ->get(['id', 'paciente_id', 'doctor_id', 'fecha_consulta']);

        $consultaSeleccionada = $consultaId > 0
            ? Consulta::query()->where('cliente_id', $clienteId)->find($consultaId)
            : null;

        $actor = Auth::user();
        $doctorSesion = null;
        if ($actor instanceof Usuario) {
            $doctorSesion = Doctor::query()
                ->where('cliente_id', $clienteId)
                ->where('usuario_id', (int) $actor->id)
                ->where('activo', true)
                ->first();
        }

        $doctorPrefillId = (int) old('doctor_id', (int) ($consultaSeleccionada?->doctor_id ?? ($doctorSesion?->id ?? 0)));

        return view('tratamientos.planes.index', [
            'planes' => $planes,
            'consultas' => $consultas,
            'consultaSeleccionada' => $consultaSeleccionada,
            'filtros' => $filtros,
            'doctores' => Doctor::query()
                ->with('usuario:id,nombres,apellidos')
                ->where('cliente_id', $clienteId)
                ->where('activo', true)
                ->orderBy('id')
                ->get(['id', 'usuario_id']),
            'doctorPrefillId' => $doctorPrefillId > 0 ? $doctorPrefillId : null,
            'estadosPlan' => ['borrador', 'propuesto', 'aprobado', 'en_proceso', 'finalizado', 'cancelado'],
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
            'fecha' => ['required', 'date'],
            'estado' => ['required', 'in:borrador,propuesto,aprobado,en_proceso,finalizado,cancelado'],
            'descuento' => ['nullable', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $consulta = Consulta::query()
            ->where('cliente_id', $clienteId)
            ->where('id', (int) $data['consulta_id'])
            ->firstOrFail();

        abort_unless((int) $consulta->paciente_id === (int) $data['paciente_id'], 422, 'El paciente no corresponde a la consulta.');

        if (! empty($data['doctor_id'])) {
            Doctor::query()
                ->where('cliente_id', $clienteId)
                ->where('activo', true)
                ->findOrFail((int) $data['doctor_id']);
        }

        $existing = PlanTratamiento::query()
            ->where('cliente_id', $clienteId)
            ->where('consulta_id', (int) $consulta->id)
            ->whereIn('estado', ['borrador', 'propuesto', 'aprobado', 'en_proceso'])
            ->first();

        if ($existing) {
            return redirect()->route('tratamientos.planes.show', $existing->id)
                ->with('success', 'Se abrió el plan clínico activo de la consulta seleccionada.');
        }

        $plan = PlanTratamiento::query()->create([
            'cliente_id' => $clienteId,
            'sucursal_id' => $sucursalId,
            'paciente_id' => (int) $consulta->paciente_id,
            'consulta_id' => (int) $consulta->id,
            'doctor_id' => $data['doctor_id'] ? (int) $data['doctor_id'] : ($consulta->doctor_id ? (int) $consulta->doctor_id : null),
            'fecha' => $data['fecha'],
            'estado' => $data['estado'],
            'subtotal' => 0,
            'descuento' => (float) ($data['descuento'] ?? 0),
            'total' => 0,
            'observaciones' => $data['observaciones'] ?? null,
        ]);

        return redirect()->route('tratamientos.planes.show', $plan->id)
            ->with('success', 'Plan de tratamiento creado correctamente.');
    }

    public function show(int $plan): View
    {
        $clienteId = (int) session('tenant.cliente_id');

        $planModel = PlanTratamiento::query()
            ->with([
                'paciente',
                'doctor.usuario',
                'consulta:id,fecha_consulta,paciente_id',
                'detalles.tratamientoCatalogo:id,nombre,descripcion,duracion_estimada_min,requiere_pieza_dental,requiere_superficie_dental',
                'detalles.piezaDental:id,codigo,nombre',
                'detalles.superficieDental:id,codigo,nombre',
            ])
            ->where('cliente_id', $clienteId)
            ->findOrFail($plan);

        $catalogoTratamientos = TratamientoCatalogo::query()
            ->where('cliente_id', $clienteId)
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();

        $procedimientos = ProcedimientoRealizado::query()
            ->with(['planDetalle:id,plan_tratamiento_id', 'doctor.usuario:id,nombres,apellidos', 'piezaDental:id,codigo,nombre'])
            ->where('cliente_id', $clienteId)
            ->where('consulta_id', (int) $planModel->consulta_id)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get();

        return view('tratamientos.planes.show', [
            'plan' => $planModel,
            'catalogoTratamientos' => $catalogoTratamientos,
            'piezasDentales' => PiezaDental::query()->where('activo', true)->orderBy('codigo')->get(['id', 'codigo', 'nombre']),
            'superficiesDentales' => SuperficieDental::query()->where('activo', true)->orderBy('codigo')->get(['id', 'codigo', 'nombre']),
            'procedimientos' => $procedimientos,
            'estadosDetalle' => ['pendiente', 'aprobado', 'realizado', 'cancelado'],
            'estadosPlan' => ['borrador', 'propuesto', 'aprobado', 'en_proceso', 'finalizado', 'cancelado'],
        ]);
    }

    public function updateEstado(Request $request, int $plan): RedirectResponse
    {
        $clienteId = (int) session('tenant.cliente_id');
        $planModel = PlanTratamiento::query()->where('cliente_id', $clienteId)->findOrFail($plan);

        $data = $request->validate([
            'estado' => ['required', 'in:borrador,propuesto,aprobado,en_proceso,finalizado,cancelado'],
            'descuento' => ['nullable', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
        ]);

        $planModel->estado = $data['estado'];
        $planModel->descuento = (float) ($data['descuento'] ?? 0);
        $planModel->observaciones = $data['observaciones'] ?? null;
        $planModel->save();

        $this->recalcularTotales($planModel);

        return back()->with('success', 'Plan de tratamiento actualizado correctamente.');
    }

    public static function recalcularTotales(PlanTratamiento $plan): void
    {
        $plan->loadMissing('detalles:id,plan_tratamiento_id,subtotal,estado');

        $subtotal = (float) $plan->detalles
            ->whereNotIn('estado', ['cancelado'])
            ->sum(fn ($detalle) => (float) $detalle->subtotal);

        $descuento = (float) $plan->descuento;
        $total = max(0, $subtotal - $descuento);

        $plan->subtotal = round($subtotal, 2);
        $plan->total = round($total, 2);
        $plan->save();
    }
}