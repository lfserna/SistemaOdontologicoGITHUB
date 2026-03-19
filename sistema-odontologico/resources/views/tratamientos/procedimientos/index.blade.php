@extends('layouts.app')

@section('title', 'Procedimientos realizados')

@section('content')
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Procedimientos realizados</h1>
        <p class="muted" style="margin:0;">Historial de ejecución clínica real por consulta y paciente. Registra aquí lo que efectivamente se realizó en cada sesión.</p>
    </div>
    @algunoPermiso(['planes_tratamiento.ver'])
    <a href="{{ route('tratamientos.planes.index') }}" class="btn btn-secondary">Ir a planes de tratamiento</a>
    @endalgunoPermiso
</div>

{{-- FILTROS --}}
<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('tratamientos.procedimientos.index') }}" id="proc-filtros-form" class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Consulta</label>
            <select name="consulta_id" id="proc-filtro-consulta">
                <option value="">Todas</option>
                @foreach($consultas as $consulta)
                    <option value="{{ $consulta->id }}" @selected($filtros['consulta_id'] === (int) $consulta->id)>
                        #{{ $consulta->id }} &middot; {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: 'Sin fecha' }} &middot; {{ $consulta->paciente?->nombre_completo ?? 'Sin paciente' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Fecha</label>
            <input type="date" name="fecha" id="proc-filtro-fecha" value="{{ $filtros['fecha'] }}">
        </div>
        <div class="ui-field">
            <label>Paciente</label>
            <input type="text" name="paciente_q" id="proc-filtro-paciente" value="{{ $filtros['paciente_q'] }}" placeholder="Nombre o apellido...">
        </div>
    </form>
</div>

{{-- LISTADO --}}
<div class="card">
    <h3 style="margin-top:0;">Listado de procedimientos</h3>
    @if($procedimientos->isEmpty())
        <p class="muted">No hay procedimientos registrados con los filtros seleccionados.</p>
    @else
    <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:1020px;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Consulta</th>
                    <th>Paciente</th>
                    <th>Descripción</th>
                    <th>Doctor</th>
                    <th>Pieza</th>
                    <th>Precio</th>
                    <th>Cant.</th>
                    <th>Detalle plan</th>
                    <th style="min-width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($procedimientos as $proc)
                {{-- Fila visual --}}
                <tr class="proc-view-row" id="proc-view-{{ $proc->id }}">
                    <td>{{ optional($proc->fecha)->format('d/m/Y') ?: '—' }}</td>
                    <td>#{{ $proc->consulta_id }}</td>
                    <td>{{ $proc->paciente?->nombre_completo ?? '—' }}</td>
                    <td style="max-width:220px;">{{ $proc->descripcion_procedimiento }}</td>
                    <td>{{ $proc->doctor?->nombre_mostrar ?? '—' }}</td>
                    <td>{{ $proc->piezaDental?->codigo ?? '—' }}</td>
                    <td>{{ number_format((float)$proc->precio_aplicado, 2) }}</td>
                    <td>{{ number_format((float)$proc->cantidad, 2) }}</td>
                    <td>{{ $proc->plan_tratamiento_detalle_id ? '#'.$proc->plan_tratamiento_detalle_id : '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('procedimientos_realizados.editar')
                            <button type="button" class="btn btn-secondary btn-sm js-proc-enter-edit" data-proc-id="{{ $proc->id }}">Editar</button>
                            @endpermiso
                            @permiso('procedimientos_realizados.eliminar')
                            <form method="POST" action="{{ route('tratamientos.procedimientos.destroy', $proc->id) }}" onsubmit="return confirm('Eliminar procedimiento?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                {{-- Fila edición inline --}}
                @permiso('procedimientos_realizados.editar')
                <tr class="proc-edit-row" id="proc-edit-{{ $proc->id }}" style="display:none;">
                    <td style="background:var(--card-background,#f8f9fb);">{{ optional($proc->fecha)->format('d/m/Y') }}</td>
                    <td style="background:var(--card-background,#f8f9fb);">#{{ $proc->consulta_id }}</td>
                    <td style="background:var(--card-background,#f8f9fb);">{{ $proc->paciente?->nombre_completo ?? '—' }}</td>
                    <td colspan="6" style="background:var(--card-background,#f8f9fb);">
                        <form method="POST" action="{{ route('tratamientos.procedimientos.update', $proc->id) }}" class="ui-grid ui-grid-3" style="gap:8px; padding:6px 0;">
                            @csrf @method('PUT')
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Fecha *</label>
                                <input type="date" name="fecha" value="{{ optional($proc->fecha)->format('Y-m-d') }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Precio aplicado *</label>
                                <input type="number" step="0.01" min="0" name="precio_aplicado" value="{{ $proc->precio_aplicado }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Cantidad *</label>
                                <input type="number" step="0.01" min="0.01" name="cantidad" value="{{ $proc->cantidad }}" required>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Descripción *</label>
                                <textarea name="descripcion_procedimiento" rows="2" required>{{ $proc->descripcion_procedimiento }}</textarea>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Observaciones</label>
                                <textarea name="observaciones" rows="2">{{ $proc->observaciones }}</textarea>
                            </div>
                            <div class="form-actions-row ui-col-full" style="justify-content:flex-start; padding-top:2px;">
                                <button class="btn btn-sm" type="submit">Guardar cambios</button>
                                <button type="button" class="btn btn-light btn-sm js-proc-cancel-edit" data-proc-id="{{ $proc->id }}">Cancelar</button>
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
    <div style="margin-top:10px;">{{ $procedimientos->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('proc-filtros-form');
    const pacienteInput = document.getElementById('proc-filtro-paciente');
    let timer = null;

    ['proc-filtro-consulta', 'proc-filtro-fecha'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => form?.submit());
    });
    pacienteInput?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => form?.submit(), 350);
    });

    document.querySelectorAll('.js-proc-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => procEnterEdit(btn.dataset.procId));
    });
    document.querySelectorAll('.js-proc-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => procCancelEdit(btn.dataset.procId));
    });
});

function procEnterEdit(id) {
    document.querySelectorAll('.proc-edit-row').forEach(r => r.style.display = 'none');
    document.querySelectorAll('.proc-view-row').forEach(r => r.style.display = '');
    const v = document.getElementById('proc-view-' + id);
    const e = document.getElementById('proc-edit-' + id);
    if (v) v.style.display = 'none';
    if (e) e.style.display = '';
}

function procCancelEdit(id) {
    const v = document.getElementById('proc-view-' + id);
    const e = document.getElementById('proc-edit-' + id);
    if (e) e.style.display = 'none';
    if (v) v.style.display = '';
}
</script>
@endsection
