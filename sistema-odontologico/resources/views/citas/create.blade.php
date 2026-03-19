@extends('layouts.app')

@section('title', 'Nueva cita')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Programar cita</h1>
    <p class="muted" style="margin:0;">Registra una nueva atencion en agenda clinica.</p>
</div>

<form method="POST" action="{{ route('citas.store') }}">
    @csrf
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
        <div>
            <strong>Acciones principales</strong>
            <p class="muted" style="margin:4px 0 0;">Guarda o cancela antes de continuar con el resto del formulario.</p>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('citas.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
            <button type="submit" class="btn">Guardar cita</button>
        </div>
    </div>

    @include('citas._form', ['cita' => new \App\Modulos\Citas\Models\Cita(), 'mostrarEstado' => false])
</form>
@endsection
