@extends('layouts.app')

@section('title', 'Nuevo doctor')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Nuevo doctor</h1>
    <p class="muted" style="margin:0;">Vincula un usuario existente y define sus especialidades clinicas.</p>
</div>

<form method="POST" action="{{ route('doctores.store') }}">
    @csrf
    <div class="card" style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <a href="{{ route('doctores.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
        <button type="submit" class="btn">Guardar doctor</button>
    </div>

    @include('doctores._form', ['doctor' => $doctor])
</form>
@endsection