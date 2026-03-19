@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card" style="margin-bottom:12px;">
        <h1 style="margin:0 0 8px;">Dashboard</h1>
        <p class="muted" style="margin:0;">Bienvenido al sistema odontologico.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
        <div class="card">
            <strong>Pacientes</strong>
            <p class="muted">Modulo en construccion.</p>
        </div>
        <div class="card">
            <strong>Citas</strong>
            <p class="muted">Modulo en construccion.</p>
        </div>
        <div class="card">
            <strong>Consultas</strong>
            <p class="muted">Modulo en construccion.</p>
        </div>
        <div class="card">
            <strong>Inventario</strong>
            <p class="muted">Modulo en construccion.</p>
        </div>
    </div>
@endsection
