@extends('layouts.app')

@section('title', 'Detalle de consulta')

@section('content')
@php
    $backToParam = trim((string) request()->query('back_to', request()->query('volver', '')));
    $backTo = null;

    if ($backToParam !== '' && \Illuminate\Support\Str::startsWith($backToParam, url('/'))) {
        $backTo = $backToParam;
    }

    $volverUrl = $backTo ?: route('consultas.index');
    $editParams = ['id' => $consulta->id];
    if ($backTo) {
        $editParams['back_to'] = $backTo;
    }

    $consultaReturnParams = ['id' => $consulta->id];
    if ($backTo) {
        $consultaReturnParams['back_to'] = $backTo;
    }
    $consultaReturnUrl = route('consultas.show', $consultaReturnParams);
@endphp

<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center;">
        <div>
            <h1 style="margin:0 0 4px;">Detalle de consulta</h1>
            <p class="muted" style="margin:0;">Paciente: {{ $consulta->paciente?->nombre_completo }} · Doctor: {{ $consulta->doctor?->nombre_mostrar ?: '—' }} · Especialidad: {{ $consulta->especialidad?->nombre ?: '—' }} · Fecha: {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: '—' }}</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @permiso('consultas.editar')
            <a href="{{ route('consultas.edit', $editParams) }}" class="btn" style="background:#0f766e;">Editar</a>
            @endpermiso
            <a href="{{ $volverUrl }}" class="btn" style="background:#64748b;">Volver</a>
        </div>
    </div>
</div>

@include('consultas.partials.quick_actions', [
    'pacienteId' => (int) $consulta->paciente_id,
    'consultaId' => (int) $consulta->id,
    'contextBackTo' => $consultaReturnUrl,
])

<div class="grid-2" style="margin-bottom:12px;">
    <div class="card">
        <h3 style="margin-top:0;">Resumen clinico</h3>
        <p><strong>Doctor:</strong> {{ $consulta->doctor?->nombre_mostrar }}</p>
        <p><strong>Especialidad:</strong> {{ $consulta->especialidad?->nombre }}</p>
        <p><strong>Sucursal:</strong> {{ $consulta->sucursal?->nombre ?? '—' }}</p>
        <p><strong>Historia clinica:</strong> {{ $consulta->historiaClinica?->numero_historia ?? '—' }}</p>
        <p><strong>Cita asociada:</strong>
            @if($consulta->cita)
                <a href="{{ route('citas.show', $consulta->cita->id) }}">#{{ $consulta->cita->id }}</a>
            @else
                —
            @endif
        </p>
        <p><strong>Proxima cita sugerida:</strong> {{ optional($consulta->proxima_cita_sugerida)->format('d/m/Y') ?? '—' }}</p>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Narrativa de atencion</h3>
        <p><strong>Motivo:</strong></p>
        <p>{{ $consulta->motivo_consulta ?: '—' }}</p>
        <p><strong>Anamnesis:</strong></p>
        <p>{{ $consulta->anamnesis_resumen ?: '—' }}</p>
        <p><strong>Examen clinico:</strong></p>
        <p>{{ $consulta->examen_clinico ?: '—' }}</p>
        <p><strong>Observaciones:</strong></p>
        <p>{{ $consulta->observaciones ?: '—' }}</p>
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0;">Evoluciones clinicas</h3>
    @forelse($consulta->evoluciones as $evolucion)
        <div style="border:1px solid #e2e8f0;border-radius:8px;padding:10px;margin-bottom:8px;">
            <p style="margin:0 0 6px;">{{ $evolucion->descripcion }}</p>
            <p class="muted" style="margin:0;font-size:.86rem;">
                {{ optional($evolucion->created_at)->format('d/m/Y H:i') }}
                @if($evolucion->creador)
                    · {{ trim(($evolucion->creador->nombres ?? '').' '.($evolucion->creador->apellidos ?? '')) }}
                @endif
            </p>
        </div>
    @empty
        <p class="muted">No hay evoluciones registradas.</p>
    @endforelse
</div>

@permiso('consultas.editar')
<div class="card">
    <h3 style="margin-top:0;">Agregar evolucion</h3>
    <form method="POST" action="{{ route('consultas.evoluciones.store', $consulta->id) }}">
        @csrf
        @if($backTo)
            <input type="hidden" name="back_to" value="{{ $backTo }}">
        @endif
        <textarea name="descripcion" rows="4" required style="width:100%;border:1px solid #cbd5e1;border-radius:8px;padding:8px;">{{ old('descripcion') }}</textarea>
        <div style="margin-top:10px;display:flex;justify-content:flex-end;">
            <button type="submit" class="btn">Guardar evolucion</button>
        </div>
    </form>
</div>
@endpermiso

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
.card p { margin:0 0 7px; }
@media (max-width: 920px) { .grid-2 { grid-template-columns:1fr; } }
</style>
@endpush
@endsection
