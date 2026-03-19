@php
    $antecedentesPorTipo = $paciente->antecedentesMedicos->keyBy('tipo');
@endphp

@permiso('historias.editar')
<form method="POST" action="{{ route('historias_clinicas.antecedentes.store', $paciente->id) }}">
    @csrf
    <div class="hc-grid two">
        @foreach($tiposAntecedentes as $tipo => $label)
            @php
                $registro = $antecedentesPorTipo->get($tipo);
                $respuestaActual = $registro ? ($registro->respuesta ? 1 : 0) : 0;
            @endphp
            <div class="hc-card-soft">
                <input type="hidden" name="antecedentes[{{ $loop->index }}][tipo]" value="{{ $tipo }}">
                <label>{{ $label }}</label>
                <select name="antecedentes[{{ $loop->index }}][respuesta]" required>
                    <option value="1" @selected((int) old("antecedentes.{$loop->index}.respuesta", $respuestaActual) === 1)>Sí</option>
                    <option value="0" @selected((int) old("antecedentes.{$loop->index}.respuesta", $respuestaActual) === 0)>No</option>
                </select>
                <label style="margin-top:.5rem;">Observaciones</label>
                <textarea class="obs-textarea" style="min-height:60px;" name="antecedentes[{{ $loop->index }}][observaciones]">{{ old("antecedentes.{$loop->index}.observaciones", optional($registro)->observaciones) }}</textarea>
            </div>
        @endforeach
    </div>
    <div class="hc-actions form-sep">
        <button type="submit" class="btn">Guardar antecedentes</button>
    </div>
</form>
@else
    <div class="hc-grid two">
        @foreach($tiposAntecedentes as $tipo => $label)
            @php($registro = $antecedentesPorTipo->get($tipo))
            <div class="hc-card-soft">
                <strong style="font-size:.9rem;">{{ $label }}</strong>
                <p style="margin:.3rem 0 .1rem;">
                    <span class="badge {{ optional($registro)->respuesta ? 'ok' : 'off' }}">{{ optional($registro)->respuesta ? 'Sí' : 'No' }}</span>
                </p>
                @if(optional($registro)->observaciones)
                    <p class="muted" style="margin:.35rem 0 0; font-size:.85rem; white-space:pre-line;">{{ $registro->observaciones }}</p>
                @endif
            </div>
        @endforeach
    </div>
@endpermiso
