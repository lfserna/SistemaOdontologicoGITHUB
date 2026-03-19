@php
    $pacienteId = isset($pacienteId) ? (int) $pacienteId : 0;
    $consultaId = isset($consultaId) ? (int) $consultaId : 0;
    $contextBackTo = trim((string) ($contextBackTo ?? ''));

    $contextParams = [];
    if ($consultaId > 0) {
        $contextParams['origen'] = 'consulta';
        $contextParams['consulta_id'] = $consultaId;
    }
    if ($contextBackTo !== '' && \Illuminate\Support\Str::startsWith($contextBackTo, url('/'))) {
        $contextParams['back_to'] = $contextBackTo;
    }

    $pacienteRouteParams = array_merge(['id' => $pacienteId], $contextParams);
    $historiaRouteParams = array_merge(['pacienteId' => $pacienteId], $contextParams);
    $odontogramaRouteParams = array_merge(['consultaId' => $consultaId], $contextParams);
@endphp

@if($pacienteId > 0)
    <div class="card consulta-quick-actions" style="margin-bottom:12px;">
        <div>
            <strong>Accesos clínicos rápidos</strong>
            <p class="muted" style="margin:4px 0 0;">Navega sin salir del contexto de atención.</p>
        </div>
        <div class="consulta-quick-actions__buttons">
            @permiso('pacientes.ver')
                <a href="{{ route('pacientes.show', $pacienteRouteParams) }}" class="btn" style="background:#2563eb;">Ficha de paciente</a>
            @endpermiso

            @permiso('historias.ver')
                <a href="{{ route('historias_clinicas.show', $historiaRouteParams) }}" class="btn" style="background:#0f766e;">Historia clínica</a>
            @endpermiso

            @permiso('odontograma.ver')
                @if($consultaId > 0)
                    <a href="{{ route('odontograma.consultas.show', $odontogramaRouteParams) }}" class="btn" style="background:#1d4ed8;">Odontograma</a>
                @else
                    <button type="button" class="btn" style="background:#94a3b8;cursor:not-allowed;" disabled>Odontograma (disponible al guardar)</button>
                @endif
            @endpermiso

            @algunoPermiso(['diagnosticos.ver','seguridad.administrar'])
                <a href="{{ route('diagnosticos.index', ['consulta_id' => $consultaId]) }}" class="btn" style="background:#0369a1;">Diagnosticos</a>
            @endalgunoPermiso

            @algunoPermiso(['planes_tratamiento.ver','planes_tratamiento.crear','seguridad.administrar'])
                <a href="{{ route('tratamientos.planes.index', ['consulta_id' => $consultaId]) }}" class="btn" style="background:#7c3aed;">Plan tratamiento</a>
            @endalgunoPermiso

            @algunoPermiso(['procedimientos_realizados.ver','seguridad.administrar'])
                <a href="{{ route('tratamientos.procedimientos.index', ['consulta_id' => $consultaId]) }}" class="btn" style="background:#0f766e;">Procedimientos</a>
            @endalgunoPermiso
        </div>
    </div>

    @once
        @push('styles')
            <style>
                .consulta-quick-actions {
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    gap:10px;
                    flex-wrap:wrap;
                    border:1px solid #dbe6f2;
                    background:linear-gradient(180deg, #fbfdff 0%, #f5f9ff 100%);
                }
                .consulta-quick-actions__buttons {
                    display:flex;
                    gap:8px;
                    flex-wrap:wrap;
                }
            </style>
        @endpush
    @endonce
@endif
