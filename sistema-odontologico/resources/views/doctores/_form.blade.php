@php
    /** @var \App\Modulos\Citas\Models\Doctor $doctor */
    $especialidadesSeleccionadas = collect(old('especialidad_ids', $doctor->exists ? $doctor->especialidades->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0;">Datos del doctor</h3>

    <div class="grid-2">
        <div>
            <label>Usuario vinculado *</label>
            <select name="usuario_id" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" @selected((int) old('usuario_id', $doctor->usuario_id) === (int) $usuario->id)>
                        {{ $usuario->nombre_completo }}{{ $usuario->email ? ' · '.$usuario->email : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Registro profesional</label>
            <input type="text" name="registro_profesional" value="{{ old('registro_profesional', $doctor->registro_profesional) }}" style="width:100%;">
        </div>
    </div>

    <div style="margin-top:10px;">
        <label>Especialidades *</label>
        <select name="especialidad_ids[]" multiple size="6" required style="width:100%;">
            @foreach($especialidades as $especialidad)
                <option value="{{ $especialidad->id }}" @selected(in_array((int) $especialidad->id, $especialidadesSeleccionadas, true))>
                    {{ $especialidad->nombre }}{{ $especialidad->activo ? '' : ' (inactiva)' }}
                </option>
            @endforeach
        </select>
        <small style="display:block;margin-top:6px;color:#64748b;">Mantén presionada la tecla Ctrl para seleccionar varias especialidades.</small>
    </div>

    <div style="margin-top:12px;">
        <label style="display:flex;align-items:center;gap:8px;margin:0;">
            <input type="checkbox" name="activo" value="1" @checked((bool) old('activo', $doctor->exists ? $doctor->activo : true))>
            Doctor activo
        </label>
    </div>
</div>

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px; }
label { display:block; font-size:.86rem; margin-bottom:4px; color:#334155; }
input, select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
small { font-size:.78rem; }
@media (max-width: 920px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endpush