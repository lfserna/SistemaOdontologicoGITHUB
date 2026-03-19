@extends('layouts.app')

@section('title', 'Disponibilidad de citas')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Disponibilidad de citas</h1>
    <p class="muted" style="margin:0;">Configura cómo se bloquean los horarios para evitar cruces en agenda.</p>
</div>

<div class="card">
    <form method="POST" action="{{ route('configuracion.disponibilidad.update') }}" style="display:grid; gap:10px;">
        @csrf
        @method('PUT')

        <div>
            <label for="modo_disponibilidad_citas">Modo de disponibilidad</label>
            <select id="modo_disponibilidad_citas" name="modo_disponibilidad_citas" class="form-control" style="margin-top:4px; max-width:420px;">
                <option value="GLOBAL" @selected($modoDisponibilidadCitas === 'GLOBAL')>GLOBAL</option>
                <option value="POR_DOCTOR" @selected($modoDisponibilidadCitas === 'POR_DOCTOR')>POR_DOCTOR</option>
                <option value="POR_ESPECIALIDAD" @selected($modoDisponibilidadCitas === 'POR_ESPECIALIDAD')>POR_ESPECIALIDAD</option>
                <option value="POR_DOCTOR_Y_ESPECIALIDAD" @selected($modoDisponibilidadCitas === 'POR_DOCTOR_Y_ESPECIALIDAD')>POR_DOCTOR_Y_ESPECIALIDAD</option>
            </select>
            <small class="muted" style="display:block; margin-top:6px;">
                Define si la agenda se bloquea globalmente o por doctor / especialidad.
            </small>
            @error('modo_disponibilidad_citas')
                <small style="color:#b91c1c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="muted" style="font-size:.9rem;">
            GLOBAL: bloquea para todos. POR_DOCTOR: bloquea por doctor. POR_ESPECIALIDAD: bloquea por especialidad.
            POR_DOCTOR_Y_ESPECIALIDAD: requiere coincidencia de ambos.
        </div>

        <div>
            <button class="btn" type="submit">Guardar disponibilidad</button>
        </div>
    </form>
</div>
@endsection
