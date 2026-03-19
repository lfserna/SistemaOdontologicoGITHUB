@php
    /** @var \App\Modulos\Citas\Models\Especialidad $especialidad */
@endphp

<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0;">Datos de la especialidad</h3>

    <div class="grid-2">
        <div>
            <label>Nombre *</label>
            <input type="text" name="nombre" required value="{{ old('nombre', $especialidad->nombre) }}" style="width:100%;">
        </div>
        <div style="display:flex;align-items:end;">
            <label style="display:flex;align-items:center;gap:8px;margin:0;">
                <input type="checkbox" name="activo" value="1" @checked((bool) old('activo', $especialidad->exists ? $especialidad->activo : true))>
                Especialidad activa
            </label>
        </div>
    </div>

    <div style="margin-top:10px;">
        <label>Descripcion</label>
        <textarea name="descripcion" rows="4" style="width:100%;">{{ old('descripcion', $especialidad->descripcion) }}</textarea>
    </div>
</div>

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px; }
label { display:block; font-size:.86rem; margin-bottom:4px; color:#334155; }
input, textarea { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
@media (max-width: 920px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endpush