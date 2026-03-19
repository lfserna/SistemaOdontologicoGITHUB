@extends('layouts.app')

@section('title', 'Especialidades')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
        <div>
            <h1 style="margin:0 0 4px;">Especialidades</h1>
            <p class="muted" style="margin:0;">Catalogo clinico para consultas, citas y configuracion asistencial.</p>
        </div>
        @permiso('especialidades.crear')
        <a href="{{ route('especialidades.create') }}" class="btn">+ Nueva especialidad</a>
        @endpermiso
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <form id="filtros-especialidades" method="GET" action="{{ route('especialidades.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por nombre o descripcion..." style="flex:1 1 260px;">
        <select name="estado" style="min-width:180px;">
            <option value="">Todas</option>
            <option value="activas" @selected($estado === 'activas')>Activas</option>
            <option value="inactivas" @selected($estado === 'inactivas')>Inactivas</option>
        </select>
        <a class="btn" href="{{ route('especialidades.index') }}" style="background:#64748b;">Limpiar</a>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($especialidades as $especialidad)
                <tr>
                    <td>{{ $especialidad->nombre }}</td>
                    <td>{{ $especialidad->descripcion ?: '—' }}</td>
                    <td>
                        @if($especialidad->activo)
                            <span class="pill pill-ok">Activa</span>
                        @else
                            <span class="pill">Inactiva</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('especialidades.editar')
                            <a href="{{ route('especialidades.edit', $especialidad->id) }}" class="btn" style="padding:6px 10px;background:#0f766e;">Editar</a>
                            @endpermiso
                            @permiso('especialidades.eliminar')
                            <form method="POST" action="{{ route('especialidades.change_state', $especialidad->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="activo" value="{{ $especialidad->activo ? 0 : 1 }}">
                                <button class="btn" type="submit" style="padding:6px 10px;background:#64748b;">{{ $especialidad->activo ? 'Inactivar' : 'Activar' }}</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#94a3b8;">No hay especialidades registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $especialidades->links() }}</div>
</div>

@push('styles')
<style>
input, select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
.tabla { width:100%; border-collapse:collapse; font-size:.93rem; }
.tabla th, .tabla td { text-align:left; padding:10px; border-bottom:1px solid #e5edf6; }
.tabla thead th { background:#f8fafc; border-bottom:2px solid #d7e1ee; }
.pill { display:inline-flex; padding:.2rem .55rem; border-radius:999px; font-size:.8rem; background:#f1f5f9; color:#64748b; }
.pill-ok { background:#dcfce7; color:#166534; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filtros-especialidades');
    if (!form) {
        return;
    }

    const textInput = form.querySelector('input[name="q"]');
    const estadoInput = form.querySelector('select[name="estado"]');
    let debounceTimer = null;

    estadoInput?.addEventListener('change', function () {
        form.requestSubmit();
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