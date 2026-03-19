@if($paciente->alergias->isNotEmpty())
<div class="table-wrap">
    <table class="hc-table">
        <thead>
            <tr>
                <th>Alergia</th>
                <th>Descripción</th>
                <th>Nivel</th>
                <th>Estado</th>
                @permiso('historias.editar')
                <th></th>
                @endpermiso
            </tr>
        </thead>
        <tbody>
            @foreach($paciente->alergias as $alergia)
            <tr>
                <td><strong>{{ $alergia->alergia }}</strong></td>
                <td>{{ $alergia->descripcion ?: '—' }}</td>
                <td><span class="badge {{ $alergia->nivel_alerta === 'critico' || $alergia->nivel_alerta === 'alto' ? 'danger' : 'info' }}">{{ $nivelesAlergia[$alergia->nivel_alerta] ?? ucfirst($alergia->nivel_alerta) }}</span></td>
                <td><span class="badge {{ $alergia->activa ? 'danger' : 'off' }}">{{ $alergia->activa ? 'Activa' : 'Inactiva' }}</span></td>
                @permiso('historias.editar')
                <td>
                    <form method="POST" action="{{ route('historias_clinicas.alergias.estado', [$paciente->id, $alergia->id]) }}" style="margin:0;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="activa" value="{{ $alergia->activa ? 0 : 1 }}">
                        <button class="btn" type="submit" style="padding:.2rem .5rem;font-size:.82rem;">{{ $alergia->activa ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </td>
                @endpermiso
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p class="muted">Sin alergias registradas.</p>
@endif

@permiso('historias.editar')
<div class="form-sep">
    <p style="margin:0 0 .6rem; font-weight:600; font-size:.9rem; color:#334155;">Registrar alergia</p>
    <form method="POST" action="{{ route('historias_clinicas.alergias.store', $paciente->id) }}" class="hc-grid two">
        @csrf
        <div>
            <label>Alergia *</label>
            <input name="alergia" required placeholder="Ej. Penicilina, látex">
        </div>
        <div>
            <label>Nivel de alerta *</label>
            <select name="nivel_alerta" required>
                @foreach($nivelesAlergia as $key => $label)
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
            <label class="obs-label">Descripción</label>
            <textarea name="descripcion" class="obs-textarea"></textarea>
        </div>
        <div class="full hc-actions">
            <button class="btn" type="submit">Agregar alergia</button>
        </div>
    </form>
</div>
@endpermiso
