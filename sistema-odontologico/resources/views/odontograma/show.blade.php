@extends('layouts.app')

@section('title', 'Odontograma clínico')

@section('content')
@php
    $esModoConsulta = $modo === 'consulta';
    $surfaceIds = $catalogoSuperficies->mapWithKeys(fn ($surface) => [$surface->codigo => (int) $surface->id])->all();
    $surfaceLabels = $catalogoSuperficies->mapWithKeys(fn ($surface) => [
        $surface->codigo => [
            'codigo' => $surface->codigo_mostrado ?? $surface->codigo,
            'nombre' => $surface->nombre_mostrado ?? $surface->nombre,
        ],
    ])->all();
    $storeUrl = $esModoConsulta && $canEdit ? route('odontograma.registros.store', $consulta->id) : null;

    $origen = (string) request()->query('origen', '');
    $consultaIdParam = (int) request()->query('consulta_id', 0);
    $backToParam = trim((string) request()->query('back_to', ''));
    $backTo = null;

    if ($backToParam !== '' && \Illuminate\Support\Str::startsWith($backToParam, url('/'))) {
        $backTo = $backToParam;
    }

    $consultaRetornoId = $esModoConsulta ? (int) ($consulta->id ?? 0) : $consultaIdParam;
    $consultaReturnParams = ['id' => $consultaRetornoId];
    if ($backTo) {
        $consultaReturnParams['back_to'] = $backTo;
    }
    $consultaReturnUrl = $consultaRetornoId > 0 ? route('consultas.show', $consultaReturnParams) : null;

    $mostrarVolverConsultaDesdeHistoria = !$esModoConsulta && $origen === 'consulta' && $consultaRetornoId > 0;
    $mostrarVolverRegistroConsulta = !$esModoConsulta && $origen === 'consulta_create';
    $registroReturnUrl = $mostrarVolverRegistroConsulta
        ? ($backTo ?: route('consultas.create', [
            'paciente_id' => $paciente->id,
            'historia_clinica_id' => $historiaClinica?->id,
        ]))
        : null;
    $planesConsultaUrl = $consultaRetornoId > 0 ? route('tratamientos.planes.index', ['consulta_id' => $consultaRetornoId]) : route('tratamientos.planes.index', ['paciente_q' => $paciente->nombre]);
    $diagnosticosConsultaUrl = $consultaRetornoId > 0 ? route('diagnosticos.index', ['consulta_id' => $consultaRetornoId]) : route('diagnosticos.index', ['paciente_q' => $paciente->nombre]);
    $procedimientosConsultaUrl = $consultaRetornoId > 0 ? route('tratamientos.procedimientos.index', ['consulta_id' => $consultaRetornoId]) : route('tratamientos.procedimientos.index', ['paciente_q' => $paciente->nombre]);
    $fechaHoy = now()->format('Y-m-d');
@endphp

<div class="odo-header card" style="margin-bottom:12px;">
    <div>
        <p class="odo-kicker">FASE 4 · Odontograma clínico</p>
        <h1 style="margin:0 0 6px;">Odontograma de {{ $paciente->nombre_completo }}</h1>
        <div class="odo-header-meta">
            <span><strong>Código:</strong> {{ $paciente->codigo_paciente }}</span>
            <span><strong>Edad:</strong> {{ $paciente->edad ?? '—' }}</span>
            <span><strong>Sexo:</strong> {{ $paciente->sexo?->nombre ?? '—' }}</span>
            <span><strong>Historia:</strong> {{ $historiaClinica?->numero_historia ?? '—' }}</span>
            <span><strong>Doctor:</strong> {{ $doctorActual?->nombre_mostrar ?? '—' }}</span>
            <span><strong>Consulta:</strong> {{ $consulta?->id ? '#'.$consulta->id : 'Vista histórica' }}</span>
            <span><strong>Fecha:</strong> {{ $consulta?->fecha_consulta?->format('d/m/Y H:i') ?? 'Historial acumulado' }}</span>
        </div>
    </div>
    <div class="odo-header-actions">
        @algunoPermiso(['diagnosticos.ver','seguridad.administrar'])
            <a href="{{ $diagnosticosConsultaUrl }}" class="btn" style="background:#0369a1;">Diagnosticos</a>
        @endalgunoPermiso
        @algunoPermiso(['planes_tratamiento.ver','planes_tratamiento.crear','seguridad.administrar'])
            <a href="{{ $planesConsultaUrl }}" class="btn" style="background:#7c3aed;">Plan tratamiento</a>
        @endalgunoPermiso
        @if($esModoConsulta)
            <a href="{{ $consultaReturnUrl ?? route('consultas.show', $consulta->id) }}" class="btn" style="background:#64748b;">Volver a consulta</a>
        @elseif($mostrarVolverConsultaDesdeHistoria && $consultaReturnUrl)
            <a href="{{ $consultaReturnUrl }}" class="btn" style="background:#64748b;">Volver a consulta</a>
        @elseif($mostrarVolverRegistroConsulta && $registroReturnUrl)
            <a href="{{ $registroReturnUrl }}" class="btn" style="background:#64748b;">Volver a registrar consulta</a>
        @else
            <a href="{{ route('historias_clinicas.show', $paciente->id) }}" class="btn" style="background:#64748b;">Volver a historia clínica</a>
        @endif
    </div>
</div>

