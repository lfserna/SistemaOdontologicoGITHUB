@extends('layouts.app')

@section('title', 'Citas')

@section('content')
@include('citas._nav', ['active' => 'listado'])

<div class="card" style="margin-bottom:12px;">
    <form id="filtros-citas" method="GET" action="{{ route('citas.listado') }}" class="grid-filtros">
        <input type="date" name="fecha" value="{{ $filtros['fecha'] }}">
        <input type="text" name="paciente_q" value="{{ $filtros['paciente_q'] }}" placeholder="Paciente o codigo...">

        <select name="doctor_id">
            <option value="">Todos los doctores</option>
            @foreach($doctores as $doctor)
                <option value="{{ $doctor->id }}" @selected((string) $filtros['doctor_id'] === (string) $doctor->id)>{{ $doctor->nombre_mostrar }}</option>
            @endforeach
        </select>

        <select name="especialidad_id">
            <option value="">Todas las especialidades</option>
            @foreach($especialidades as $especialidad)
                <option value="{{ $especialidad->id }}" @selected((string) $filtros['especialidad_id'] === (string) $especialidad->id)>{{ $especialidad->nombre }}</option>
            @endforeach
        </select>

        <select name="estado_cita_id">
            <option value="">Todos los estados</option>
            @foreach($estados as $estado)
                <option value="{{ $estado->id }}" @selected((string) $filtros['estado_cita_id'] === (string) $estado->id)>{{ $estado->nombre }}</option>
            @endforeach
        </select>

        <select name="sucursal_id">
            <option value="">Todas las sucursales</option>
            @foreach($sucursales as $sucursal)
                <option value="{{ $sucursal->id }}" @selected((string) $filtros['sucursal_id'] === (string) $sucursal->id)>{{ $sucursal->nombre }}</option>
            @endforeach
        </select>

        <div style="display:flex;gap:8px;align-items:center;">
            <a class="btn" href="{{ route('citas.listado') }}" style="background:#64748b;">Limpiar</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ optional($cita->fecha)->format('d/m/Y') }}</td>
                        <td>
                            {{ optional($cita->hora_inicio)->format('H:i') }} - {{ optional($cita->hora_fin)->format('H:i') }}
                            <div class="muted" style="font-size:.78rem;">{{ $cita->duracion_minutos_calculada ? $cita->duracion_minutos_calculada.' min' : 'Duracion no definida' }}</div>
                        </td>
                        <td>{{ $cita->paciente?->nombre_completo }}</td>
                        <td>{{ $cita->doctor?->nombre_mostrar }}</td>
                        <td>{{ $cita->especialidad?->nombre }}</td>
                        <td>
                            <span class="pill">
                                {{ $cita->estado?->nombre ?? 'Sin estado' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="{{ route('citas.show', $cita->id) }}" class="btn btn-xs">Ver</a>
                                @permiso('citas.editar')
                                <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-xs" style="background:#0f766e;">Editar</a>
                                @endpermiso
                                @if(! $cita->consulta)
                                @permiso('consultas.crear')
                                <a href="{{ route('citas.abrir_consulta', $cita->id) }}" class="btn btn-xs" style="background:#1d4ed8;">Abrir consulta</a>
                                @endpermiso
                                @else
                                @permiso('consultas.ver')
                                <a href="{{ route('consultas.show', ['id' => $cita->consulta->id, 'back_to' => request()->fullUrl()]) }}" class="btn btn-xs" style="background:#334155;">Ver consulta</a>
                                @endpermiso
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;color:#94a3b8;">No hay citas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $citas->links() }}</div>
</div>

@push('styles')
<style>
.grid-filtros { display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:8px; }
.grid-filtros input, .grid-filtros select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
.tabla { width:100%; border-collapse:collapse; font-size:.93rem; }
.tabla th, .tabla td { text-align:left; padding:10px; border-bottom:1px solid #e5edf6; }
.tabla thead th { background:#f8fafc; border-bottom:2px solid #d7e1ee; }
.pill { display:inline-flex; padding:.2rem .55rem; border-radius:999px; font-size:.78rem; background:#e2e8f0; color:#1e293b; }
.btn-xs { padding:6px 10px; }
@media (max-width: 1100px) { .grid-filtros { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) { .grid-filtros { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filtros-citas');
    if (!form) {
        return;
    }

    const camposCambioInmediato = form.querySelectorAll('input[type="date"], select');
    camposCambioInmediato.forEach((campo) => {
        campo.addEventListener('change', function () {
            form.requestSubmit();
        });
    });

    const pacienteInput = form.querySelector('input[name="paciente_q"]');
    if (!pacienteInput) {
        return;
    }

    let debounceTimer = null;
    pacienteInput.addEventListener('input', function () {
        if (debounceTimer) {
            window.clearTimeout(debounceTimer);
        }

        debounceTimer = window.setTimeout(function () {
            form.requestSubmit();
        }, 350);
    });
});
</script>
@endpush
@endsection
