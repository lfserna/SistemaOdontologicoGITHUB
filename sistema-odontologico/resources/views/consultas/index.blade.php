@extends('layouts.app')

@section('title', 'Consultas')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:center;">
        <div>
            <h1 style="margin:0 0 4px;">Consultas</h1>
            <p class="muted" style="margin:0;">Registro de atenciones clinicas y evoluciones por paciente.</p>
        </div>
        @permiso('consultas.crear')
        <a href="{{ route('consultas.create') }}" class="btn">+ Nueva consulta</a>
        @endpermiso
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <form id="filtros-consultas" method="GET" action="{{ route('consultas.index') }}" class="grid-filtros">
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

        <div style="display:flex;gap:8px;align-items:center;">
            <span class="muted" style="font-size:.8rem;">Filtro automatico</span>
            <a class="btn" href="{{ route('consultas.index') }}" style="background:#64748b;">Limpiar</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Sucursal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultas as $consulta)
                    <tr>
                        <td>{{ optional($consulta->fecha_consulta)->format('d/m/Y') }}</td>
                        <td>{{ $consulta->paciente?->nombre_completo }}</td>
                        <td>{{ $consulta->doctor?->nombre_mostrar }}</td>
                        <td>{{ $consulta->especialidad?->nombre }}</td>
                        <td>{{ $consulta->sucursal?->nombre ?? '—' }}</td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="{{ route('consultas.show', ['id' => $consulta->id, 'back_to' => request()->fullUrl()]) }}" class="btn" style="padding:6px 10px;">Ver</a>
                                @permiso('consultas.editar')
                                <a href="{{ route('consultas.edit', ['id' => $consulta->id, 'back_to' => request()->fullUrl()]) }}" class="btn" style="padding:6px 10px;background:#0f766e;">Editar</a>
                                @endpermiso
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:#94a3b8;">No hay consultas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $consultas->links() }}</div>
</div>

@push('styles')
<style>
.grid-filtros { display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap:8px; }
.grid-filtros input, .grid-filtros select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
.tabla { width:100%; border-collapse:collapse; font-size:.93rem; }
.tabla th, .tabla td { text-align:left; padding:10px; border-bottom:1px solid #e5edf6; }
.tabla thead th { background:#f8fafc; border-bottom:2px solid #d7e1ee; }
@media (max-width: 900px) { .grid-filtros { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filtros-consultas');
    if (!form) {
        return;
    }

    const inputsAuto = form.querySelectorAll('input[type="date"], select');
    const pacienteInput = form.querySelector('input[name="paciente_q"]');
    let debounce = null;

    const submitForm = () => form.requestSubmit();

    inputsAuto.forEach((input) => {
        input.addEventListener('change', submitForm);
    });

    if (pacienteInput) {
        pacienteInput.addEventListener('input', function () {
            clearTimeout(debounce);
            debounce = setTimeout(submitForm, 400);
        });
    }
});
</script>
@endpush
@endsection
