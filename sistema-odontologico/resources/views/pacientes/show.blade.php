@extends('layouts.app')

@section('title', 'Ficha de paciente')

@section('content')
@php
    $origen = (string) request()->query('origen', '');
    $consultaId = (int) request()->query('consulta_id', 0);
    $backToParam = trim((string) request()->query('back_to', ''));
    $backTo = null;

    if ($backToParam !== '' && \Illuminate\Support\Str::startsWith($backToParam, url('/'))) {
        $backTo = $backToParam;
    }

    $contextoConsulta = $origen === 'consulta' && $consultaId > 0;
    $contextoRegistroConsulta = $origen === 'consulta_create';

    $consultaReturnParams = ['id' => $consultaId];
    if ($backTo) {
        $consultaReturnParams['back_to'] = $backTo;
    }
    $consultaReturnUrl = $contextoConsulta ? route('consultas.show', $consultaReturnParams) : null;
    $registroReturnUrl = $contextoRegistroConsulta
        ? ($backTo ?: route('consultas.create', [
            'paciente_id' => $paciente->id,
            'historia_clinica_id' => $historiaClinica?->id,
        ]))
        : null;

    $contextParams = [];
    if ($contextoConsulta) {
        $contextParams['origen'] = 'consulta';
        $contextParams['consulta_id'] = $consultaId;
        if ($backTo) {
            $contextParams['back_to'] = $backTo;
        }
    } elseif ($contextoRegistroConsulta) {
        $contextParams['origen'] = 'consulta_create';
        if ($backTo) {
            $contextParams['back_to'] = $backTo;
        }
    }

    $historiaLinkParams = array_merge(['pacienteId' => $paciente->id], $contextParams);
@endphp

<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:flex-start;">
        <div>
            <h1 style="margin:0 0 4px;">Ficha de paciente</h1>
            <p class="muted" style="margin:0;">{{ $paciente->codigo_paciente }} · {{ $paciente->nombre_completo }}</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @if($contextoConsulta && $consultaReturnUrl)
            <a href="{{ $consultaReturnUrl }}" class="btn" style="background:#64748b;">Volver a consulta</a>
            @elseif($contextoRegistroConsulta && $registroReturnUrl)
            <a href="{{ $registroReturnUrl }}" class="btn" style="background:#64748b;">Volver a registrar consulta</a>
            @endif
            @permiso('pacientes.editar')
            <a href="{{ route('pacientes.edit', $paciente->id) }}" class="btn" style="background:#0f766e;">Editar</a>
            @endpermiso
            @permiso('historias.ver')
            <a href="{{ route('historias_clinicas.show', $historiaLinkParams) }}" class="btn">Ver historia clinica</a>
            @endpermiso
            <a href="{{ $contextoConsulta && $consultaReturnUrl ? $consultaReturnUrl : ($contextoRegistroConsulta && $registroReturnUrl ? $registroReturnUrl : route('pacientes.index')) }}" class="btn" style="background:#475569;">Volver</a>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Datos personales</h3>
        <p><strong>Nombre:</strong> {{ $paciente->nombre_completo }}</p>
        <p><strong>Fecha nacimiento:</strong> {{ optional($paciente->fecha_nacimiento)->format('d/m/Y') ?? '—' }}</p>
        <p><strong>Edad:</strong> {{ $paciente->edad ?? '—' }}</p>
        <p><strong>Sexo:</strong> {{ $paciente->sexo?->nombre ?? '—' }}</p>
        <p><strong>Estado civil:</strong> {{ $paciente->estadoCivil?->nombre ?? '—' }}</p>
        <p><strong>Estado:</strong> {{ $paciente->activo ? 'Activo' : 'Inactivo' }}</p>
    </div>

    <div class="card">
        <h3>Identificacion y contacto</h3>
        <p><strong>Tipo:</strong> {{ $paciente->tipoIdentificacion?->nombre ?? '—' }}</p>
        <p><strong>Numero:</strong> {{ $paciente->numero_identificacion }}</p>
        <p><strong>Telefono:</strong> {{ $paciente->telefono ?? '—' }}</p>
        <p><strong>Email:</strong> {{ $paciente->email ?? '—' }}</p>
        <p><strong>Direccion:</strong> {{ $paciente->direccion ?? '—' }}</p>
        <p><strong>Barrio / Vereda:</strong> {{ $paciente->barrio_vereda ?? '—' }}</p>
        <p><strong>Ciudad:</strong> {{ $paciente->ciudad ?? '—' }}</p>
    </div>

    <div class="card">
        <h3>Informacion complementaria</h3>
        <p><strong>Ocupacion:</strong> {{ $paciente->ocupacion ?? '—' }}</p>
        <p><strong>Regimen salud:</strong> {{ $paciente->regimen_salud ?? '—' }}</p>
        <p><strong>EPS:</strong> {{ $paciente->eps ?? '—' }}</p>
        <p><strong>Subsidio:</strong> {{ $paciente->subsidio ?? '—' }}</p>
        <p><strong>Observaciones:</strong> {{ $paciente->observaciones ?? '—' }}</p>
    </div>

    <div class="card">
        <h3>Responsable / acompanante</h3>
        <p><strong>Acompanante:</strong> {{ $paciente->acompanante_nombre ?? '—' }}</p>
        <p><strong>Telefono acompanante:</strong> {{ $paciente->acompanante_telefono ?? '—' }}</p>
        <p><strong>Responsable:</strong> {{ $paciente->responsable_nombre ?? '—' }}</p>
        <p><strong>Telefono responsable:</strong> {{ $paciente->responsable_telefono ?? '—' }}</p>
        <p><strong>Parentesco:</strong> {{ $paciente->parentesco ?? '—' }}</p>
    </div>
</div>

<div class="grid-2" style="margin-top:12px;">
    <div class="card">
        <h3>Resumen historia clinica general</h3>
        @if($historiaClinica)
            <p><strong>Numero:</strong> {{ $historiaClinica->numero_historia }}</p>
            <p><strong>Fecha apertura:</strong> {{ optional($historiaClinica->fecha_apertura)->format('d/m/Y') }}</p>
            <p><strong>Motivo inicial:</strong> {{ $historiaClinica->motivo_consulta_inicial ?: '—' }}</p>
            <p><strong>Diagnosticos:</strong> {{ $historiaClinica->diagnosticos_definitivos_texto ?: '—' }}</p>
        @else
            <p class="muted">No existe historia clinica para este paciente.</p>
        @endif
    </div>

    <div class="card">
        <h3>Contactos de emergencia</h3>
        @forelse($paciente->contactosEmergencia as $contacto)
            <div style="padding:10px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:8px;">
                <p style="margin:0 0 4px;"><strong>{{ $contacto->nombre }}</strong></p>
                <p style="margin:0 0 4px;">{{ $contacto->telefono ?? '—' }} · {{ $contacto->parentesco ?? '—' }}</p>
                <p style="margin:0;" class="muted">{{ $contacto->observaciones ?? 'Sin observaciones' }}</p>
            </div>
        @empty
            <p class="muted">No se registraron contactos de emergencia.</p>
        @endforelse
    </div>
</div>

@push('styles')
<style>
.grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 12px; }
.card p { margin: 0 0 7px; }
.card h3 { margin-top: 0; }
@media (max-width: 920px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endpush
@endsection