<div class="odo-page-grid">
    <div class="odo-main-col">
        <div class="card" style="margin-bottom:12px;">
            <div class="odo-legend-head">
                <div>
                    <h3 style="margin:0 0 4px;">Vista odontológica interactiva</h3>
                    <p class="muted" style="margin:0;">Clic simple selecciona la pieza completa. Clic derecho selecciona/deselecciona superficies (puedes marcar varias).</p>
                </div>
                <div class="odo-mode-pill {{ $canEdit ? 'is-editable' : 'is-readonly' }}">{{ $canEdit ? 'Edición habilitada' : 'Solo lectura' }}</div>
            </div>

            @if(!$canEdit)
                <div class="odo-readonly-note">
                    @if($esModoConsulta)
                        Tu usuario no tiene permiso <strong>odontograma.editar</strong>. Solicita a un administrador que te asigne ese permiso para habilitar la edición.
                    @else
                        Estás viendo el odontograma desde <strong>Historia clínica</strong>, que es solo lectura. Para editar y seleccionar superficies, abre el odontograma desde la <strong>Consulta</strong> del paciente.
                    @endif
                </div>
            @endif

            <div class="odo-state-legend">
                @foreach($catalogoEstados as $estado)
                    <div class="odo-state-chip-preview" title="{{ $estado->nombre }}">
                        <span class="odo-state-dot" style="--state-color: {{ $estado->color_hex ?: '#64748b' }};"></span>
                        <span>{{ $estado->nombre }}</span>
                    </div>
                @endforeach
            </div>

            <div class="odo-readonly-note" style="margin-top:10px;background:#eef6ff;border-color:#bfdbfe;">
                <strong>Guía del flujo clínico:</strong>
                el <strong>odontograma</strong> es el mapa visual, el <strong>diagnóstico</strong> describe el problema,
                el <strong>plan de tratamiento</strong> define lo propuesto y el <strong>procedimiento realizado</strong> registra lo ejecutado.
            </div>
        </div>

        <div class="card">
            <div class="odo-board-toolbar">
                <div class="odo-mini-help">
                    <span class="odo-mini-step">1</span> Selecciona pieza
                    <span class="odo-mini-divider">·</span>
                    <span class="odo-mini-step">2</span> Define tipo y estado
                    <span class="odo-mini-divider">·</span>
                    <span class="odo-mini-step">3</span> Guarda el registro
                </div>
                <button type="button" class="btn" id="odontograma-clear-selection" style="background:#64748b;">Limpiar selección</button>
            </div>

            <div class="odo-scroll-wrap">
                <div class="odo-board">
                    <section class="odo-arch-card">
                        <div class="odo-arch-title">Dentición permanente · Arcada superior</div>
                        <div class="odo-arch-grid odo-arch-grid--permanent">
                            @foreach($piezasPorVista['permanente_superior'] as $pieza)
                                @include('odontograma.partials.tooth', ['pieza' => $pieza, 'surfaceIds' => $surfaceIds, 'surfaceLabels' => $surfaceLabels])
                            @endforeach
                        </div>
                    </section>

                    <section class="odo-arch-card">
                        <div class="odo-arch-title">Dentición permanente · Arcada inferior</div>
                        <div class="odo-arch-grid odo-arch-grid--permanent odo-arch-grid--lower">
                            @foreach($piezasPorVista['permanente_inferior'] as $pieza)
                                @include('odontograma.partials.tooth', ['pieza' => $pieza, 'surfaceIds' => $surfaceIds, 'surfaceLabels' => $surfaceLabels])
                            @endforeach
                        </div>
                    </section>

                    @if($piezasPorVista['mostrar_temporal'])
                        <section class="odo-arch-card odo-arch-card--temporal">
                            <div class="odo-arch-title">Dentición temporal · Arcada superior</div>
                            <div class="odo-arch-grid odo-arch-grid--temporal">
                                @foreach($piezasPorVista['temporal_superior'] as $pieza)
                                    @include('odontograma.partials.tooth', ['pieza' => $pieza, 'surfaceIds' => $surfaceIds, 'surfaceLabels' => $surfaceLabels])
                                @endforeach
                            </div>
                        </section>

                        <section class="odo-arch-card odo-arch-card--temporal">
                            <div class="odo-arch-title">Dentición temporal · Arcada inferior</div>
                            <div class="odo-arch-grid odo-arch-grid--temporal odo-arch-grid--lower">
                                @foreach($piezasPorVista['temporal_inferior'] as $pieza)
                                    @include('odontograma.partials.tooth', ['pieza' => $pieza, 'surfaceIds' => $surfaceIds, 'surfaceLabels' => $surfaceLabels])
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:12px;">
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
                <div>
                    <h3 style="margin:0 0 4px;">Historial por pieza</h3>
                    <p class="muted" style="margin:0;">Cronología odontológica del diente seleccionado con referencia clínica y profesional.</p>
                </div>
                <div class="odo-history-selected" id="odontograma-history-selected">Selecciona una pieza para ver su historial.</div>
            </div>
            <div id="odontograma-piece-history" class="odo-history-list"></div>
        </div>
    </div>

    <aside class="odo-side-col">
        <div class="card odo-side-panel">
            <div class="odo-side-section">
                <p class="odo-panel-label">Selección actual</p>
                <div class="odo-selection-box">
                    <div>
                        <div class="odo-selection-title" id="odontograma-selected-piece">Sin pieza seleccionada</div>
                        <div class="odo-selection-subtitle" id="odontograma-selected-mode">Haz clic en una pieza para comenzar.</div>
                    </div>
                </div>
                <div class="odo-surface-tags" id="odontograma-selected-surfaces"></div>
                <div id="odontograma-current-summary" class="odo-context-list" style="margin-top:10px;"></div>
            </div>

            <div class="odo-side-section">
                <p class="odo-panel-label">Historial clínico de esta pieza</p>
                <div class="odo-mini-block">
                    <div class="odo-mini-block-title">Historial odontograma</div>
                    <div id="odontograma-related-list" class="odo-related-list"></div>
                </div>
                <div class="odo-mini-block" style="margin-top:10px;">
                    <div class="odo-mini-block-title">Diagnósticos asociados</div>
                    <div id="odontograma-diagnosticos-list" class="odo-related-list"></div>
                </div>
                <div class="odo-mini-block" style="margin-top:10px;">
                    <div class="odo-mini-block-title">Tratamientos planeados</div>
                    <div id="odontograma-planes-list" class="odo-related-list"></div>
                </div>
                <div class="odo-mini-block" style="margin-top:10px;">
                    <div class="odo-mini-block-title">Procedimientos realizados</div>
                    <div id="odontograma-procedimientos-list" class="odo-related-list"></div>
                </div>
            </div>

            <div class="odo-side-section">
                <p class="odo-panel-label">Acciones clínicas rápidas</p>
                <div class="odo-action-links">
                    @if($canCreateDiagnostico)
                        <button type="button" class="btn" data-action-toggle="dx" style="background:#0369a1;">Nuevo diagnóstico</button>
                    @endif

                    @if($canAddPlanDetalle)
                        @if($planActivoConsulta)
                            <button type="button" class="btn" data-action-toggle="plan" style="background:#7c3aed;">Agregar al plan</button>
                        @else
                            <a href="{{ route('tratamientos.planes.index', ['consulta_id' => $consulta?->id]) }}" class="btn" style="background:#7c3aed;">Crear plan para consulta</a>
                        @endif
                    @endif

                    @if($canCreateProcedimiento)
                        <button type="button" class="btn" data-action-toggle="proc" style="background:#0f766e;">Registrar procedimiento</button>
                    @endif

                    @if($canEdit)
                        <button type="button" class="btn" data-action-toggle="odo" style="background:#1d4ed8;">Actualizar estado odontograma</button>
                    @endif
                </div>

                <div class="odo-action-links" style="margin-top:10px;">
                    @algunoPermiso(['diagnosticos.ver','seguridad.administrar'])
                        <a href="{{ $diagnosticosConsultaUrl }}" class="btn" style="background:#0b7285;">Ver diagnósticos</a>
                    @endalgunoPermiso
                    @algunoPermiso(['planes_tratamiento.ver','seguridad.administrar'])
                        <a href="{{ $planesConsultaUrl }}" class="btn" style="background:#6d28d9;">Ver planes</a>
                    @endalgunoPermiso
                    @algunoPermiso(['procedimientos_realizados.ver','seguridad.administrar'])
                        <a href="{{ $procedimientosConsultaUrl }}" class="btn" style="background:#0f766e;">Ver procedimientos</a>
                    @endalgunoPermiso
                </div>
            </div>

            @if($canEdit)
                <div class="odo-side-section odo-action-form" id="odo-form-odontograma">
                    <p class="odo-panel-label">Actualizar estado del odontograma</p>
                    <div class="odo-quick-actions" style="margin-bottom:10px;">
                        @foreach(['hallazgo' => 'Hallazgo', 'diagnostico' => 'Diagnóstico', 'planificado' => 'Planificado', 'realizado' => 'Realizado'] as $tipo => $label)
                            <button type="button" class="odo-quick-btn {{ $tipo === 'hallazgo' ? 'is-active' : '' }}" data-type="{{ $tipo }}">{{ $label }}</button>
                        @endforeach
                    </div>

                    <div class="odo-state-picker" id="odontograma-state-picker">
                        @foreach($catalogoEstados as $estado)
                            <button type="button" class="odo-state-choice" data-state-id="{{ $estado->id }}" data-state-name="{{ $estado->nombre }}" data-state-color="{{ $estado->color_hex ?: '#64748b' }}">
                                <span class="odo-state-dot" style="--state-color: {{ $estado->color_hex ?: '#64748b' }};"></span>
                                <span>{{ $estado->nombre }}</span>
                                <small>{{ ucfirst(str_replace('_', ' ', $estado->tipo)) }}</small>
                            </button>
                        @endforeach
                    </div>

                    <form id="odontograma-form" style="margin-top:10px;">
                        @csrf
                        <input type="hidden" name="pieza_dental_id" id="odontograma-piece-id">
                        <input type="hidden" name="selection_mode" id="odontograma-selection-mode" value="piece">
                        <input type="hidden" name="estado_odontograma_id" id="odontograma-state-id">
                        <input type="hidden" name="tipo_registro" id="odontograma-record-type" value="hallazgo">

                        <div class="odo-form-info-grid">
                            <div>
                                <label>Tipo de registro</label>
                                <div class="odo-static-field" id="odontograma-record-type-label">Hallazgo</div>
                            </div>
                            <div>
                                <label>Estado seleccionado</label>
                                <div class="odo-static-field" id="odontograma-state-label">Selecciona un estado</div>
                            </div>
                        </div>

                        <div style="margin-top:12px;">
                            <label for="odontograma-description">Descripción / observaciones</label>
                            <textarea id="odontograma-description" name="descripcion" rows="4" style="width:100%;"></textarea>
                        </div>

                        <div class="odo-form-actions">
                            <button type="submit" class="btn" id="odontograma-save-btn">Guardar registro</button>
                            <button type="button" class="btn" id="odontograma-clean-form" style="background:#64748b;">Limpiar panel</button>
                        </div>
                    </form>
                </div>
            @endif

            @if($canCreateDiagnostico && $consulta)
                <div class="odo-side-section odo-action-form is-collapsed" id="odo-form-dx">
                    <p class="odo-panel-label">Nuevo diagnóstico desde odontograma</p>
                    <form method="POST" action="{{ route('diagnosticos.store') }}" id="odontograma-dx-form">
                        @csrf
                        <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">
                        <input type="hidden" name="paciente_id" value="{{ $paciente->id }}">
                        <input type="hidden" name="pieza_dental_id" id="odontograma-dx-piece-id">

                        <label for="odontograma-dx-catalogo">Diagnóstico del catálogo</label>
                        <select id="odontograma-dx-catalogo" name="diagnostico_catalogo_id" style="width:100%;margin-top:4px;">
                            <option value="">Diagnóstico manual</option>
                            @foreach($catalogoDiagnosticos as $item)
                                <option value="{{ $item->id }}">{{ $item->codigo }} · {{ $item->nombre }}</option>
                            @endforeach
                        </select>

                        <div class="odo-form-info-grid" style="margin-top:10px;">
                            <div>
                                <label for="odontograma-dx-tipo">Tipo</label>
                                <select id="odontograma-dx-tipo" name="tipo" style="width:100%;margin-top:4px;">
                                    <option value="presuntivo">Presuntivo</option>
                                    <option value="definitivo">Definitivo</option>
                                </select>
                            </div>
                            <div>
                                <label>Superficie seleccionada</label>
                                <div class="odo-static-field" id="odontograma-dx-superficie-contexto">Pieza completa</div>
                            </div>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-dx-descripcion">Descripción</label>
                            <textarea id="odontograma-dx-descripcion" name="descripcion" rows="3" style="width:100%;"></textarea>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-dx-observaciones">Observaciones</label>
                            <textarea id="odontograma-dx-observaciones" name="observaciones" rows="2" style="width:100%;"></textarea>
                        </div>

                        <div class="odo-form-actions">
                            <button type="submit" class="btn" style="background:#0369a1;">Guardar diagnóstico</button>
                        </div>
                    </form>
                </div>
            @endif

            @if($canAddPlanDetalle && $consulta && $planActivoConsulta)
                <div class="odo-side-section odo-action-form is-collapsed" id="odo-form-plan">
                    <p class="odo-panel-label">Agregar detalle al plan activo #{{ $planActivoConsulta->id }}</p>
                    <form method="POST" action="{{ route('tratamientos.planes.detalles.store', $planActivoConsulta->id) }}" id="odontograma-plan-form">
                        @csrf
                        <input type="hidden" name="modo" value="catalogo">
                        <input type="hidden" name="pieza_dental_id" id="odontograma-plan-piece-id">
                        <input type="hidden" name="superficie_dental_id" id="odontograma-plan-superficie-id">

                        <label for="odontograma-plan-tratamiento">Tratamiento</label>
                        <select id="odontograma-plan-tratamiento" name="tratamiento_catalogo_id" required style="width:100%;margin-top:4px;">
                            <option value="">Selecciona tratamiento</option>
                            @foreach($catalogoTratamientos as $item)
                                <option value="{{ $item->id }}">{{ $item->codigo }} · {{ $item->nombre }}</option>
                            @endforeach
                        </select>

                        <div class="odo-form-info-grid" style="margin-top:10px;">
                            <div>
                                <label for="odontograma-plan-cantidad">Cantidad</label>
                                <input type="number" step="0.01" min="0.01" id="odontograma-plan-cantidad" name="cantidad" value="1" required style="width:100%;margin-top:4px;">
                            </div>
                            <div>
                                <label for="odontograma-plan-precio">Precio unitario</label>
                                <input type="number" step="0.01" min="0" id="odontograma-plan-precio" name="precio_unitario" value="0" style="width:100%;margin-top:4px;">
                            </div>
                        </div>

                        <div class="odo-form-info-grid" style="margin-top:10px;">
                            <div>
                                <label for="odontograma-plan-estado">Estado</label>
                                <select id="odontograma-plan-estado" name="estado" style="width:100%;margin-top:4px;">
                                    <option value="pendiente">Pendiente</option>
                                    <option value="aprobado">Aprobado</option>
                                    <option value="realizado">Realizado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                            </div>
                            <div>
                                <label for="odontograma-plan-prioridad">Prioridad</label>
                                <input type="number" min="1" max="5" id="odontograma-plan-prioridad" name="prioridad" value="3" style="width:100%;margin-top:4px;">
                            </div>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-plan-descripcion">Descripción</label>
                            <textarea id="odontograma-plan-descripcion" name="descripcion_personalizada" rows="3" style="width:100%;"></textarea>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-plan-observaciones">Observaciones</label>
                            <textarea id="odontograma-plan-observaciones" name="observaciones" rows="2" style="width:100%;"></textarea>
                        </div>

                        <div class="odo-form-actions">
                            <button type="submit" class="btn" style="background:#7c3aed;">Guardar detalle</button>
                        </div>
                    </form>
                </div>
            @endif

            @if($canCreateProcedimiento && $consulta)
                <div class="odo-side-section odo-action-form is-collapsed" id="odo-form-proc">
                    <p class="odo-panel-label">Registrar procedimiento realizado</p>
                    <form method="POST" action="{{ route('tratamientos.procedimientos.store') }}" id="odontograma-proc-form">
                        @csrf
                        <input type="hidden" name="consulta_id" value="{{ $consulta->id }}">
                        <input type="hidden" name="paciente_id" value="{{ $paciente->id }}">
                        <input type="hidden" name="doctor_id" value="{{ $consulta->doctor_id }}">
                        <input type="hidden" name="pieza_dental_id" id="odontograma-proc-piece-id">

                        <div class="odo-form-info-grid">
                            <div>
                                <label for="odontograma-proc-fecha">Fecha</label>
                                <input type="date" id="odontograma-proc-fecha" name="fecha" value="{{ $fechaHoy }}" required style="width:100%;margin-top:4px;">
                            </div>
                            <div>
                                <label for="odontograma-proc-plan-detalle">Detalle del plan (opcional)</label>
                                <select id="odontograma-proc-plan-detalle" name="plan_tratamiento_detalle_id" style="width:100%;margin-top:4px;">
                                    <option value="">Sin vincular</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-proc-tratamiento">Tratamiento del catálogo (opcional)</label>
                            <select id="odontograma-proc-tratamiento" name="tratamiento_catalogo_id" style="width:100%;margin-top:4px;">
                                <option value="">No especificado</option>
                                @foreach($catalogoTratamientos as $item)
                                    <option value="{{ $item->id }}">{{ $item->codigo }} · {{ $item->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-proc-descripcion">Descripción del procedimiento</label>
                            <textarea id="odontograma-proc-descripcion" name="descripcion_procedimiento" rows="3" required style="width:100%;"></textarea>
                        </div>

                        <div class="odo-form-info-grid" style="margin-top:10px;">
                            <div>
                                <label for="odontograma-proc-precio">Precio aplicado</label>
                                <input type="number" step="0.01" min="0" id="odontograma-proc-precio" name="precio_aplicado" value="0" required style="width:100%;margin-top:4px;">
                            </div>
                            <div>
                                <label for="odontograma-proc-cantidad">Cantidad</label>
                                <input type="number" step="0.01" min="0.01" id="odontograma-proc-cantidad" name="cantidad" value="1" required style="width:100%;margin-top:4px;">
                            </div>
                        </div>

                        <div style="margin-top:10px;">
                            <label for="odontograma-proc-observaciones">Observaciones</label>
                            <textarea id="odontograma-proc-observaciones" name="observaciones" rows="2" style="width:100%;"></textarea>
                        </div>

                        <div class="odo-form-actions">
                            <button type="submit" class="btn" style="background:#0f766e;">Guardar procedimiento</button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="odo-side-section">
                <p class="odo-panel-label">Indicaciones de uso</p>
                <ul class="odo-helper-list">
                    <li>Clic simple: selecciona toda la pieza.</li>
                    <li>Clic derecho: selecciona o deselecciona superficies.</li>
                    <li>Se muestra primero el contexto clínico y luego los formularios.</li>
                    <li>Todo registro conserva paciente y consulta actuales.</li>
                </ul>
            </div>

            <div id="odontograma-feedback" class="odo-feedback" hidden></div>
        </div>
    </aside>
</div>

@push('styles')
<style>
.odo-header { display:flex; justify-content:space-between; gap:16px; align-items:flex-start; flex-wrap:wrap; }
.odo-kicker { margin:0 0 6px; font-size:.78rem; letter-spacing:.08em; text-transform:uppercase; color:#0a7aa8; font-weight:700; }
.odo-header-meta { display:flex; flex-wrap:wrap; gap:8px 14px; font-size:.9rem; color:#475569; }
.odo-header-actions { display:flex; gap:8px; flex-wrap:wrap; }
.odo-page-grid { display:grid; grid-template-columns:minmax(0, 1.6fr) minmax(320px, .95fr); gap:12px; align-items:start; }
.odo-main-col, .odo-side-col { min-width:0; }
.odo-side-panel { position:sticky; top:74px; max-height:calc(100vh - 92px); overflow-y:auto; scroll-behavior:smooth; }
.odo-side-panel::-webkit-scrollbar { width:5px; }
.odo-side-panel::-webkit-scrollbar-track { background:transparent; }
.odo-side-panel::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:4px; }
.odo-side-panel::-webkit-scrollbar-thumb:hover { background:#94a3b8; }
.odo-legend-head { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; flex-wrap:wrap; margin-bottom:12px; }
.odo-mode-pill { border-radius:999px; padding:.38rem .75rem; font-size:.82rem; font-weight:700; }
.odo-mode-pill.is-editable { background:#dcfce7; color:#166534; }
.odo-mode-pill.is-readonly { background:#e2e8f0; color:#475569; }
.odo-readonly-note { margin:0 0 12px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155; border-radius:10px; padding:.65rem .8rem; font-size:.86rem; line-height:1.35; }
.odo-state-legend { display:flex; flex-wrap:wrap; gap:8px; }
.odo-state-chip-preview { display:inline-flex; align-items:center; gap:6px; background:#f8fafc; border:1px solid #dbe6f2; border-radius:999px; padding:.35rem .6rem; font-size:.82rem; color:#334155; }
.odo-state-dot { width:10px; height:10px; border-radius:50%; background:var(--state-color); display:inline-block; }
.odo-board-toolbar { display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap; margin-bottom:12px; }
.odo-mini-help { display:flex; gap:8px; flex-wrap:wrap; align-items:center; color:#475569; font-size:.85rem; }
.odo-mini-step { width:22px; height:22px; display:inline-flex; align-items:center; justify-content:center; border-radius:50%; background:#e0f2fe; color:#075985; font-weight:700; }
.odo-mini-divider { color:#94a3b8; }
.odo-scroll-wrap { overflow-x:auto; padding-bottom:4px; }
.odo-board { min-width:860px; display:flex; flex-direction:column; gap:12px; }
.odo-arch-card { border:1px solid #e2e8f0; border-radius:12px; padding:12px; background:linear-gradient(180deg, #fcfdff 0%, #f8fbfe 100%); }
.odo-arch-card--temporal { background:linear-gradient(180deg, #fffef8 0%, #fffbeb 100%); }
.odo-arch-title { font-size:.9rem; font-weight:700; color:#334155; margin-bottom:10px; }
.odo-arch-grid { display:grid; gap:8px; }
.odo-arch-grid--permanent { grid-template-columns:repeat(16, minmax(0, 1fr)); }
.odo-arch-grid--temporal { grid-template-columns:repeat(10, minmax(0, 1fr)); }
.odo-arch-grid--lower .odo-tooth { transform:scaleY(-1); }
.odo-arch-grid--lower .odo-tooth-code, .odo-arch-grid--lower .odo-tooth-name, .odo-arch-grid--lower .odo-tooth-symbol { transform:scaleY(-1); }
.odo-tooth { border:1px solid transparent; border-radius:12px; background:transparent; padding:4px; cursor:pointer; transition:transform .16s ease, border-color .16s ease, background .16s ease, box-shadow .16s ease; }
.odo-tooth:hover { background:#eef7ff; border-color:#bfdbfe; }
.odo-tooth.is-selected-piece { background:#eff6ff; border-color:#38bdf8; box-shadow:0 0 0 3px rgba(14,165,233,.16); }
.odo-tooth.is-surface-mode { background:#f8fafc; border-color:#a5b4fc; }
.odo-tooth-svg { width:100%; height:auto; max-width:68px; display:block; margin:0 auto; }
.odo-tooth-outline { fill:#ffffff; stroke:#94a3b8; stroke-width:2; }
.odo-surface { fill:var(--surface-fill, #ffffff); stroke:#cbd5e1; stroke-width:1.2; opacity:.92; transition:fill .2s ease, stroke .2s ease, stroke-width .2s ease, opacity .2s ease, filter .2s ease; }
.odo-surface { cursor:pointer; pointer-events:all; }
.odo-surface.is-selected-surface { stroke:#b91c1c; stroke-width:3; opacity:1; filter:brightness(1.12) saturate(1.45) drop-shadow(0 0 2px rgba(127, 29, 29, .45)); }
.odo-surface.is-clickable:hover { stroke:#ea580c; stroke-width:2.6; opacity:1; filter:brightness(1.1) saturate(1.25); }
.odo-tooth-symbol { font-size:14px; font-weight:700; fill:#0f172a; pointer-events:none; }
.odo-tooth-code { display:block; text-align:center; font-size:.72rem; color:#475569; font-weight:700; }
.odo-tooth-code--top { margin-bottom:2px; }
.odo-tooth-name { display:block; text-align:center; font-size:.62rem; line-height:1.2; color:#334155; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.odo-tooth-name--bottom { margin-top:2px; }
.odo-side-section + .odo-side-section { margin-top:14px; padding-top:14px; border-top:1px solid #e2e8f0; }
.odo-panel-label { margin:0 0 8px; font-size:.8rem; color:#64748b; text-transform:uppercase; letter-spacing:.06em; font-weight:700; }
.odo-selection-box { background:#f8fafc; border:1px solid #dbe6f2; border-radius:12px; padding:12px; }
.odo-selection-title { font-size:1rem; font-weight:700; color:#0f172a; }
.odo-selection-subtitle { margin-top:4px; color:#64748b; font-size:.88rem; }
.odo-surface-tags { display:flex; flex-wrap:wrap; gap:6px; margin-top:10px; }
.odo-surface-tag { display:inline-flex; align-items:center; gap:5px; border-radius:999px; background:#e0f2fe; color:#075985; padding:.25rem .55rem; font-size:.78rem; font-weight:700; }
.odo-context-list { display:grid; gap:6px; }
.odo-context-item { display:flex; justify-content:space-between; gap:8px; border:1px solid #e2e8f0; border-radius:10px; background:#fff; padding:.45rem .55rem; font-size:.8rem; color:#334155; }
.odo-context-item strong { color:#0f172a; }
.odo-quick-actions { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:8px; }
.odo-quick-btn, .odo-state-choice { border:1px solid #dbe6f2; border-radius:10px; background:#fff; padding:10px; font:inherit; cursor:pointer; text-align:left; transition:border-color .18s ease, background .18s ease, box-shadow .18s ease; }
.odo-quick-btn.is-active, .odo-state-choice.is-active { border-color:#0ea5e9; background:#f0f9ff; box-shadow:0 0 0 3px rgba(14,165,233,.12); }
.odo-state-picker { display:grid; gap:8px; }
.odo-state-choice { display:grid; gap:4px; }
.odo-state-choice small { color:#64748b; }
.odo-mini-block-title { margin:0 0 6px; color:#0f172a; font-size:.84rem; font-weight:700; }
.odo-related-list { display:grid; gap:6px; }
.odo-related-item { border:1px solid #dbe6f2; border-radius:10px; background:#fff; padding:.5rem .55rem; }
.odo-related-head { display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; font-size:.8rem; color:#0f172a; font-weight:700; }
.odo-related-sub { margin-top:3px; font-size:.77rem; color:#64748b; display:flex; gap:8px; flex-wrap:wrap; }
.odo-related-desc { margin-top:4px; font-size:.8rem; color:#334155; }
.odo-empty-inline { border:1px dashed #cbd5e1; border-radius:10px; padding:.55rem; text-align:center; color:#64748b; font-size:.8rem; background:#f8fafc; }
.odo-action-links { display:flex; gap:8px; flex-wrap:wrap; }
.odo-action-form.is-collapsed { display:none; }
.odo-form-info-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:10px; }
.odo-static-field { background:#f8fafc; border:1px solid #dbe6f2; border-radius:10px; padding:10px; min-height:42px; display:flex; align-items:center; color:#334155; }
.odo-form-actions { margin-top:12px; display:flex; gap:8px; flex-wrap:wrap; }
.odo-helper-list { margin:0; padding-left:18px; color:#475569; font-size:.9rem; }
.odo-feedback { margin-top:14px; border-radius:10px; padding:10px 12px; font-size:.9rem; }
.odo-feedback.is-success { background:#dcfce7; color:#166534; border:1px solid #86efac; }
.odo-feedback.is-error { background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; }
.odo-history-selected { background:#f8fafc; border:1px solid #dbe6f2; border-radius:999px; padding:.3rem .7rem; font-size:.82rem; color:#475569; }
.odo-history-list { margin-top:12px; display:grid; gap:10px; }
.odo-history-item { border:1px solid #e2e8f0; border-radius:12px; padding:12px; background:#fff; }
.odo-history-top { display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:6px; }
.odo-history-badges { display:flex; gap:6px; flex-wrap:wrap; }
.odo-history-pill { display:inline-flex; align-items:center; gap:5px; border-radius:999px; padding:.2rem .55rem; font-size:.78rem; font-weight:700; }
.odo-history-meta { color:#64748b; font-size:.84rem; display:flex; gap:10px; flex-wrap:wrap; }
.odo-empty-state { border:1px dashed #cbd5e1; border-radius:12px; padding:18px; text-align:center; color:#64748b; background:#f8fafc; }
textarea { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
input, select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
@media (max-width: 1200px) {
    .odo-page-grid { grid-template-columns:1fr; }
    .odo-side-panel { position:static; max-height:none; overflow-y:visible; }
}
@media (max-width: 760px) {
    .odo-form-info-grid, .odo-quick-actions { grid-template-columns:1fr; }
    .odo-board { min-width:720px; }
}
</style>
@endpush

@php
    $odontogramaBootstrap = [
        'canEdit' => $canEdit,
        'canCreateDiagnostico' => $canCreateDiagnostico,
        'canAddPlanDetalle' => $canAddPlanDetalle,
        'canCreateProcedimiento' => $canCreateProcedimiento,
        'modo' => $modo,
        'storeUrl' => $storeUrl,
        'records' => $registrosSerializados,
        'diagnosticos' => $diagnosticosSerializados,
        'planDetalles' => $detallesPlanSerializados,
        'procedimientos' => $procedimientosSerializados,
        'catalogoTratamientos' => $catalogoTratamientosSerializado,
        'context' => [
            'consultaId' => (int) ($consulta?->id ?? 0),
            'pacienteId' => (int) $paciente->id,
            'doctorId' => (int) ($consulta?->doctor_id ?? 0),
            'planActivoId' => (int) ($planActivoConsulta?->id ?? 0),
        ],
    ];
@endphp

<script type="application/json" id="odontograma-bootstrap-data">{!! json_encode($odontogramaBootstrap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bootstrapNode = document.getElementById('odontograma-bootstrap-data');
    const bootstrap = bootstrapNode ? JSON.parse(bootstrapNode.textContent || '{}') : {};
    const canEdit = Boolean(bootstrap.canEdit);
    const storeUrl = bootstrap.storeUrl || null;
    let records = Array.isArray(bootstrap.records) ? bootstrap.records : [];
    const diagnosticos = Array.isArray(bootstrap.diagnosticos) ? bootstrap.diagnosticos : [];
    const planDetalles = Array.isArray(bootstrap.planDetalles) ? bootstrap.planDetalles : [];
    const procedimientos = Array.isArray(bootstrap.procedimientos) ? bootstrap.procedimientos : [];
    const catalogoTratamientos = Array.isArray(bootstrap.catalogoTratamientos) ? bootstrap.catalogoTratamientos : [];

    const context = bootstrap.context || {};

    const pieceInput = document.getElementById('odontograma-piece-id');
    const modeInput = document.getElementById('odontograma-selection-mode');
    const stateInput = document.getElementById('odontograma-state-id');
    const typeInput = document.getElementById('odontograma-record-type');
    const descriptionInput = document.getElementById('odontograma-description');
    const selectedPieceNode = document.getElementById('odontograma-selected-piece');
    const selectedModeNode = document.getElementById('odontograma-selected-mode');
    const selectedSurfacesNode = document.getElementById('odontograma-selected-surfaces');
    const typeLabelNode = document.getElementById('odontograma-record-type-label');
    const stateLabelNode = document.getElementById('odontograma-state-label');
    const historyNode = document.getElementById('odontograma-piece-history');
    const historySelectedNode = document.getElementById('odontograma-history-selected');
    const feedbackNode = document.getElementById('odontograma-feedback');
    const form = document.getElementById('odontograma-form');
    const clearSelectionBtn = document.getElementById('odontograma-clear-selection');
    const cleanPanelBtn = document.getElementById('odontograma-clean-form');

    const summaryNode = document.getElementById('odontograma-current-summary');
    const odontoRelatedNode = document.getElementById('odontograma-related-list');
    const dxRelatedNode = document.getElementById('odontograma-diagnosticos-list');
    const planesRelatedNode = document.getElementById('odontograma-planes-list');
    const procRelatedNode = document.getElementById('odontograma-procedimientos-list');

    const dxPieceInput = document.getElementById('odontograma-dx-piece-id');
    const dxSurfaceContextNode = document.getElementById('odontograma-dx-superficie-contexto');
    const dxCatalogoSelect = document.getElementById('odontograma-dx-catalogo');
    const dxDescripcionInput = document.getElementById('odontograma-dx-descripcion');

    const planPieceInput = document.getElementById('odontograma-plan-piece-id');
    const planSuperficieInput = document.getElementById('odontograma-plan-superficie-id');
    const planTratamientoSelect = document.getElementById('odontograma-plan-tratamiento');
    const planDescripcionInput = document.getElementById('odontograma-plan-descripcion');
    const planPrecioInput = document.getElementById('odontograma-plan-precio');

    const procPieceInput = document.getElementById('odontograma-proc-piece-id');
    const procPlanDetalleSelect = document.getElementById('odontograma-proc-plan-detalle');
    const procTratamientoSelect = document.getElementById('odontograma-proc-tratamiento');
    const procDescripcionInput = document.getElementById('odontograma-proc-descripcion');
    const procPrecioInput = document.getElementById('odontograma-proc-precio');

    const actionToggleButtons = Array.from(document.querySelectorAll('[data-action-toggle]'));
    const actionForms = {
        odo: document.getElementById('odo-form-odontograma'),
        dx: document.getElementById('odo-form-dx'),
        plan: document.getElementById('odo-form-plan'),
        proc: document.getElementById('odo-form-proc'),
    };

    const tratamientosMap = new Map(catalogoTratamientos.map((item) => [Number(item.id), item]));

    const state = {
        selectedPieceId: null,
        selectedPieceCode: '',
        selectedPieceName: '',
        selectionMode: 'piece',
        selectedType: 'hallazgo',
        selectedStateId: null,
        selectedStateName: '',
        selectedSurfaces: [],
    };

    const quickButtons = Array.from(document.querySelectorAll('.odo-quick-btn'));
    const stateButtons = Array.from(document.querySelectorAll('.odo-state-choice'));
    const toothButtons = Array.from(document.querySelectorAll('.odo-tooth'));

    const escapeHtml = function (value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
    };

    const selectedSurfaceCodes = function () {
        return state.selectedSurfaces.map((surface) => surface.code);
    };

    const selectedSurfaceIds = function () {
        return state.selectedSurfaces.map((surface) => surface.id);
    };

    const isSurfaceModeWithSelection = function () {
        return state.selectionMode === 'surfaces' && state.selectedSurfaces.length > 0;
    };

    const matchPieceSurface = function (pieceId, surfaceCode, surfaceId) {
        if (!state.selectedPieceId || Number(pieceId || 0) !== Number(state.selectedPieceId)) {
            return false;
        }

        if (!isSurfaceModeWithSelection()) {
            return true;
        }

        if (!surfaceCode && !surfaceId) {
            return true;
        }

        const hasCode = surfaceCode ? selectedSurfaceCodes().includes(String(surfaceCode)) : false;
        const hasId = surfaceId ? selectedSurfaceIds().includes(Number(surfaceId)) : false;
        return hasCode || hasId;
    };

    const renderRelatedList = function (node, items, emptyMessage, renderer) {
        if (!node) {
            return;
        }

        if (!state.selectedPieceId) {
            node.innerHTML = '<div class="odo-empty-inline">Selecciona una pieza para ver datos.</div>';
            return;
        }

        if (!items.length) {
            node.innerHTML = `<div class="odo-empty-inline">${escapeHtml(emptyMessage)}</div>`;
            return;
        }

        node.innerHTML = items.map(renderer).join('');
    };

    const showFeedback = function (message, type) {
        if (!feedbackNode) {
            return;
        }

        feedbackNode.hidden = false;
        feedbackNode.textContent = message;
        feedbackNode.classList.remove('is-success', 'is-error');
        feedbackNode.classList.add(type === 'error' ? 'is-error' : 'is-success');
    };

    const clearFeedback = function () {
        if (!feedbackNode) {
            return;
        }

        feedbackNode.hidden = true;
        feedbackNode.textContent = '';
        feedbackNode.classList.remove('is-success', 'is-error');
    };

    const buildDisplayMaps = function () {
        const pieceMap = new Map();
        const surfaceMap = new Map();

        records.forEach((record) => {
            if (!record.activo) {
                return;
            }

            if (record.superficie_codigo) {
                const surfaceKey = `${record.pieza_dental_id}:${record.superficie_codigo}`;
                if (!surfaceMap.has(surfaceKey)) {
                    surfaceMap.set(surfaceKey, record);
                }
                return;
            }

            if (!pieceMap.has(record.pieza_dental_id)) {
                pieceMap.set(record.pieza_dental_id, record);
            }
        });

        return { pieceMap, surfaceMap };
    };

    const renderSelectionPanel = function () {
        if (!state.selectedPieceId) {
            selectedPieceNode.textContent = 'Sin pieza seleccionada';
            selectedModeNode.textContent = 'Haz clic en una pieza para comenzar.';
            selectedSurfacesNode.innerHTML = '';
            if (pieceInput) {
                pieceInput.value = '';
            }
            if (modeInput) {
                modeInput.value = 'piece';
            }
            historySelectedNode.textContent = 'Selecciona una pieza para ver su historial.';
            if (summaryNode) {
                summaryNode.innerHTML = '<div class="odo-empty-inline">Selecciona una pieza o superficie para mostrar el contexto clínico actual.</div>';
            }
            renderRelatedList(odontoRelatedNode, [], 'No hay historial odontológico en esta pieza.', () => '');
            renderRelatedList(dxRelatedNode, [], 'No hay diagnósticos asociados a esta pieza.', () => '');
            renderRelatedList(planesRelatedNode, [], 'No hay tratamientos planeados en esta pieza.', () => '');
            renderRelatedList(procRelatedNode, [], 'No hay procedimientos registrados en esta pieza.', () => '');
            if (dxPieceInput) {
                dxPieceInput.value = '';
            }
            if (planPieceInput) {
                planPieceInput.value = '';
            }
            if (planSuperficieInput) {
                planSuperficieInput.value = '';
            }
            if (procPieceInput) {
                procPieceInput.value = '';
            }
            if (dxSurfaceContextNode) {
                dxSurfaceContextNode.textContent = 'Pieza completa';
            }
            if (procPlanDetalleSelect) {
                procPlanDetalleSelect.innerHTML = '<option value="">Sin vincular</option>';
            }
            return;
        }

        if (pieceInput) {
            pieceInput.value = String(state.selectedPieceId);
        }
        if (modeInput) {
            modeInput.value = state.selectionMode;
        }
        selectedPieceNode.textContent = `${state.selectedPieceCode} · ${state.selectedPieceName}`;
        historySelectedNode.textContent = `Historial de la pieza ${state.selectedPieceCode}`;

        if (state.selectionMode === 'piece') {
            selectedModeNode.textContent = 'Registro para pieza completa.';
            selectedSurfacesNode.innerHTML = '<span class="odo-surface-tag">Pieza completa</span>';
            return;
        }

        // Modo superficies
        if (state.selectedSurfaces.length === 0) {
            selectedModeNode.textContent = 'Clic derecho en superficies para seleccionar.';
            selectedSurfacesNode.innerHTML = '<span class="odo-surface-tag" style="background:#fef3c7;color:#92400e;">Sin superficies seleccionadas</span>';
            return;
        }

        selectedModeNode.textContent = `${state.selectedSurfaces.length} superficie(s) seleccionada(s).`;
        selectedSurfacesNode.innerHTML = state.selectedSurfaces
            .map((s) => `<span class="odo-surface-tag">${s.displayCode || s.code} · ${s.name}</span>`)
            .join('');

        const odontoRelacionados = records
            .filter((record) => matchPieceSurface(record.pieza_dental_id, record.superficie_codigo, record.superficie_dental_id))
            .slice(0, 8);
        const ultimoRegistro = odontoRelacionados.length > 0 ? odontoRelacionados[0] : null;
        const superficieTexto = isSurfaceModeWithSelection()
            ? state.selectedSurfaces.map((s) => `${s.displayCode || s.code} ${s.name}`).join(', ')
            : 'Pieza completa';

        if (summaryNode) {
            summaryNode.innerHTML = `
                <div class="odo-context-item"><span>Pieza seleccionada</span><strong>${escapeHtml(state.selectedPieceCode)}</strong></div>
                <div class="odo-context-item"><span>Código mostrado</span><strong>${escapeHtml(state.selectedPieceCode)}</strong></div>
                <div class="odo-context-item"><span>Nombre mostrado</span><strong>${escapeHtml(state.selectedPieceName)}</strong></div>
                <div class="odo-context-item"><span>Superficie</span><strong>${escapeHtml(superficieTexto)}</strong></div>
                <div class="odo-context-item"><span>Estado actual</span><strong>${escapeHtml(ultimoRegistro?.estado_nombre || 'Sin registro')}</strong></div>
                <div class="odo-context-item"><span>Última actualización</span><strong>${escapeHtml(ultimoRegistro?.fecha_registro_humano || 'Sin datos')}</strong></div>
                <div class="odo-context-item"><span>Doctor</span><strong>${escapeHtml(ultimoRegistro?.doctor_nombre || 'Sin datos')}</strong></div>
                <div class="odo-context-item"><span>Consulta relacionada</span><strong>${ultimoRegistro?.consulta_id ? '#' + escapeHtml(ultimoRegistro.consulta_id) : 'Sin referencia'}</strong></div>
            `;
        }

        const diagnosticosRelacionados = diagnosticos
            .filter((item) => Number(item.pieza_dental_id || 0) === Number(state.selectedPieceId))
            .slice(0, 8);

        const planesRelacionados = planDetalles
            .filter((item) => matchPieceSurface(item.pieza_dental_id, item.superficie_codigo, item.superficie_dental_id))
            .slice(0, 8);

        const procedimientosRelacionados = procedimientos
            .filter((item) => matchPieceSurface(item.pieza_dental_id, item.superficie_codigo, item.superficie_dental_id))
            .slice(0, 8);

        renderRelatedList(
            odontoRelatedNode,
            odontoRelacionados,
            'No hay historial odontológico en esta pieza.',
            (item) => `
                <article class="odo-related-item">
                    <div class="odo-related-head">
                        <span>${escapeHtml(item.estado_nombre || 'Sin estado')}</span>
                        <span>${escapeHtml(item.fecha_registro_humano || '—')}</span>
                    </div>
                    <div class="odo-related-sub">
                        <span>${escapeHtml(item.superficie_nombre ? (item.superficie_codigo_mostrado || item.superficie_codigo) + ' · ' + item.superficie_nombre : 'Pieza completa')}</span>
                        <span>${escapeHtml(item.tipo_registro || '')}</span>
                        <span>${escapeHtml(item.doctor_nombre || 'Sin doctor')}</span>
                    </div>
                    ${item.descripcion ? `<div class="odo-related-desc">${escapeHtml(item.descripcion)}</div>` : ''}
                </article>
            `
        );

        renderRelatedList(
            dxRelatedNode,
            diagnosticosRelacionados,
            'No hay diagnósticos asociados a esta pieza.',
            (item) => `
                <article class="odo-related-item">
                    <div class="odo-related-head">
                        <span>${escapeHtml(item.catalogo_codigo ? item.catalogo_codigo + ' · ' + item.catalogo_nombre : item.descripcion)}</span>
                        <span>${escapeHtml(item.created_at_humano || '—')}</span>
                    </div>
                    <div class="odo-related-sub">
                        <span>Tipo: ${escapeHtml(item.tipo || '—')}</span>
                        <span>Consulta: ${item.consulta_id ? '#' + escapeHtml(item.consulta_id) : '—'}</span>
                    </div>
                    ${item.descripcion ? `<div class="odo-related-desc">${escapeHtml(item.descripcion)}</div>` : ''}
                </article>
            `
        );

        renderRelatedList(
            planesRelatedNode,
            planesRelacionados,
            'No hay tratamientos planeados en esta pieza.',
            (item) => `
                <article class="odo-related-item">
                    <div class="odo-related-head">
                        <span>${escapeHtml(item.tratamiento_codigo ? item.tratamiento_codigo + ' · ' + item.tratamiento_nombre : item.descripcion)}</span>
                        <span>Estado: ${escapeHtml(item.estado || '—')}</span>
                    </div>
                    <div class="odo-related-sub">
                        <span>Plan #${escapeHtml(item.plan_id)}</span>
                        <span>${escapeHtml(item.superficie_nombre ? item.superficie_codigo + ' · ' + item.superficie_nombre : 'Pieza completa')}</span>
                        <span>Prioridad ${escapeHtml(item.prioridad ?? '—')}</span>
                    </div>
                    ${item.descripcion ? `<div class="odo-related-desc">${escapeHtml(item.descripcion)}</div>` : ''}
                </article>
            `
        );

        renderRelatedList(
            procRelatedNode,
            procedimientosRelacionados,
            'No hay procedimientos registrados en esta pieza.',
            (item) => `
                <article class="odo-related-item">
                    <div class="odo-related-head">
                        <span>${escapeHtml(item.tratamiento_codigo ? item.tratamiento_codigo + ' · ' + item.tratamiento_nombre : item.descripcion)}</span>
                        <span>${escapeHtml(item.fecha_humano || item.created_at_humano || '—')}</span>
                    </div>
                    <div class="odo-related-sub">
                        <span>${escapeHtml(item.superficie_nombre ? item.superficie_codigo + ' · ' + item.superficie_nombre : 'Pieza completa')}</span>
                        <span>Consulta: ${item.consulta_id ? '#' + escapeHtml(item.consulta_id) : '—'}</span>
                        <span>${escapeHtml(item.doctor_nombre || 'Sin doctor')}</span>
                    </div>
                    ${item.descripcion ? `<div class="odo-related-desc">${escapeHtml(item.descripcion)}</div>` : ''}
                </article>
            `
        );

        if (dxPieceInput) {
            dxPieceInput.value = String(state.selectedPieceId);
        }
        if (planPieceInput) {
            planPieceInput.value = String(state.selectedPieceId);
        }
        if (procPieceInput) {
            procPieceInput.value = String(state.selectedPieceId);
        }
        if (dxSurfaceContextNode) {
            dxSurfaceContextNode.textContent = superficieTexto;
        }
        if (planSuperficieInput) {
            const firstSurface = state.selectedSurfaces.length > 0 ? state.selectedSurfaces[0].id : '';
            planSuperficieInput.value = firstSurface ? String(firstSurface) : '';
        }

        if (procPlanDetalleSelect) {
            procPlanDetalleSelect.innerHTML = '<option value="">Sin vincular</option>';
            planesRelacionados.forEach((detalle) => {
                const option = document.createElement('option');
                option.value = String(detalle.id);
                option.textContent = `#${detalle.id} · ${detalle.tratamiento_nombre || detalle.descripcion || 'Detalle'} · ${detalle.estado}`;
                procPlanDetalleSelect.appendChild(option);
            });
        }
    };

    const renderHistory = function () {
        if (!historyNode) {
            return;
        }

        if (!state.selectedPieceId) {
            historyNode.innerHTML = '<div class="odo-empty-state">Selecciona una pieza para revisar su historial cronológico.</div>';
            return;
        }

        const pieceHistory = records.filter((record) => record.pieza_dental_id === state.selectedPieceId);

        if (pieceHistory.length === 0) {
            historyNode.innerHTML = `<div class="odo-empty-state">No hay registros odontológicos para la pieza ${state.selectedPieceCode}.</div>`;
            return;
        }

        historyNode.innerHTML = pieceHistory.map((record) => {
            const surfaceText = record.superficie_nombre ? `${record.superficie_codigo_mostrado || record.superficie_codigo} · ${record.superficie_nombre}` : 'Pieza completa';
            const description = record.descripcion ? `<p style="margin:8px 0 0; color:#334155;">${record.descripcion}</p>` : '';

            return `
                <article class="odo-history-item">
                    <div class="odo-history-top">
                        <strong>${record.fecha_registro_humano || '-'}</strong>
                        <div class="odo-history-badges">
                            <span class="odo-history-pill" style="background:${record.estado_color}22;color:#0f172a;">
                                <span class="odo-state-dot" style="--state-color:${record.estado_color};"></span>
                                ${record.estado_nombre}
                            </span>
                            <span class="odo-history-pill" style="background:#e0f2fe;color:#075985;">${record.tipo_registro}</span>
                            <span class="odo-history-pill" style="background:#f1f5f9;color:#334155;">${surfaceText}</span>
                        </div>
                    </div>
                    <div class="odo-history-meta">
                        <span>Doctor: ${record.doctor_nombre || '—'}</span>
                        <span>Consulta: ${record.consulta_id ? '#'+record.consulta_id : '—'}</span>
                        <span>Fecha consulta: ${record.consulta_fecha || '—'}</span>
                    </div>
                    ${description}
                </article>
            `;
        }).join('');
    };

    const renderBoard = function () {
        const maps = buildDisplayMaps();

        toothButtons.forEach((tooth) => {
            const pieceId = Number(tooth.dataset.pieceId || 0);
            const pieceRecord = maps.pieceMap.get(pieceId) || null;
            const symbolNode = tooth.querySelector('[data-role="symbol"]');

            tooth.classList.toggle('is-selected-piece', state.selectedPieceId === pieceId);
            tooth.classList.toggle('is-surface-mode', state.selectedPieceId === pieceId && state.selectionMode === 'surfaces');
            tooth.title = pieceRecord
                ? `${tooth.dataset.pieceCode} · ${pieceRecord.estado_nombre} · ${pieceRecord.fecha_registro_humano || ''} · ${pieceRecord.doctor_nombre || '—'}`
                : `${tooth.dataset.pieceCode} · ${tooth.dataset.pieceName}`;

            if (symbolNode) {
                symbolNode.textContent = pieceRecord?.estado_simbolo || '';
            }

            tooth.querySelectorAll('.odo-surface').forEach((surfaceNode) => {
                const surfaceCode = surfaceNode.dataset.surfaceCode || '';
                const surfaceRecord = maps.surfaceMap.get(`${pieceId}:${surfaceCode}`) || null;
                const appliedRecord = surfaceRecord || pieceRecord;

                surfaceNode.style.setProperty('--surface-fill', appliedRecord ? `${appliedRecord.estado_color}CC` : '#ffffff');
                surfaceNode.classList.toggle('is-clickable', canEdit);

                const isSelectedSurface = state.selectedPieceId === pieceId
                    && state.selectionMode === 'surfaces'
                    && state.selectedSurfaces.some((s) => s.code === surfaceCode);
                surfaceNode.classList.toggle('is-selected-surface', isSelectedSurface);

                if (appliedRecord) {
                    surfaceNode.setAttribute('title', `${surfaceNode.dataset.surfaceName || 'Superficie'} · ${appliedRecord.estado_nombre} · ${appliedRecord.fecha_registro_humano || ''} · ${appliedRecord.doctor_nombre || '—'}`);
                } else {
                    surfaceNode.setAttribute('title', `${surfaceNode.dataset.surfaceName || 'Superficie'} sin registro`);
                }
            });
        });
    };

    const updateTypeButtons = function () {
        if (!typeInput || !typeLabelNode) {
            return;
        }
        quickButtons.forEach((button) => {
            button.classList.toggle('is-active', button.dataset.type === state.selectedType);
        });
        typeInput.value = state.selectedType;
        typeLabelNode.textContent = state.selectedType.charAt(0).toUpperCase() + state.selectedType.slice(1);
    };

    const updateStateButtons = function () {
        if (!stateInput || !stateLabelNode) {
            return;
        }
        stateButtons.forEach((button) => {
            button.classList.toggle('is-active', Number(button.dataset.stateId) === state.selectedStateId);
        });
        stateInput.value = state.selectedStateId ? String(state.selectedStateId) : '';
        stateLabelNode.textContent = state.selectedStateName || 'Selecciona un estado';
    };

    const selectPiece = function (tooth, detailMode, preserveSurfaceSelection = false) {
        clearFeedback();
        const nextPieceId = Number(tooth.dataset.pieceId || 0);
        const samePiece = state.selectedPieceId === nextPieceId;

        state.selectedPieceId = nextPieceId;
        state.selectedPieceCode = tooth.dataset.pieceCode || '';
        state.selectedPieceName = tooth.dataset.pieceName || '';
        state.selectionMode = detailMode ? 'surfaces' : 'piece';

        // Solo limpiamos superficies cuando cambia de pieza o cuando se pasa a modo pieza completa.
        if (!preserveSurfaceSelection || !samePiece || !detailMode) {
            state.selectedSurfaces = [];
        }

        renderSelectionPanel();
        renderBoard();
        renderHistory();
    };

    const selectSurface = function (surfaceNode) {
        if (!surfaceNode || !canEdit || !state.selectedPieceId) {
            return;
        }

        const surfaceId = Number(surfaceNode.getAttribute('data-surface-id') || 0);
        const surfaceCode = surfaceNode.getAttribute('data-surface-code') || '';
        if (!surfaceId || !surfaceCode) {
            return;
        }

        state.selectionMode = 'surfaces';

        // Toggle: si ya está seleccionada la quitamos, si no la agregamos
        const existingIndex = state.selectedSurfaces.findIndex((s) => s.code === surfaceCode);
        if (existingIndex !== -1) {
            state.selectedSurfaces.splice(existingIndex, 1);
        } else {
            state.selectedSurfaces.push({
                id: surfaceId,
                code: surfaceCode,
                displayCode: surfaceNode.getAttribute('data-surface-code-label') || surfaceCode,
                name: surfaceNode.getAttribute('data-surface-name') || surfaceCode,
            });
        }

        renderSelectionPanel();
        renderBoard();
    };

    const resolveSurfaceNodeFromContext = function (tooth, event) {
        const hitSurface = event.target.closest('.odo-surface');
        if (hitSurface) {
            return hitSurface;
        }

        return tooth.querySelector('.odo-surface-top') || tooth.querySelector('.odo-surface');
    };

    toothButtons.forEach((tooth) => {
        const pieceId = Number(tooth.dataset.pieceId || 0);

        tooth.addEventListener('click', function (event) {
            event.preventDefault();

            selectPiece(tooth, false);
        });

        tooth.addEventListener('contextmenu', function (event) {
            event.preventDefault();
            event.stopPropagation();

            // Mantiene selección múltiple al seguir trabajando sobre la misma pieza.
            selectPiece(tooth, true, true);

            if (!canEdit) {
                return;
            }

            const surfaceNode = resolveSurfaceNodeFromContext(tooth, event);
            if (!surfaceNode) {
                return;
            }

            selectSurface(surfaceNode);
        });
    });

    quickButtons.forEach((button) => {
        button.addEventListener('click', function () {
            state.selectedType = button.dataset.type || 'hallazgo';
            updateTypeButtons();
        });
    });

    stateButtons.forEach((button) => {
        button.addEventListener('click', function () {
            state.selectedStateId = Number(button.dataset.stateId || 0) || null;
            state.selectedStateName = button.dataset.stateName || '';
            updateStateButtons();
        });
    });

    const clearSelection = function () {
        state.selectedPieceId = null;
        state.selectedPieceCode = '';
        state.selectedPieceName = '';
        state.selectionMode = 'piece';
        state.selectedSurfaces = [];
        if (pieceInput) {
            pieceInput.value = '';
        }
        if (modeInput) {
            modeInput.value = 'piece';
        }
        renderSelectionPanel();
        renderBoard();
        renderHistory();
    };

    clearSelectionBtn?.addEventListener('click', clearSelection);
    cleanPanelBtn?.addEventListener('click', function () {
        if (descriptionInput) {
            descriptionInput.value = '';
        }
        clearFeedback();
        clearSelection();
    });

    actionToggleButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const action = button.getAttribute('data-action-toggle');
            if (!action || !actionForms[action]) {
                return;
            }

            if (!state.selectedPieceId) {
                showFeedback('Selecciona una pieza antes de abrir una acción clínica.', 'error');
                return;
            }

            Object.values(actionForms).forEach((panel) => {
                if (!panel) {
                    return;
                }
                if (panel.id === actionForms[action].id) {
                    panel.classList.remove('is-collapsed');
                } else if (panel.id !== 'odo-form-odontograma') {
                    panel.classList.add('is-collapsed');
                }
            });

            actionForms[action].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    dxCatalogoSelect?.addEventListener('change', function () {
        const option = dxCatalogoSelect.options[dxCatalogoSelect.selectedIndex];
        if (!option || !dxDescripcionInput) {
            return;
        }

        if (!dxDescripcionInput.value.trim()) {
            const label = option.textContent || '';
            dxDescripcionInput.value = label.includes('·') ? label.split('·').slice(1).join('·').trim() : label;
        }
    });

    planTratamientoSelect?.addEventListener('change', function () {
        const tratamientoId = Number(planTratamientoSelect.value || 0);
        const tratamiento = tratamientosMap.get(tratamientoId);
        if (!tratamiento) {
            return;
        }

        if (planPrecioInput && Number(planPrecioInput.value || 0) === 0) {
            planPrecioInput.value = String(tratamiento.precio_base || 0);
        }
        if (planDescripcionInput && !planDescripcionInput.value.trim()) {
            planDescripcionInput.value = tratamiento.nombre || '';
        }
    });

    procTratamientoSelect?.addEventListener('change', function () {
        const tratamientoId = Number(procTratamientoSelect.value || 0);
        const tratamiento = tratamientosMap.get(tratamientoId);
        if (!tratamiento) {
            return;
        }

        if (procPrecioInput && Number(procPrecioInput.value || 0) === 0) {
            procPrecioInput.value = String(tratamiento.precio_base || 0);
        }
        if (procDescripcionInput && !procDescripcionInput.value.trim()) {
            procDescripcionInput.value = tratamiento.nombre || '';
        }
    });

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearFeedback();

        if (!canEdit || !storeUrl) {
            showFeedback('El odontograma está disponible solo en modo consulta editable.', 'error');
            return;
        }

        if (!state.selectedPieceId) {
            showFeedback('Debes seleccionar una pieza antes de guardar.', 'error');
            return;
        }

        if (!state.selectedStateId) {
            showFeedback('Debes seleccionar un estado odontológico.', 'error');
            return;
        }

        if (state.selectionMode === 'surfaces' && state.selectedSurfaces.length === 0) {
            showFeedback('Debes seleccionar al menos una superficie con clic derecho.', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('_token', form.querySelector('input[name="_token"]').value);
        formData.append('pieza_dental_id', String(state.selectedPieceId));
        formData.append('selection_mode', state.selectionMode);
        formData.append('estado_odontograma_id', String(state.selectedStateId));
        formData.append('tipo_registro', state.selectedType);
        formData.append('descripcion', descriptionInput.value || '');

        if (state.selectionMode === 'surfaces') {
            state.selectedSurfaces.forEach((s) => {
                formData.append('superficies[]', String(s.id));
            });
        }

        const saveButton = document.getElementById('odontograma-save-btn');
        if (saveButton) {
            saveButton.disabled = true;
            saveButton.textContent = 'Guardando...';
        }

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const payload = await response.json();

            if (!response.ok) {
                const firstError = payload?.errors ? Object.values(payload.errors).flat()[0] : (payload?.message || 'No se pudo guardar el odontograma.');
                showFeedback(firstError, 'error');
                return;
            }

            records = Array.isArray(payload.all_records) ? payload.all_records : records;
            renderBoard();
            renderHistory();
            renderSelectionPanel();
            if (descriptionInput) {
                descriptionInput.value = '';
            }
            showFeedback(payload.message || 'Odontograma actualizado correctamente.', 'success');
        } catch (error) {
            showFeedback('Ocurrió un error al guardar el odontograma.', 'error');
        } finally {
            if (saveButton) {
                saveButton.disabled = false;
                saveButton.textContent = 'Guardar registro';
            }
        }
    });

    updateTypeButtons();
    updateStateButtons();
    renderSelectionPanel();
    renderBoard();
    renderHistory();

    if (context.piezaId && Number(context.piezaId) > 0) {
        const candidate = toothButtons.find((item) => Number(item.dataset.pieceId || 0) === Number(context.piezaId));
        if (candidate) {
            selectPiece(candidate, false);
        }
    }
});
</script>
@endpush
@endsection