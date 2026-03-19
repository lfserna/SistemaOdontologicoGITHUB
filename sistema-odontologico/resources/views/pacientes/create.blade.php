@extends('layouts.app')

@section('title', 'Registrar paciente')

@section('content')
<div class="page-hero">
    <h1>Registro de paciente</h1>
    <p>Completa la ficha administrativa para generar una historia clinica organizada y consistente.</p>
</div>

<form method="POST" action="{{ route('pacientes.store') }}">
    @csrf
    @include('pacientes._form', ['paciente' => new \App\Modulos\Pacientes\Models\Paciente()])

    <div class="card form-actions-row">
        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn">Guardar paciente</button>
    </div>
</form>
@endsection
