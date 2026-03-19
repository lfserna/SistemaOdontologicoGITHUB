@extends('layouts.app')

@section('title', 'Diagnósticos clínicos')

@section('content')
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Diagnósticos clínicos</h1>
        <p>Registros de diagnóstico vinculados a consultas de pacientes.</p>
    </div>
    @algunoPermiso(['diagnosticos.catalogo.ver','diagnosticos.catalogo.crear'])
    <a href="{{ route('diagnosticos.catalogo.index') }}" class="btn btn-secondary">Catálogo de diagnósticos</a>
    @endalgunoPermiso
</div>

{{-- FILTROS --}}
<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('diagnosticos.index') }}" id="diagnosticos-filtros-form" class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Consulta</label>
            <select name="consulta_id" id="dx-filtro-consulta">
                <option value="">Todas las consultas</option>
                @foreach($consultas as $consulta)
                    <option value="{{ $consulta->id }}" @selected($filtros['consulta_id'] === (int) $consulta->id)>
                        #{{ $consulta->id }} &middot; {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: 'Sin fecha' }} &middot; {{ $consulta->paciente?->nombre_completo ?? 'Sin paciente' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Tipo</label>
            <select name="tipo" id="dx-filtro-tipo">
                <option value="">Todos</option>
                @foreach($tiposDiagnostico as $tipo)
                    <option value="{{ $tipo }}" @selected($filtros['tipo'] === $tipo)>{{ ucfirst($tipo) }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Paciente</label>
            <input type="text" name="paciente_q" id="dx-filtro-paciente" value="{{ $filtros['paciente_q'] }}" placeholder="Nombre o apellido...">
        </div>
    </form>
</div>

{{-- REGISTRAR NUEVO DIAGNÓSTICO --}}
@permiso('diagnosticos.crear')
<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0; margin-bottom:4px;">Registrar diagnóstico</h3>
    <p class="muted" style="margin:0 0 12px 0; font-size:0.85rem;">Vincula el diagnóstico a una consulta activa. El catálogo es opcional: puedes escribir la descripción libremente.</p>
    <form method="POST" action="{{ route('diagnosticos.store') }}" class="ui-grid ui-grid-3" id="diagnostico-create-form">
        @csrf
        <div class="ui-field">
            <label>Consulta *</label>
            <select name="consulta_id" id="diagnostico-consulta" required>
                <option value="">Seleccionar consulta...</option>
                @foreach($consultas as $consulta)
                    <option value="{{ $consulta->id }}" data-paciente-id="{{ $consulta->paciente_id }}"
                        @selected(($consultaSeleccionada?->id ?? old('consulta_id')) == $consulta->id)>
                        #{{ $consulta->id }} &middot; {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: 'Sin fecha' }} &middot; {{ $consulta->paciente?->nombre_completo ?? 'Sin paciente' }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="paciente_id" id="diagnostico-paciente-id" value="{{ (int) ($consultaSeleccionada?->paciente_id ?? old('paciente_id', 0)) }}">
        </div>
        <div class="ui-field">
            <label>Catálogo diagnóstico</label>
            <select name="diagnostico_catalogo_id" id="diagnostico-catalogo">
                <option value="">Libre / manual</option>
                @foreach($catalogoDiagnosticos as $item)
                    <option value="{{ $item->id }}" data-nombre="{{ $item->nombre }}" @selected(old('diagnostico_catalogo_id') == $item->id)>
                        {{ $item->codigo }} &middot; {{ $item->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Tipo *</label>
            <select name="tipo" required>
                @foreach($tiposDiagnostico as $tipo)
                    <option value="{{ $tipo }}" @selected(old('tipo', 'presuntivo') === $tipo)>{{ ucfirst($tipo) }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Pieza dental</label>
            <select name="pieza_dental_id">
                <option value="">No aplica</option>
                @foreach($piezasDentales as $pieza)
                    <option value="{{ $pieza->id }}" @selected(old('pieza_dental_id') == $pieza->id)>{{ $pieza->codigo }} &middot; {{ $pieza->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field ui-col-full">
            <label>Descripción diagnóstica *</label>
            <textarea name="descripcion" id="diagnostico-descripcion" rows="2" required>{{ old('descripcion') }}</textarea>
        </div>
        <div class="ui-field ui-col-full">
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2">{{ old('observaciones') }}</textarea>
        </div>
        <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
            <button class="btn" type="submit">Guardar diagnóstico</button>
        </div>
    </form>
</div>
@endpermiso

{{-- LISTADO --}}
<div class="card">
    <h3 style="margin-top:0;">Listado de diagnósticos</h3>
    @if($diagnosticos->isEmpty())
        <p class="muted">No hay diagnósticos registrados con los filtros seleccionados.</p>
    @else
    <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:1060px;">
            <thead>
                <tr>
                    <th>Consulta</th>
                    <th>Paciente</th>
                    <th>Catálogo</th>
                    <th>Pieza</th>
                    <th>Tipo</th>
                    <th>Descripción</th>
                    <th>Observaciones</th>
                    <th style="min-width:130px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diagnosticos as $dx)
                {{-- Fila visual --}}
                <tr class="dx-view-row" id="dx-view-{{ $dx->id }}">
                    <td>#{{ $dx->consulta_id }}</td>
                    <td>{{ $dx->paciente?->nombre_completo ?? '—' }}</td>
                    <td>
                        @if($dx->diagnosticoCatalogo)
                            <span style="font-weight:500;">{{ $dx->diagnosticoCatalogo->codigo }}</span>
                            <span class="muted" style="font-size:0.82rem;">&nbsp;{{ $dx->diagnosticoCatalogo->nombre }}</span>
                        @else
                            <span class="muted">Libre</span>
                        @endif
                    </td>
                    <td>{{ $dx->piezaDental?->codigo ?? '—' }}</td>
                    <td>{{ ucfirst($dx->tipo) }}</td>
                    <td style="max-width:250px;">{{ $dx->descripcion }}</td>
                    <td style="max-width:200px;">{{ $dx->observaciones ?: '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('diagnosticos.editar')
                            <button type="button" class="btn btn-secondary btn-sm js-dx-enter-edit" data-dx-id="{{ $dx->id }}">Editar</button>
                            @endpermiso
                            @permiso('diagnosticos.eliminar')
                            <form method="POST" action="{{ route('diagnosticos.destroy', $dx->id) }}" onsubmit="return confirm('Eliminar diagnóstico?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                {{-- Fila edición inline --}}
                @permiso('diagnosticos.editar')
                <tr class="dx-edit-row" id="dx-edit-{{ $dx->id }}" style="display:none;">
                    <td style="background:var(--card-background,#f8f9fb);">#{{ $dx->consulta_id }}<br><span class="muted" style="font-size:0.8rem;">{{ $dx->paciente?->nombre_completo ?? '' }}</span></td>
                    <td colspan="6" style="background:var(--card-background,#f8f9fb);">
                        <form method="POST" action="{{ route('diagnosticos.update', $dx->id) }}" class="ui-grid ui-grid-4" style="gap:8px; padding:6px 0;">
                            @csrf @method('PUT')
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Catálogo</label>
                                <select name="diagnostico_catalogo_id" class="dx-edit-catalogo" data-dx="{{ $dx->id }}">
                                    <option value="">Libre / manual</option>
                                    @foreach($catalogoDiagnosticos as $item)
                                        <option value="{{ $item->id }}" data-nombre="{{ $item->nombre }}" @selected((int)$dx->diagnostico_catalogo_id === (int)$item->id)>
                                            {{ $item->codigo }} &middot; {{ $item->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Tipo *</label>
                                <select name="tipo" required>
                                    @foreach($tiposDiagnostico as $tipo)
                                        <option value="{{ $tipo }}" @selected($dx->tipo === $tipo)>{{ ucfirst($tipo) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Pieza dental</label>
                                <select name="pieza_dental_id">
                                    <option value="">No aplica</option>
                                    @foreach($piezasDentales as $pieza)
                                        <option value="{{ $pieza->id }}" @selected((int)$dx->pieza_dental_id === (int)$pieza->id)>{{ $pieza->codigo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Descripción *</label>
                                <textarea name="descripcion" rows="2" required class="dx-edit-descripcion" data-dx="{{ $dx->id }}">{{ $dx->descripcion }}</textarea>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Observaciones</label>
                                <textarea name="observaciones" rows="2">{{ $dx->observaciones }}</textarea>
                            </div>
                            <div class="form-actions-row ui-col-full" style="justify-content:flex-start; padding-top:2px;">
                                <button class="btn btn-sm" type="submit">Guardar cambios</button>
                                <button type="button" class="btn btn-light btn-sm js-dx-cancel-edit" data-dx-id="{{ $dx->id }}">Cancelar</button>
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
    <div style="margin-top:10px;">{{ $diagnosticos->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Filtros automáticos ---
    const filtrosForm = document.getElementById('diagnosticos-filtros-form');
    let typingTimer = null;
    document.getElementById('dx-filtro-consulta')?.addEventListener('change', () => filtrosForm?.submit());
    document.getElementById('dx-filtro-tipo')?.addEventListener('change', () => filtrosForm?.submit());
    document.getElementById('dx-filtro-paciente')?.addEventListener('input', function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => filtrosForm?.submit(), 350);
    });

    // --- Sync paciente desde consulta (crear) ---
    const consultaSelect = document.getElementById('diagnostico-consulta');
    const pacienteInput  = document.getElementById('diagnostico-paciente-id');
    const catalogoSelect = document.getElementById('diagnostico-catalogo');
    const descripInput   = document.getElementById('diagnostico-descripcion');

    consultaSelect?.addEventListener('change', () => {
        const opt = consultaSelect.selectedOptions?.[0];
        if (pacienteInput) pacienteInput.value = opt?.dataset.pacienteId || '';
    });
    catalogoSelect?.addEventListener('change', () => {
        const opt = catalogoSelect.selectedOptions?.[0];
        if (opt && descripInput && !descripInput.value.trim())
            descripInput.value = opt.dataset.nombre || '';
    });

    // --- Sync catálogo en edición ---
    document.querySelectorAll('.dx-edit-catalogo').forEach(sel => {
        sel.addEventListener('change', () => {
            const dxId = sel.dataset.dx;
            const opt = sel.selectedOptions?.[0];
            const descEl = document.querySelector(`.dx-edit-descripcion[data-dx="${dxId}"]`);
            if (opt && descEl && !descEl.value.trim())
                descEl.value = opt.dataset.nombre || '';
        });
    });

    document.querySelectorAll('.js-dx-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => dxEnterEdit(btn.dataset.dxId));
    });
    document.querySelectorAll('.js-dx-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => dxCancelEdit(btn.dataset.dxId));
    });
});

function dxEnterEdit(id) {
    document.querySelectorAll('.dx-edit-row').forEach(r => r.style.display = 'none');
    document.querySelectorAll('.dx-view-row').forEach(r => r.style.display = '');
    const v = document.getElementById('dx-view-' + id);
    const e = document.getElementById('dx-edit-' + id);
    if (v) v.style.display = 'none';
    if (e) e.style.display = '';
}

function dxCancelEdit(id) {
    const v = document.getElementById('dx-view-' + id);
    const e = document.getElementById('dx-edit-' + id);
    if (e) e.style.display = 'none';
    if (v) v.style.display = '';
}
</script>
@endsection
