@extends('layouts.app')

@section('title', 'Catálogo de diagnósticos')

@section('content')
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Catálogo de diagnósticos</h1>
        <p class="muted" style="margin:0;">Plantillas predefinidas y reutilizables para agilizar el registro en consulta. No son registros clínicos de pacientes.</p>
    </div>
    <a href="{{ route('diagnosticos.index') }}" class="btn btn-secondary">Ver diagnósticos clínicos</a>
</div>

{{-- FILTROS --}}
<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('diagnosticos.catalogo.index') }}" id="dx-cat-filtros-form" class="ui-grid ui-grid-2">
        <div class="ui-field">
            <label>Estado</label>
            <select name="activo" id="dx-cat-filtro-activo">
                <option value="">Todos</option>
                <option value="1" @selected($filtros['activo'] === '1')>Activos</option>
                <option value="0" @selected($filtros['activo'] === '0')>Inactivos</option>
            </select>
        </div>
        <div class="ui-field">
            <label>Buscar</label>
            <input type="text" name="q" id="dx-cat-filtro-q" value="{{ $filtros['q'] }}" placeholder="Código, nombre o descripción...">
        </div>
    </form>
</div>

{{-- CREAR NUEVO --}}
@permiso('diagnosticos.catalogo.crear')
<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0; margin-bottom:4px;">Nuevo diagnóstico de catálogo</h3>
    <p class="muted" style="margin:0 0 12px 0; font-size:0.85rem;">El código se genera automáticamente (formato DX-001, DX-002…).</p>
    <form method="POST" action="{{ route('diagnosticos.catalogo.store') }}" class="ui-grid ui-grid-2">
        @csrf
        <div class="ui-field">
            <label>Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Nombre del diagnóstico" required>
        </div>
        <div class="ui-field ui-col-full">
            <label>Descripción</label>
            <textarea name="descripcion" rows="2" placeholder="Descripción opcional...">{{ old('descripcion') }}</textarea>
        </div>
        <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
            <button class="btn" type="submit">Guardar diagnóstico</button>
        </div>
    </form>
</div>
@endpermiso

{{-- LISTADO --}}
<div class="card">
    <h3 style="margin-top:0;">Diagnósticos registrados</h3>
    @if($catalogo->isEmpty())
        <p class="muted">No hay diagnósticos de catálogo registrados.</p>
    @else
    <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:780px;">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th style="min-width:130px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($catalogo as $item)
                {{-- Fila visual --}}
                <tr class="dxcat-view-row" id="dxcat-view-{{ $item->id }}">
                    <td><strong>{{ $item->codigo }}</strong></td>
                    <td>{{ $item->nombre }}</td>
                    <td style="max-width:380px;">{{ $item->descripcion ?: '—' }}</td>
                    <td>
                        @if($item->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-muted">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('diagnosticos.catalogo.editar')
                            <button type="button" class="btn btn-secondary btn-sm js-dxcat-enter-edit" data-dxcat-id="{{ $item->id }}">Editar</button>
                            @endpermiso
                            @permiso('diagnosticos.catalogo.eliminar')
                            <form method="POST" action="{{ route('diagnosticos.catalogo.toggle_activo', $item->id) }}">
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
                @permiso('diagnosticos.catalogo.editar')
                <tr class="dxcat-edit-row" id="dxcat-edit-{{ $item->id }}" style="display:none;">
                    <td style="background:var(--card-background,#f8f9fb);"><strong>{{ $item->codigo }}</strong><br><span class="muted" style="font-size:0.75rem;">(código fijo)</span></td>
                    <td colspan="3" style="background:var(--card-background,#f8f9fb);">
                        <form method="POST" action="{{ route('diagnosticos.catalogo.update', $item->id) }}" class="ui-grid ui-grid-2" style="gap:8px; padding:6px 0;">
                            @csrf @method('PUT')
                            <input type="hidden" name="codigo" value="{{ $item->codigo }}">
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Nombre *</label>
                                <input type="text" name="nombre" value="{{ $item->nombre }}" required>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Descripción</label>
                                <textarea name="descripcion" rows="2">{{ $item->descripcion }}</textarea>
                            </div>
                            <div class="form-actions-row ui-col-full" style="justify-content:flex-start; padding-top:2px;">
                                <button class="btn btn-sm" type="submit">Guardar cambios</button>
                                <button type="button" class="btn btn-light btn-sm js-dxcat-cancel-edit" data-dxcat-id="{{ $item->id }}">Cancelar</button>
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
    const form = document.getElementById('dx-cat-filtros-form');
    const qInput = document.getElementById('dx-cat-filtro-q');
    let timer = null;
    document.getElementById('dx-cat-filtro-activo')?.addEventListener('change', () => form?.submit());
    qInput?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form?.submit(), 350);
    });

    document.querySelectorAll('.js-dxcat-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => dxcatEnterEdit(btn.dataset.dxcatId));
    });
    document.querySelectorAll('.js-dxcat-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => dxcatCancelEdit(btn.dataset.dxcatId));
    });
});

function dxcatEnterEdit(id) {
    document.querySelectorAll('.dxcat-edit-row').forEach(r => r.style.display = 'none');
    document.querySelectorAll('.dxcat-view-row').forEach(r => r.style.display = '');
    const v = document.getElementById('dxcat-view-' + id);
    const e = document.getElementById('dxcat-edit-' + id);
    if (v) v.style.display = 'none';
    if (e) e.style.display = '';
}

function dxcatCancelEdit(id) {
    const v = document.getElementById('dxcat-view-' + id);
    const e = document.getElementById('dxcat-edit-' + id);
    if (e) e.style.display = 'none';
    if (v) v.style.display = '';
}
</script>
@endsection
