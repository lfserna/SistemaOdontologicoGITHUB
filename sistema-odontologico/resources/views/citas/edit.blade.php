@extends('layouts.app')

@section('title', 'Editar cita')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Editar cita</h1>
    <p class="muted" style="margin:0;">Ajusta fecha, estado o datos clinicos previos a la atencion.</p>
</div>

<form method="POST" action="{{ route('citas.update', $cita->id) }}">
    @csrf
    @method('PUT')
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
        <div>
            <strong>Acciones principales</strong>
            <p class="muted" style="margin:4px 0 0;">Actualiza o cancela desde la parte superior del formulario.</p>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('citas.show', $cita->id) }}" class="btn" style="background:#64748b;">Cancelar</a>
            <button type="submit" class="btn">Actualizar cita</button>
        </div>
    </div>

    @include('citas._form', ['cita' => $cita])
</form>
@endsection
