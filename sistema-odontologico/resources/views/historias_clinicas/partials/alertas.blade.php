@if($paciente->alertas->isNotEmpty())
<div class="table-wrap">
    <table class="hc-table">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Mensaje</th>
                <th>Nivel</th>
                <th>Estado</th>
                @permiso('historias.editar')
                <th></th>
                @endpermiso
            </tr>
        </thead>
        <tbody>
            @foreach($paciente->alertas as $alerta)
            <tr>
                <td><strong>{{ $alerta->tipo }}</strong></td>
                <td>{{ $alerta->mensaje }}</td>
                <td>
                    @php $nivelClass = match($alerta->nivel) { 'danger' => 'danger', 'warning' => 'warn', default => 'info' }; @endphp
                    <span class="badge {{ $nivelClass }}">{{ $nivelesAlertaPaciente[$alerta->nivel] ?? strtoupper($alerta->nivel) }}</span>
                </td>
                <td><span class="badge {{ $alerta->activa ? 'danger' : 'off' }}">{{ $alerta->activa ? 'Activa' : 'Inactiva' }}</span></td>
                @permiso('historias.editar')
                <td>
                    <form method="POST" action="{{ route('historias_clinicas.alertas.estado', [$paciente->id, $alerta->id]) }}" style="margin:0;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="activa" value="{{ $alerta->activa ? 0 : 1 }}">
                        <button class="btn" type="submit" style="padding:.2rem .5rem;font-size:.82rem;">{{ $alerta->activa ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </td>
                @endpermiso
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p class="muted">Sin alertas registradas.</p>
@endif

@permiso('historias.editar')
<div class="form-sep">
    <p style="margin:0 0 .6rem; font-weight:600; font-size:.9rem; color:#334155;">Agregar alerta</p>
    <form method="POST" action="{{ route('historias_clinicas.alertas.store', $paciente->id) }}" class="hc-grid two">
        @csrf
        <div>
            <label>Tipo *</label>
            <input name="tipo" required placeholder="Ej. clínica, administrativa">
        </div>
        <div>
            <label>Nivel *</label>
            <select name="nivel" required>
                @foreach($nivelesAlertaPaciente as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Estado inicial</label>
            <select name="activa">
                <option value="1">Activa</option>
                <option value="0">Inactiva</option>
            </select>
        </div>
        <div class="full">
            <label class="obs-label">Mensaje *</label>
            <textarea name="mensaje" class="obs-textarea" required></textarea>
        </div>
        <div class="full hc-actions">
            <button class="btn" type="submit">Agregar alerta</button>
        </div>
    </form>
</div>
@endpermiso
