@extends('layouts.app')

@section('title', 'Editar especialidad')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Editar especialidad</h1>
    <p class="muted" style="margin:0;">Actualiza el catalogo clinico disponible para doctores y atenciones.</p>
</div>

<form method="POST" action="{{ route('especialidades.update', $especialidad->id) }}">
    @csrf
    @method('PUT')
    <div class="card" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <a href="{{ route('especialidades.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
        <button type="submit" class="btn">Actualizar especialidad</button>
    </div>

    @include('especialidades._form', ['especialidad' => $especialidad])
</form>
@endsection