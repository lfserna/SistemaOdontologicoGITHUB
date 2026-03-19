@extends('layouts.app')

@section('title', 'Catálogo de tratamientos')

@section('content')
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Catálogo de tratamientos</h1>
        <p class="muted" style="margin:0;">Lista maestra de procedimientos reutilizables. Sirven como plantillas al crear planes de tratamiento.</p>
    </div>
    @algunoPermiso(['planes_tratamiento.ver'])
    <a href="{{ route('tratamientos.planes.index') }}" class="btn btn-secondary">Ir a planes de tratamiento</a>
    @endalgunoPermiso
</div>

{{-- FILTROS --}}
<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('tratamientos.catalogo.index') }}" id="tcat-filtros-form" class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Especialidad</label>
            <select name="especialidad_id" id="tcat-filtro-especialidad">
                <option value="">Todas</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected($filtros['especialidad_id'] === (int) $especialidad->id)>{{ $especialidad->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Estado</label>
            <select name="activo" id="tcat-filtro-activo">
                <option value="">Todos</option>
                <option value="1" @selected($filtros['activo'] === '1')>Activos</option>
                <option value="0" @selected($filtros['activo'] === '0')>Inactivos</option>
            </select>
        </div>
        <div class="ui-field">
            <label>Buscar</label>
            <input type="text" name="q" id="tcat-filtro-q" value="{{ $filtros['q'] }}" placeholder="Código, nombre o descripción...">
        </div>
    </form>
</div>

{{-- NUEVO TRATAMIENTO --}}
@permiso('tratamientos.crear')
<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0; margin-bottom:4px;">Nuevo tratamiento de catálogo</h3>
    <p class="muted" style="margin:0 0 12px 0; font-size:0.85rem;">El código se genera automáticamente (TRAT-001, TRAT-002…).</p>
    <form method="POST" action="{{ route('tratamientos.catalogo.store') }}" class="ui-grid ui-grid-3">
        @csrf
        <div class="ui-field">
            <label>Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required>
        </div>
        <div class="ui-field">
            <label>Especialidad</label>
            <select name="especialidad_id">
                <option value="">General</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected(old('especialidad_id') == $especialidad->id)>{{ $especialidad->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Precio base *</label>
            <input type="number" step="0.01" min="0" name="precio_base" value="{{ old('precio_base', '0.00') }}" required>
        </div>
        <div class="ui-field">
            <label>Duración (min) *</label>
            <input type="number" min="1" max="960" name="duracion_estimada_min" value="{{ old('duracion_estimada_min', 30) }}" required>
        </div>
        <div class="ui-field">
            <label style="display:inline-flex;gap:8px;align-items:center;"><input type="checkbox" name="requiere_pieza_dental" value="1" @checked(old('requiere_pieza_dental'))> Requiere pieza dental</label>
            <label style="display:inline-flex;gap:8px;align-items:center;"><input type="checkbox" name="requiere_superficie_dental" value="1" @checked(old('requiere_superficie_dental'))> Requiere superficie</label>
        </div>
        <div class="ui-field ui-col-full">
            <label>Descripción</label>
            <textarea name="descripcion" rows="2">{{ old('descripcion') }}</textarea>
        </div>
        <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
            <button class="btn" type="submit">Guardar tratamiento</button>
        </div>
    </form>
</div>
@endpermiso

{{-- LISTADO --}}
<div class="card">
    <h3 style="margin-top:0;">Tratamientos registrados</h3>
    @if($catalogo->isEmpty())
        <p class="muted">No hay tratamientos de catálogo registrados.</p>
    @else
    <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:1080px;">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Precio base</th>
                    <th>Duración</th>
                    <th>Requisitos</th>
                    <th>Estado</th>
                    <th style="min-width:130px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($catalogo as $item)
                {{-- Fila visual --}}
                <tr class="tcat-view-row" id="tcat-view-{{ $item->id }}">
                    <td><strong>{{ $item->codigo }}</strong></td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->especialidad?->nombre ?? 'General' }}</td>
                    <td>{{ number_format((float) $item->precio_base, 2) }}</td>
                    <td>{{ $item->duracion_estimada_min }} min</td>
                    <td>
                        @if($item->requiere_pieza_dental) <span style="font-size:0.82rem;">Pieza</span> @endif
                        @if($item->requiere_pieza_dental && $item->requiere_superficie_dental) <span class="muted">&nbsp;/&nbsp;</span> @endif
                        @if($item->requiere_superficie_dental) <span style="font-size:0.82rem;">Superficie</span> @endif
                        @if(!$item->requiere_pieza_dental && !$item->requiere_superficie_dental) <span class="muted">—</span> @endif
                    </td>
                    <td>
                        @if($item->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-muted">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('tratamientos.editar')
                            <button type="button" class="btn btn-secondary btn-sm js-tcat-enter-edit" data-tcat-id="{{ $item->id }}">Editar</button>
                            @endpermiso
                            @permiso('tratamientos.eliminar')
                            <form method="POST" action="{{ route('tratamientos.catalogo.toggle_activo', $item->id) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $item->activo ? 'btn-warning' : 'btn-secondary' }}" type="submit">
                                    {{ $item->activo ? 'Inactivar' : 'Activar' }}
                                </button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                {{-- Fila edición inline --}}
                @permiso('tratamientos.editar')
                <tr class="tcat-edit-row" id="tcat-edit-{{ $item->id }}" style="display:none;">
                    <td style="background:var(--card-background,#f8f9fb);"><strong>{{ $item->codigo }}</strong></td>
                    <td colspan="6" style="background:var(--card-background,#f8f9fb);">
                        <form method="POST" action="{{ route('tratamientos.catalogo.update', $item->id) }}" class="ui-grid ui-grid-4" style="gap:8px; padding:6px 0;">
                            @csrf @method('PUT')
                            <input type="hidden" name="codigo" value="{{ $item->codigo }}">
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Nombre *</label>
                                <input type="text" name="nombre" value="{{ $item->nombre }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Especialidad</label>
                                <select name="especialidad_id">
                                    <option value="">General</option>
                                    @foreach($especialidades as $esp)
                                        <option value="{{ $esp->id }}" @selected((int)$item->especialidad_id === (int)$esp->id)>{{ $esp->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Precio base *</label>
                                <input type="number" step="0.01" min="0" name="precio_base" value="{{ $item->precio_base }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Duración (min) *</label>
                                <input type="number" min="1" max="960" name="duracion_estimada_min" value="{{ $item->duracion_estimada_min }}" required>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Descripción</label>
                                <textarea name="descripcion" rows="2">{{ $item->descripcion }}</textarea>
                            </div>
                            <div class="ui-field ui-col-full" style="display:flex;gap:20px;flex-wrap:wrap;align-items:center;">
                                <label style="display:inline-flex;gap:8px;align-items:center;font-size:0.85rem;"><input type="checkbox" name="requiere_pieza_dental" value="1" @checked($item->requiere_pieza_dental)> Requiere pieza dental</label>
                                <label style="display:inline-flex;gap:8px;align-items:center;font-size:0.85rem;"><input type="checkbox" name="requiere_superficie_dental" value="1" @checked($item->requiere_superficie_dental)> Requiere superficie dental</label>
                            </div>
                            <div class="form-actions-row ui-col-full" style="justify-content:flex-start; padding-top:2px;">
                                <button class="btn btn-sm" type="submit">Guardar cambios</button>
                                <button type="button" class="btn btn-light btn-sm js-tcat-cancel-edit" data-tcat-id="{{ $item->id }}">Cancelar</button>
                            </div>
                        </form>
                    </td>
                    <td style="background:var(--card-background,#f8f9fb);"></td>
                </tr>
                @endpermiso
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    <div style="margin-top:10px;">{{ $catalogo->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('tcat-filtros-form');
    const qInput = document.getElementById('tcat-filtro-q');
    let timer = null;
    ['tcat-filtro-especialidad','tcat-filtro-activo'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => form?.submit());
    });
    qInput?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form?.submit(), 350);
    });

    document.querySelectorAll('.js-tcat-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => tcatEnterEdit(btn.dataset.tcatId));
    });
    document.querySelectorAll('.js-tcat-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => tcatCancelEdit(btn.dataset.tcatId));
    });
});

function tcatEnterEdit(id) {
    document.querySelectorAll('.tcat-edit-row').forEach(r => r.style.display = 'none');
    document.querySelectorAll('.tcat-view-row').forEach(r => r.style.display = '');
    const v = document.getElementById('tcat-view-' + id);
    const e = document.getElementById('tcat-edit-' + id);
    if (v) v.style.display = 'none';
    if (e) e.style.display = '';
}

function tcatCancelEdit(id) {
    const v = document.getElementById('tcat-view-' + id);
    const e = document.getElementById('tcat-edit-' + id);
    if (e) e.style.display = 'none';
    if (v) v.style.display = '';
}
</script>
@endsection
