@if($paciente->notas->isNotEmpty())
    <div class="hc-notes-list" style="margin-bottom:.75rem;">
        @foreach($paciente->notas as $nota)
            <article class="hc-note">
                <h4>{{ $nota->titulo }}</h4>
                <p class="hc-note-meta">
                    {{ optional($nota->created_at)->format('d/m/Y H:i') }}
                    @if($nota->creador)
                        &nbsp;·&nbsp; {{ $nota->creador->nombres }} {{ $nota->creador->apellidos }}
                    @endif
                </p>
                <p style="margin:0; white-space:pre-line; font-size:.9rem;">{{ $nota->descripcion }}</p>
            </article>
        @endforeach
    </div>
@else
    <p class="muted">Sin notas clínicas registradas.</p>
@endif

@permiso('historias.editar')
<div class="form-sep">
    <p style="margin:0 0 .6rem; font-weight:600; font-size:.9rem; color:#334155;">Agregar nota clínica</p>
    <form method="POST" action="{{ route('historias_clinicas.notas.store', $paciente->id) }}" class="hc-grid">
        @csrf
        <div>
            <label>Título *</label>
            <input name="titulo" required maxlength="150" placeholder="Resumen de la nota">
        </div>
        <div>
            <label class="obs-label">Descripción *</label>
            <textarea name="descripcion" class="obs-textarea" style="min-height:110px;" required></textarea>
        </div>
        <div class="hc-actions">
            <button class="btn" type="submit">Agregar nota clínica</button>
        </div>
    </form>
</div>
@endpermiso
