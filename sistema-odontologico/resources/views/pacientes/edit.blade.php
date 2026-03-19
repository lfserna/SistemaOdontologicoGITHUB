@extends('layouts.app')

@section('title', 'Editar paciente')

@section('content')
<div class="page-hero">
    <h1>Editar paciente</h1>
    <p>Actualiza la informacion del paciente manteniendo su historial clinico intacto.</p>
</div>

<form method="POST" action="{{ route('pacientes.update', $paciente->id) }}">
    @csrf
    @method('PUT')
    @include('pacientes._form', ['paciente' => $paciente])

    <div class="card form-actions-row">
        <a href="{{ route('pacientes.show', $paciente->id) }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn">Actualizar paciente</button>
    </div>
</form>
@endsection
