@extends('layouts.app')

@section('title', 'Doctores')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
        <div>
            <h1 style="margin:0 0 4px;">Doctores</h1>
            <p class="muted" style="margin:0;">Directorio clinico con asignacion de usuarios y especialidades.</p>
        </div>
        @permiso('doctores.crear')
        <a href="{{ route('doctores.create') }}" class="btn">+ Nuevo doctor</a>
        @endpermiso
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <form id="filtros-doctores" method="GET" action="{{ route('doctores.index') }}" class="grid-filtros">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por nombre, usuario, email o registro...">
        <select name="especialidad_id">
            <option value="">Todas las especialidades</option>
            @foreach($especialidadesFiltro as $especialidad)
                <option value="{{ $especialidad->id }}" @selected((string) $especialidadId === (string) $especialidad->id)>{{ $especialidad->nombre }}</option>
            @endforeach
        </select>
        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="activos" @selected($estado === 'activos')>Activos</option>
            <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
        </select>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a class="btn" href="{{ route('doctores.index') }}" style="background:#64748b;">Limpiar</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Contacto</th>
                    <th>Registro</th>
                    <th>Especialidades</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctores as $doctor)
                <tr>
                    <td>{{ $doctor->nombre_mostrar }}</td>
                    <td>
                        <div>{{ $doctor->usuario?->email ?: 'Sin email' }}</div>
                        <div class="muted" style="font-size:.8rem;">{{ $doctor->usuario?->telefono ?: 'Sin telefono' }}</div>
                    </td>
                    <td>{{ $doctor->registro_profesional ?: '—' }}</td>
                    <td>
                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                            @forelse($doctor->especialidades as $especialidad)
                                <span class="pill">{{ $especialidad->nombre }}</span>
                            @empty
                                <span class="muted">Sin especialidades</span>
                            @endforelse
                        </div>
                    </td>
                    <td>
                        @if($doctor->activo)
                            <span class="pill pill-ok">Activo</span>
                        @else
                            <span class="pill">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('doctores.editar')
                            <a href="{{ route('doctores.edit', $doctor->id) }}" class="btn" style="padding:6px 10px;background:#0f766e;">Editar</a>
                            @endpermiso
                            @permiso('doctores.eliminar')
                            <form method="POST" action="{{ route('doctores.change_state', $doctor->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="activo" value="{{ $doctor->activo ? 0 : 1 }}">
                                <button class="btn" type="submit" style="padding:6px 10px;background:#64748b;">{{ $doctor->activo ? 'Inactivar' : 'Activar' }}</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#94a3b8;">No hay doctores registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $doctores->links() }}</div>
</div>

@push('styles')
<style>
.grid-filtros { display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap:8px; }
.grid-filtros input, .grid-filtros select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
.tabla { width:100%; border-collapse:collapse; font-size:.93rem; }
.tabla th, .tabla td { text-align:left; padding:10px; border-bottom:1px solid #e5edf6; vertical-align:top; }
.tabla thead th { background:#f8fafc; border-bottom:2px solid #d7e1ee; }
.pill { display:inline-flex; padding:.2rem .55rem; border-radius:999px; font-size:.78rem; background:#e2e8f0; color:#1e293b; }
.pill-ok { background:#dcfce7; color:#166534; }
@media (max-width: 1000px) { .grid-filtros { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 700px) { .grid-filtros { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filtros-doctores');
    if (!form) {
        return;
    }

    const textInput = form.querySelector('input[name="q"]');
    const autoInputs = form.querySelectorAll('select[name="especialidad_id"], select[name="estado"]');
    let debounceTimer = null;

    autoInputs.forEach((input) => {
        input.addEventListener('change', function () {
            form.requestSubmit();
        });
    });

    textInput?.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            form.requestSubmit();
        }, 350);
    });
});
</script>
@endpush
@endsection