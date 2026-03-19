@extends('layouts.app')

@section('title', 'Plan de tratamiento #{{ $plan->id }}')

@section('content')

{{-- CABECERA --}}
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Plan de tratamiento <span class="muted">#{{ $plan->id }}</span></h1>
        <p class="muted" style="margin:0;">
            Paciente: <strong>{{ $plan->paciente?->nombre_completo ?? '—' }}</strong>
            &nbsp;&middot;&nbsp; Consulta: <strong>#{{ $plan->consulta_id }}</strong>
            &nbsp;&middot;&nbsp; Estado: <strong>{{ ucfirst(str_replace('_', ' ', $plan->estado)) }}</strong>
        </p>
    </div>
    <a href="{{ route('tratamientos.planes.index', ['consulta_id' => $plan->consulta_id]) }}" class="btn btn-secondary">Volver a planes</a>
</div>

{{-- ══════════════════════════════════════════
     BLOQUE 1 · INFORMACIÓN DEL PLAN
     ══════════════════════════════════════════ --}}
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
        <div>
            <h3 style="margin:0;">Información del plan</h3>
            <p class="muted" style="margin:4px 0 0; font-size:0.83rem;">Cabecera general del plan. Modifica estado, descuento u observaciones cuando sea necesario.</p>
        </div>
        <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
            <div style="text-align:right;">
                <div class="muted" style="font-size:0.78rem;">Subtotal</div>
                <div style="font-weight:600; font-size:1.05rem;">{{ number_format((float)$plan->subtotal, 2) }}</div>
            </div>
            <div style="text-align:right;">
                <div class="muted" style="font-size:0.78rem;">Descuento</div>
                <div style="font-weight:600; font-size:1.05rem;">{{ number_format((float)$plan->descuento, 2) }}</div>
            </div>
            <div style="text-align:right;">
                <div class="muted" style="font-size:0.78rem;">Total</div>
                <div style="font-weight:700; font-size:1.15rem;">{{ number_format((float)$plan->total, 2) }}</div>
            </div>
        </div>
    </div>

    @algunoPermiso(['planes_tratamiento.editar','planes_tratamiento.aprobar','planes_tratamiento.cancelar'])
    <form method="POST" action="{{ route('tratamientos.planes.estado.update', $plan->id) }}" class="ui-grid ui-grid-3">
        @csrf @method('PATCH')
        <div class="ui-field">
            <label>Estado del plan</label>
            <select name="estado">
                @foreach($estadosPlan as $estado)
                    <option value="{{ $estado }}" @selected($plan->estado === $estado)>{{ ucfirst(str_replace('_', ' ', $estado)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Descuento</label>
            <input type="number" step="0.01" min="0" name="descuento" value="{{ $plan->descuento }}">
        </div>
        <div class="ui-field ui-col-full">
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2">{{ $plan->observaciones }}</textarea>
        </div>
        <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
            <button class="btn" type="submit">Actualizar plan</button>
        </div>
    </form>
    @endalgunoPermiso
</div>

{{-- ══════════════════════════════════════════
     BLOQUE 2 · DETALLE DEL PLAN
     ══════════════════════════════════════════ --}}
<div class="card" style="margin-bottom:12px;">
    <div style="margin-bottom:10px;">
        <h3 style="margin:0;">Detalle del plan</h3>
        <p class="muted" style="margin:4px 0 0; font-size:0.83rem;">Lista de tratamientos propuestos para este paciente. Puedes agregar detalles desde el catálogo o manualmente.</p>
    </div>

    {{-- Tabla de detalles --}}
    @if($plan->detalles->isEmpty())
        <p class="muted" style="margin-bottom:12px;">No hay detalles agregados al plan todavía.</p>
    @else
    <div style="overflow:auto; margin-bottom:12px;">
        <table class="table" style="width:100%; min-width:1100px;">
            <thead>
                <tr>
                    <th>Origen</th>
                    <th>Descripción</th>
                    <th>Pieza</th>
                    <th>Superficie</th>
                    <th>Cant.</th>
                    <th>P. Unit.</th>
                    <th>Subtotal</th>
                    <th>Estado</th>
                    <th>Prior.</th>
                    <th style="min-width:120px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plan->detalles as $detalle)
                {{-- Fila visual --}}
                <tr class="det-view-row" id="det-view-{{ $detalle->id }}">
                    <td>
                        @if($detalle->tratamientoCatalogo)
                            <span style="font-size:0.8rem; font-weight:500;">{{ $detalle->tratamientoCatalogo->codigo }}</span>
                        @else
                            <span class="muted" style="font-size:0.8rem;">Manual</span>
                        @endif
                    </td>
                    <td style="max-width:220px;">{{ $detalle->descripcion_personalizada }}</td>
                    <td>{{ $detalle->piezaDental?->codigo ?? '—' }}</td>
                    <td>{{ $detalle->superficieDental?->codigo ?? '—' }}</td>
                    <td>{{ number_format((float)$detalle->cantidad, 2) }}</td>
                    <td>{{ number_format((float)$detalle->precio_unitario, 2) }}</td>
                    <td><strong>{{ number_format((float)$detalle->subtotal, 2) }}</strong></td>
                    <td>{{ ucfirst($detalle->estado) }}</td>
                    <td>{{ $detalle->prioridad }}</td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('planes_tratamiento.detalle.editar')
                            <button type="button" class="btn btn-secondary btn-sm js-det-enter-edit" data-det-id="{{ $detalle->id }}">Editar</button>
                            @endpermiso
                            @permiso('planes_tratamiento.detalle.eliminar')
                            <form method="POST" action="{{ route('tratamientos.planes.detalles.destroy', [$plan->id, $detalle->id]) }}" onsubmit="return confirm('Eliminar este detalle?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                {{-- Fila edición inline --}}
                @permiso('planes_tratamiento.detalle.editar')
                <tr class="det-edit-row" id="det-edit-{{ $detalle->id }}" style="display:none;">
                    <td style="background:var(--card-background,#f8f9fb);">
                        @if($detalle->tratamientoCatalogo)
                            <span style="font-size:0.78rem;">{{ $detalle->tratamientoCatalogo->codigo }}</span>
                        @else
                            <span class="muted" style="font-size:0.78rem;">Manual</span>
                        @endif
                    </td>
                    <td colspan="8" style="background:var(--card-background,#f8f9fb);">
                        <form method="POST" action="{{ route('tratamientos.planes.detalles.update', [$plan->id, $detalle->id]) }}" class="ui-grid ui-grid-4" style="gap:8px; padding:6px 0;">
                            @csrf @method('PUT')
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Descripción *</label>
                                <textarea name="descripcion_personalizada" rows="2" required>{{ $detalle->descripcion_personalizada }}</textarea>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Cantidad *</label>
                                <input type="number" step="0.01" min="0.01" name="cantidad" value="{{ $detalle->cantidad }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Precio unitario *</label>
                                <input type="number" step="0.01" min="0" name="precio_unitario" value="{{ $detalle->precio_unitario }}" required>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Estado</label>
                                <select name="estado">
                                    @foreach($estadosDetalle as $estado)
                                        <option value="{{ $estado }}" @selected($detalle->estado === $estado)>{{ ucfirst($estado) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Prioridad</label>
                                <input type="number" min="1" max="5" name="prioridad" value="{{ $detalle->prioridad }}">
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Pieza dental</label>
                                <select name="pieza_dental_id">
                                    <option value="">No aplica</option>
                                    @foreach($piezasDentales as $pieza)
                                        <option value="{{ $pieza->id }}" @selected((int)$detalle->pieza_dental_id===(int)$pieza->id)>{{ $pieza->codigo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Superficie dental</label>
                                <select name="superficie_dental_id">
                                    <option value="">No aplica</option>
                                    @foreach($superficiesDentales as $superficie)
                                        <option value="{{ $superficie->id }}" @selected((int)$detalle->superficie_dental_id===(int)$superficie->id)>{{ $superficie->codigo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ui-field ui-col-full">
                                <label style="font-size:0.78rem; margin-bottom:3px;">Observaciones</label>
                                <textarea name="observaciones" rows="2">{{ $detalle->observaciones }}</textarea>
                            </div>
                            <div class="form-actions-row ui-col-full" style="justify-content:flex-start; padding-top:2px;">
                                <button class="btn btn-sm" type="submit">Guardar cambios</button>
                                <button type="button" class="btn btn-light btn-sm js-det-cancel-edit" data-det-id="{{ $detalle->id }}">Cancelar</button>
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

    {{-- Formulario agregar detalle --}}
    @permiso('planes_tratamiento.detalle.agregar')
    <details id="detalle-agregar-details" style="border-top:1px solid var(--border-color,#e5e7eb); padding-top:12px;">
        <summary style="cursor:pointer; font-weight:600; font-size:0.95rem; user-select:none; list-style:none; display:flex; align-items:center; gap:8px;">
            <span id="detalle-toggle-icon" style="font-size:1.1rem;">+</span>
            <span id="detalle-toggle-label">Agregar detalle al plan</span>
        </summary>
        <p class="muted" style="margin:6px 0 12px; font-size:0.83rem;">
            Selecciona un tratamiento del catálogo para precargar los datos; o déjalo vacío para ingresar un detalle manual.
            Si modificas cualquier campo tras seleccionar del catálogo, el botón cambia a "Guardar nuevo detalle".
        </p>
        <form method="POST" action="{{ route('tratamientos.planes.detalles.store', $plan->id) }}" class="ui-grid ui-grid-3" id="detalle-add-form">
            @csrf
            <input type="hidden" name="modo" id="detalle-modo" value="catalogo">

            <div class="ui-field ui-col-full" id="detalle-catalogo-wrap">
                <label>Tratamiento del catálogo</label>
                <select name="tratamiento_catalogo_id" id="detalle-catalogo-id">
                    <option value="">Seleccionar del catálogo (opcional)...</option>
                    @foreach($catalogoTratamientos as $item)
                        <option
                            value="{{ $item->id }}"
                            data-nombre="{{ $item->nombre }}"
                            data-precio="{{ $item->precio_base }}"
                            data-requiere-pieza="{{ $item->requiere_pieza_dental ? '1' : '0' }}"
                            data-requiere-superficie="{{ $item->requiere_superficie_dental ? '1' : '0' }}"
                        >
                            {{ $item->codigo }} &middot; {{ $item->nombre }} &middot; {{ number_format((float)$item->precio_base, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="ui-field ui-col-full">
                <label>Descripción *</label>
                <textarea name="descripcion_personalizada" id="detalle-descripcion" rows="2" required></textarea>
            </div>
            <div class="ui-field">
                <label>Cantidad *</label>
                <input type="number" step="0.01" min="0.01" name="cantidad" id="detalle-cantidad" value="1" required>
            </div>
            <div class="ui-field">
                <label>Precio unitario *</label>
                <input type="number" step="0.01" min="0" name="precio_unitario" id="detalle-precio" value="0.00" required>
            </div>
            <div class="ui-field">
                <label>Estado</label>
                <select name="estado">
                    @foreach($estadosDetalle as $estado)
                        <option value="{{ $estado }}">{{ ucfirst($estado) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Pieza dental</label>
                <select name="pieza_dental_id" id="detalle-pieza">
                    <option value="">No aplica</option>
                    @foreach($piezasDentales as $pieza)
                        <option value="{{ $pieza->id }}">{{ $pieza->codigo }} &middot; {{ $pieza->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Superficie dental</label>
                <select name="superficie_dental_id" id="detalle-superficie">
                    <option value="">No aplica</option>
                    @foreach($superficiesDentales as $superficie)
                        <option value="{{ $superficie->id }}">{{ $superficie->codigo }} &middot; {{ $superficie->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Prioridad</label>
                <input type="number" min="1" max="5" name="prioridad" value="3">
            </div>
            <div class="ui-field ui-col-full">
                <label>Observaciones</label>
                <textarea name="observaciones" rows="2"></textarea>
            </div>
            <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
                <button class="btn" type="submit" id="detalle-submit-btn">Guardar detalle</button>
                <button type="button" class="btn btn-light" id="detalle-clear-btn">Limpiar</button>
            </div>
        </form>
    </details>
    @endpermiso
</div>

{{-- ══════════════════════════════════════════
     BLOQUE 3 · PROCEDIMIENTOS REALIZADOS
     ══════════════════════════════════════════ --}}
<div class="card" style="margin-bottom:12px;">
    <div style="margin-bottom:10px;">
        <h3 style="margin:0;">Procedimientos realizados</h3>
        <p class="muted" style="margin:4px 0 0; font-size:0.83rem;">
            Lo que realmente se ejecutó en consulta. Puedes vincular un procedimiento a un detalle del plan, o registrarlo de forma independiente.
            <em>No es obligatorio registrar procedimientos al crear el plan.</em>
        </p>
    </div>

    {{-- Tabla procedimientos --}}
    @if($procedimientos->isEmpty())
        <p class="muted" style="margin-bottom:12px;">No hay procedimientos registrados para este plan.</p>
    @else
    <div style="overflow:auto; margin-bottom:12px;">
        <table class="table" style="width:100%; min-width:960px;">
            <thead>
                <tr>
                    <th>Fecha</th>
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
                            <form method="POST" action="{{ route('tratamientos.procedimientos.destroy', $proc->id) }}" onsubmit="return confirm('Eliminar este procedimiento?');">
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

    {{-- Registrar nuevo procedimiento --}}
    @permiso('procedimientos_realizados.crear')
    <details id="proc-agregar-details" style="border-top:1px solid var(--border-color,#e5e7eb); padding-top:12px;">
        <summary style="cursor:pointer; font-weight:600; font-size:0.95rem; user-select:none; list-style:none; display:flex; align-items:center; gap:8px;">
            <span>+</span>
            <span>Registrar procedimiento realizado</span>
        </summary>
        <p class="muted" style="margin:6px 0 12px; font-size:0.83rem;">Registra lo que realmente se ejecutó. Puedes vincularlo a un detalle del plan o dejarlo independiente.</p>
        <form method="POST" action="{{ route('tratamientos.procedimientos.store') }}" class="ui-grid ui-grid-3">
            @csrf
            <input type="hidden" name="consulta_id" value="{{ $plan->consulta_id }}">
            <input type="hidden" name="paciente_id" value="{{ $plan->paciente_id }}">
            <input type="hidden" name="doctor_id" value="{{ $plan->doctor_id }}">

            <div class="ui-field">
                <label>Detalle del plan (opcional)</label>
                <select name="plan_tratamiento_detalle_id" id="proc-detalle-id">
                    <option value="">Sin vincular a detalle</option>
                    @foreach($plan->detalles as $det)
                        <option value="{{ $det->id }}" data-descripcion="{{ $det->descripcion_personalizada }}" data-precio="{{ $det->precio_unitario }}" data-pieza="{{ $det->pieza_dental_id }}">
                            #{{ $det->id }} &middot; {{ Str::limit($det->descripcion_personalizada, 50) }} &middot; {{ ucfirst($det->estado) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Tratamiento catálogo</label>
                <select name="tratamiento_catalogo_id">
                    <option value="">No aplica</option>
                    @foreach($catalogoTratamientos as $item)
                        <option value="{{ $item->id }}">{{ $item->codigo }} &middot; {{ $item->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Fecha *</label>
                <input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="ui-field ui-col-full">
                <label>Descripción *</label>
                <textarea name="descripcion_procedimiento" id="proc-descripcion" rows="2" required></textarea>
            </div>
            <div class="ui-field">
                <label>Pieza dental</label>
                <select name="pieza_dental_id" id="proc-pieza-id">
                    <option value="">No aplica</option>
                    @foreach($piezasDentales as $pieza)
                        <option value="{{ $pieza->id }}">{{ $pieza->codigo }} &middot; {{ $pieza->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="ui-field">
                <label>Precio aplicado *</label>
                <input type="number" step="0.01" min="0" name="precio_aplicado" id="proc-precio" value="0.00" required>
            </div>
            <div class="ui-field">
                <label>Cantidad *</label>
                <input type="number" step="0.01" min="0.01" name="cantidad" value="1" required>
            </div>
            <div class="ui-field ui-col-full">
                <label>Observaciones</label>
                <textarea name="observaciones" rows="2"></textarea>
            </div>
            <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
                <button class="btn" type="submit">Registrar realizado</button>
            </div>
        </form>
    </details>
    @endpermiso
</div>

@push('styles')
<style>
details > summary::-webkit-details-marker { display: none; }
details[open] > summary #detalle-toggle-icon { content: '−'; }
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ─── Agregar detalle: precargar y cambiar texto botón ───────────────────
    const catalogoSel   = document.getElementById('detalle-catalogo-id');
    const descripEl     = document.getElementById('detalle-descripcion');
    const precioEl      = document.getElementById('detalle-precio');
    const piezaEl       = document.getElementById('detalle-pieza');
    const superficieEl  = document.getElementById('detalle-superficie');
    const submitBtn     = document.getElementById('detalle-submit-btn');
    const clearBtn      = document.getElementById('detalle-clear-btn');
    const modoInput     = document.getElementById('detalle-modo');

    // valores originales cargados desde catálogo
    let originalDescripcion = '';
    let originalPrecio      = '';
    let fromCatalogo        = false;

    const checkModificado = () => {
        if (!fromCatalogo) return;
        const desc    = descripEl?.value || '';
        const precio  = precioEl?.value || '';
        const changed = (desc !== originalDescripcion) || (precio !== originalPrecio);
        if (submitBtn) submitBtn.textContent = changed ? 'Guardar nuevo detalle' : 'Guardar detalle';
        if (modoInput) modoInput.value       = changed ? 'manual' : 'catalogo';
    };

    catalogoSel?.addEventListener('change', () => {
        const opt = catalogoSel.selectedOptions?.[0];
        if (!opt || !opt.value) {
            fromCatalogo = false;
            if (submitBtn) submitBtn.textContent = 'Guardar detalle';
            if (modoInput) modoInput.value = 'manual';
            return;
        }
        fromCatalogo = true;
        originalDescripcion = opt.dataset.nombre || '';
        originalPrecio      = opt.dataset.precio  || '0.00';

        if (descripEl) descripEl.value = originalDescripcion;
        if (precioEl)  precioEl.value  = originalPrecio;
        if (piezaEl)   piezaEl.required   = opt.dataset.requierePieza    === '1';
        if (superficieEl) superficieEl.required = opt.dataset.requiereSuperficie === '1';
        if (submitBtn) submitBtn.textContent = 'Guardar detalle';
        if (modoInput) modoInput.value = 'catalogo';
    });

    descripEl?.addEventListener('input', checkModificado);
    precioEl?.addEventListener('input', checkModificado);

    clearBtn?.addEventListener('click', () => {
        document.getElementById('detalle-add-form')?.reset();
        fromCatalogo = false;
        originalDescripcion = '';
        originalPrecio = '';
        if (submitBtn) submitBtn.textContent = 'Guardar detalle';
        if (modoInput) modoInput.value = 'manual';
    });

    // ─── Sync procedimiento desde detalle del plan ─────────────────────────
    const procDetalleSelect = document.getElementById('proc-detalle-id');
    const procDescEl        = document.getElementById('proc-descripcion');
    const procPrecioEl      = document.getElementById('proc-precio');
    const procPiezaEl       = document.getElementById('proc-pieza-id');

    procDetalleSelect?.addEventListener('change', function () {
        const opt = procDetalleSelect.selectedOptions?.[0];
        if (!opt || !opt.value) return;
        if (procDescEl  && !procDescEl.value.trim())  procDescEl.value  = opt.dataset.descripcion || '';
        if (procPrecioEl && opt.dataset.precio)        procPrecioEl.value = opt.dataset.precio;
        if (procPiezaEl  && opt.dataset.pieza)         procPiezaEl.value  = opt.dataset.pieza;
    });

    // ─── Toggle details icon ────────────────────────────────────────────────
    const detDetails = document.getElementById('detalle-agregar-details');
    const iconEl     = document.getElementById('detalle-toggle-icon');
    detDetails?.addEventListener('toggle', () => {
        if (iconEl) iconEl.textContent = detDetails.open ? '−' : '+';
    });

    document.querySelectorAll('.js-det-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => detEnterEdit(btn.dataset.detId));
    });
    document.querySelectorAll('.js-det-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => detCancelEdit(btn.dataset.detId));
    });
    document.querySelectorAll('.js-proc-enter-edit').forEach(btn => {
        btn.addEventListener('click', () => procEnterEdit(btn.dataset.procId));
    });
    document.querySelectorAll('.js-proc-cancel-edit').forEach(btn => {
        btn.addEventListener('click', () => procCancelEdit(btn.dataset.procId));
    });
});

// ─── Inline edit: detalle plan ──────────────────────────────────────────────
function detEnterEdit(id) {
    document.querySelectorAll('.det-edit-row').forEach(r => r.style.display = 'none');
    document.querySelectorAll('.det-view-row').forEach(r => r.style.display = '');
    const v = document.getElementById('det-view-' + id);
    const e = document.getElementById('det-edit-' + id);
    if (v) v.style.display = 'none';
    if (e) e.style.display = '';
}
function detCancelEdit(id) {
    const v = document.getElementById('det-view-' + id);
    const e = document.getElementById('det-edit-' + id);
    if (e) e.style.display = 'none';
    if (v) v.style.display = '';
}

// ─── Inline edit: procedimientos ────────────────────────────────────────────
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
