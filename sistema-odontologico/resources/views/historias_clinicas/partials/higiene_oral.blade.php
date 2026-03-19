@php
    $hig = $paciente->higieneOral;
    $higUsaSeda = $hig ? (int) $hig->usa_seda_dental : 0;
@endphp

@permiso('historias.editar')
<form method="POST" action="{{ route('historias_clinicas.higiene.store', $paciente->id) }}" class="hc-grid two">
    @csrf
    <div>
        <label>Nivel de higiene *</label>
        <select name="nivel_higiene" required>
            @foreach($nivelesHigiene as $key => $label)
                <option value="{{ $key }}" @selected($hig && $hig->nivel_higiene === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Frecuencia de cepillado *</label>
        <select name="frecuencia_cepillado" required>
            @foreach($frecuenciasCepillado as $key => $label)
                <option value="{{ $key }}" @selected($hig && $hig->frecuencia_cepillado === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Usa seda dental *</label>
        <select name="usa_seda_dental" required>
            <option value="1" @selected($higUsaSeda === 1)>Sí</option>
            <option value="0" @selected($higUsaSeda === 0)>No</option>
        </select>
    </div>
    <div class="full">
        <label class="obs-label">Observaciones</label>
        <textarea name="observaciones" class="obs-textarea">{{ $hig?->observaciones }}</textarea>
    </div>
    <div class="full hc-actions">
        <button class="btn" type="submit">{{ $hig ? 'Actualizar higiene oral' : 'Guardar higiene oral' }}</button>
    </div>
</form>
@else
    @if($hig)
        <div class="hc-grid two">
            <div>
                <label>Nivel de higiene</label>
                <div class="hc-readonly"><strong>{{ $nivelesHigiene[$hig->nivel_higiene] ?? '—' }}</strong></div>
            </div>
            <div>
                <label>Frecuencia de cepillado</label>
                <div class="hc-readonly"><strong>{{ $frecuenciasCepillado[$hig->frecuencia_cepillado] ?? '—' }}</strong></div>
            </div>
            <div>
                <label>Usa seda dental</label>
                <div class="hc-readonly"><span class="badge {{ $hig->usa_seda_dental ? 'ok' : 'off' }}">{{ $hig->usa_seda_dental ? 'Sí' : 'No' }}</span></div>
            </div>
            @if($hig->observaciones)
            <div class="full">
                <label>Observaciones</label>
                <div class="hc-readonly multiline">{{ $hig->observaciones }}</div>
            </div>
            @endif
        </div>
    @else
        <p class="muted">Sin registro de higiene oral.</p>
    @endif
@endpermiso
