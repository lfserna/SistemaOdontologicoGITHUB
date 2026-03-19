@extends('layouts.app')

@section('title', 'Detalle de cita')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center;">
        <div>
            <h1 style="margin:0 0 4px;">Detalle de cita</h1>
            <p class="muted" style="margin:0;">{{ optional($cita->fecha)->format('d/m/Y') }} · {{ optional($cita->hora_inicio)->format('H:i') }} - {{ optional($cita->hora_fin)->format('H:i') }}</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @permiso('citas.editar')
            <a href="{{ route('citas.edit', $cita->id) }}" class="btn" style="background:#0f766e;">Editar</a>
            @endpermiso
            <a href="{{ route('citas.index') }}" class="btn" style="background:#64748b;">Volver</a>
        </div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:12px;">
    <div class="card">
        <h3 style="margin-top:0;">Informacion general</h3>
        <p><strong>Paciente:</strong> {{ $cita->paciente?->nombre_completo }}</p>
        <p><strong>Doctor:</strong> {{ $cita->doctor?->nombre_mostrar }}</p>
        <p><strong>Especialidad:</strong> {{ $cita->especialidad?->nombre }}</p>
        <p><strong>Sucursal:</strong> {{ $cita->sucursal?->nombre ?? '—' }}</p>
        <p><strong>Duracion:</strong> {{ $cita->duracion_minutos_calculada ? $cita->duracion_minutos_calculada.' minutos' : '—' }}</p>
        <p><strong>Estado:</strong> {{ $cita->estado?->nombre ?? '—' }}</p>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Motivo y observaciones</h3>
        <p><strong>Motivo:</strong></p>
        <p>{{ $cita->motivo ?: '—' }}</p>
        <p><strong>Observaciones:</strong></p>
        <p>{{ $cita->observaciones ?: '—' }}</p>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0;">Acciones clinicas</h3>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
        @if($cita->consulta)
            @permiso('consultas.ver')
            <a href="{{ route('consultas.show', ['id' => $cita->consulta->id, 'back_to' => request()->fullUrl()]) }}" class="btn" style="background:#334155;">Ver consulta asociada</a>
            @endpermiso
        @else
            @permiso('consultas.crear')
            <a href="{{ route('citas.abrir_consulta', $cita->id) }}" class="btn" style="background:#1d4ed8;">Abrir consulta</a>
            @endpermiso
        @endif

        @permiso('citas.cancelar')
        <form method="POST" action="{{ route('citas.cancelar', $cita->id) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn" style="background:#b91c1c;">Cancelar cita</button>
        </form>
        @endpermiso
    </div>

    @permiso('citas.editar')
    <form method="POST" action="{{ route('citas.estado', $cita->id) }}" style="display:flex;gap:8px;align-items:end;flex-wrap:wrap;">
        @csrf
        @method('PATCH')
        <div>
            <label>Actualizar estado</label>
            <select name="estado_cita_id" required>
                @foreach(\App\Modulos\Citas\Models\EstadoCita::query()->orderBy('id')->get() as $estado)
                    <option value="{{ $estado->id }}" @selected((int) $cita->estado_cita_id === (int) $estado->id)>{{ $estado->nombre }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Guardar estado</button>
    </form>
    @endpermiso
</div>

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
.card p { margin:0 0 7px; }
label { display:block; font-size:.86rem; margin-bottom:4px; color:#334155; }
select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
@media (max-width: 920px) { .grid-2 { grid-template-columns:1fr; } }
</style>
@endpush
@endsection
