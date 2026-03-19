@extends('layouts.app')

@section('title', 'Nueva especialidad')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Nueva especialidad</h1>
    <p class="muted" style="margin:0;">Registra una especialidad para asociarla a doctores, citas y consultas.</p>
</div>

<form method="POST" action="{{ route('especialidades.store') }}">
    @csrf
    <div class="card" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <a href="{{ route('especialidades.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
        <button type="submit" class="btn">Guardar especialidad</button>
    </div>

    @include('especialidades._form', ['especialidad' => $especialidad])
</form>
@endsection