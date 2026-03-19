@php
    $hab = $paciente->habitoOral;
    $habRespBucal   = $hab ? (int) $hab->respiracion_bucal : 0;
    $habQueilofagia = $hab ? (int) $hab->queilofagia : 0;
    $habSuccion     = $hab ? (int) $hab->succion_digital : 0;
    $habLengua      = $hab ? (int) $hab->lengua_protractil : 0;
@endphp

@permiso('historias.editar')
<form method="POST" action="{{ route('historias_clinicas.habitos.store', $paciente->id) }}" class="hc-grid two">
    @csrf
    <div>
        <label>Respiración bucal *</label>
        <select name="respiracion_bucal" required>
            <option value="1" @selected($habRespBucal === 1)>Sí</option>
            <option value="0" @selected($habRespBucal === 0)>No</option>
        </select>
    </div>
    <div>
        <label>Queilofagia *</label>
        <select name="queilofagia" required>
            <option value="1" @selected($habQueilofagia === 1)>Sí</option>
            <option value="0" @selected($habQueilofagia === 0)>No</option>
        </select>
    </div>
    <div>
        <label>Succión digital *</label>
        <select name="succion_digital" required>
            <option value="1" @selected($habSuccion === 1)>Sí</option>
            <option value="0" @selected($habSuccion === 0)>No</option>
        </select>
    </div>
    <div>
        <label>Lengua protráctil *</label>
        <select name="lengua_protractil" required>
            <option value="1" @selected($habLengua === 1)>Sí</option>
            <option value="0" @selected($habLengua === 0)>No</option>
        </select>
    </div>
    <div class="full">
        <label class="obs-label">Observaciones</label>
        <textarea name="observaciones" class="obs-textarea">{{ $hab?->observaciones }}</textarea>
    </div>
    <div class="full hc-actions">
        <button class="btn" type="submit">{{ $hab ? 'Actualizar hábitos orales' : 'Guardar hábitos orales' }}</button>
    </div>
</form>
@else
    @if($hab)
        <div class="hc-grid two">
            <div>
                <label>Respiración bucal</label>
                <div class="hc-readonly"><span class="badge {{ $hab->respiracion_bucal ? 'warn' : 'ok' }}">{{ $hab->respiracion_bucal ? 'Sí' : 'No' }}</span></div>
            </div>
            <div>
                <label>Queilofagia</label>
                <div class="hc-readonly"><span class="badge {{ $hab->queilofagia ? 'warn' : 'ok' }}">{{ $hab->queilofagia ? 'Sí' : 'No' }}</span></div>
            </div>
            <div>
                <label>Succión digital</label>
                <div class="hc-readonly"><span class="badge {{ $hab->succion_digital ? 'warn' : 'ok' }}">{{ $hab->succion_digital ? 'Sí' : 'No' }}</span></div>
            </div>
            <div>
                <label>Lengua protráctil</label>
                <div class="hc-readonly"><span class="badge {{ $hab->lengua_protractil ? 'warn' : 'ok' }}">{{ $hab->lengua_protractil ? 'Sí' : 'No' }}</span></div>
            </div>
            @if($hab->observaciones)
            <div class="full">
                <label>Observaciones</label>
                <div class="hc-readonly multiline">{{ $hab->observaciones }}</div>
            </div>
            @endif
        </div>
    @else
        <p class="muted">Sin registro de hábitos orales.</p>
    @endif
@endpermiso
