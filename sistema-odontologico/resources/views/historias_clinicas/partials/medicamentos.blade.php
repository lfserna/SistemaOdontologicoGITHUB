@if($paciente->medicamentos->isNotEmpty())
<div class="table-wrap">
    <table class="hc-table">
        <thead>
            <tr>
                <th>Medicamento</th>
                <th>Dosis</th>
                <th>Frecuencia</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                @permiso('historias.editar')
                <th></th>
                @endpermiso
            </tr>
        </thead>
        <tbody>
            @foreach($paciente->medicamentos as $med)
            <tr>
                <td><strong>{{ $med->medicamento }}</strong></td>
                <td>{{ $med->dosis ?: '—' }}</td>
                <td>{{ $med->frecuencia ?: '—' }}</td>
                <td>{{ optional($med->fecha_inicio)->format('d/m/Y') ?: '—' }}</td>
                <td>{{ optional($med->fecha_fin)->format('d/m/Y') ?: '—' }}</td>
                <td><span class="badge {{ $med->activo ? 'ok' : 'off' }}">{{ $med->activo ? 'Activo' : 'Inactivo' }}</span></td>
                @permiso('historias.editar')
                <td>
                    <form method="POST" action="{{ route('historias_clinicas.medicamentos.estado', [$paciente->id, $med->id]) }}" style="margin:0;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="activo" value="{{ $med->activo ? 0 : 1 }}">
                        <button class="btn" type="submit" style="padding:.2rem .5rem;font-size:.82rem;">{{ $med->activo ? 'Inactivar' : 'Activar' }}</button>
                    </form>
                </td>
                @endpermiso
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p class="muted">Sin medicamentos registrados.</p>
@endif

@permiso('historias.editar')
<div class="form-sep">
    <p style="margin:0 0 .6rem; font-weight:600; font-size:.9rem; color:#334155;">Agregar medicamento</p>
    <form method="POST" action="{{ route('historias_clinicas.medicamentos.store', $paciente->id) }}" class="hc-grid two">
        @csrf
        <div>
            <label>Medicamento *</label>
            <input name="medicamento" required placeholder="Nombre del medicamento">
        </div>
        <div>
            <label>Dosis</label>
            <input name="dosis" placeholder="Ej. 500mg">
        </div>
        <div>
            <label>Frecuencia</label>
            <input name="frecuencia" placeholder="Ej. Cada 8 horas">
        </div>
        <div>
            <label>Fecha inicio</label>
            <input type="date" name="fecha_inicio">
        </div>
        <div>
            <label>Fecha fin</label>
            <input type="date" name="fecha_fin">
        </div>
        <div>
            <label>Estado</label>
            <select name="activo">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>
        <div class="full">
            <label class="obs-label">Observaciones</label>
            <textarea name="observaciones" class="obs-textarea"></textarea>
        </div>
        <div class="full hc-actions">
            <button type="submit" class="btn">Agregar medicamento</button>
        </div>
    </form>
</div>
@endpermiso
