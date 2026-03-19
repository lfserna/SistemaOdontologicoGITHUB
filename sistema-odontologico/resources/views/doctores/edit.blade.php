@extends('layouts.app')

@section('title', 'Editar doctor')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Editar doctor</h1>
    <p class="muted" style="margin:0;">Actualiza usuario asociado, registro profesional y especialidades.</p>
</div>

<form method="POST" action="{{ route('doctores.update', $doctor->id) }}">
    @csrf
    @method('PUT')
    <div class="card" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <a href="{{ route('doctores.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
        <button type="submit" class="btn">Actualizar doctor</button>
    </div>

    @include('doctores._form', ['doctor' => $doctor])
</form>
@endsection