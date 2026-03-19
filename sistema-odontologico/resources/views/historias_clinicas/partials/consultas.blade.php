@permiso('consultas.ver')
    @php
        $consultas = $paciente->consultas->sortByDesc(fn ($consulta) => optional($consulta->fecha_consulta)?->timestamp ?? 0)->values();
    @endphp

    <div class="hc-actions" style="justify-content:space-between; margin-top:0; margin-bottom:.6rem;">
        <p class="muted" style="margin:0;">Expediente de consultas clínicas del paciente, ordenado por fecha más reciente.</p>
        @permiso('consultas.crear')
            <a href="{{ route('consultas.create', ['paciente_id' => $paciente->id, 'historia_clinica_id' => $historiaClinica->id]) }}" class="btn" style="padding:.38rem .7rem;">+ Nueva consulta</a>
        @endpermiso
    </div>

    @if($consultas->isEmpty())
        <div class="hc-card-soft">
            <strong>No hay consultas registradas.</strong>
            <p class="muted" style="margin:.25rem 0 0;">Puedes iniciar una consulta nueva desde esta sección.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="hc-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Doctor</th>
                        <th>Especialidad</th>
                        <th>Motivo</th>
                        <th>Examen clínico (resumen)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($consultas as $consulta)
                        @php
                            $doctorNombre = $consulta->doctor?->nombre_mostrar ?: '—';
                            $especialidadNombre = $consulta->especialidad?->nombre ?: '—';
                        @endphp
                        <tr>
                            <td>
                                <div>{{ optional($consulta->fecha_consulta)->format('d/m/Y') ?: '—' }}</div>
                                <div class="muted" style="font-size:.78rem;">{{ optional($consulta->fecha_consulta)->format('H:i') ?: '' }}</div>
                            </td>
                            <td>{{ $doctorNombre }}</td>
                            <td>{{ $especialidadNombre }}</td>
                            <td>{{ $consulta->motivo_consulta ?: '—' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($consulta->examen_clinico ?: '—', 90) }}</td>
                            <td>
                                <div class="hc-actions" style="margin:0;">
                                    <a href="{{ route('consultas.show', ['id' => $consulta->id, 'back_to' => request()->fullUrl()]) }}" class="hc-sec-action-btn">Ver consulta</a>
                                    @permiso('consultas.editar')
                                        <a href="{{ route('consultas.edit', ['id' => $consulta->id, 'back_to' => request()->fullUrl()]) }}" class="hc-sec-action-btn">Editar consulta</a>
                                    @endpermiso
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@else
    <div class="hc-card-soft">
        <strong>Sin permiso para ver consultas.</strong>
        <p class="muted" style="margin:.25rem 0 0;">Solicita al administrador el permiso para visualizar el historial clínico de consultas.</p>
    </div>
@endpermiso
