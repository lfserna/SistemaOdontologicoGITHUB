@extends('layouts.app')

@section('title', 'Editar consulta')

@section('content')
@php
    $backToParam = trim((string) request()->query('back_to', request()->query('volver', '')));
    $backTo = null;

    if ($backToParam !== '' && \Illuminate\Support\Str::startsWith($backToParam, url('/'))) {
        $backTo = $backToParam;
    }

    $showParams = ['id' => $consulta->id];
    if ($backTo) {
        $showParams['back_to'] = $backTo;
    }

    $consultaReturnUrl = route('consultas.show', $showParams);
@endphp

<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Editar consulta</h1>
    <p class="muted" style="margin:0;">Actualiza hallazgos, observaciones y plan de seguimiento.</p>
</div>

@include('consultas.partials.quick_actions', [
    'pacienteId' => (int) $consulta->paciente_id,
    'consultaId' => (int) $consulta->id,
    'contextBackTo' => $consultaReturnUrl,
])

<form method="POST" action="{{ route('consultas.update', $consulta->id) }}">
    @csrf
    @method('PUT')
    @if($backTo)
        <input type="hidden" name="back_to" value="{{ $backTo }}">
    @endif
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
        <div>
            <strong>Acciones principales</strong>
            <p class="muted" style="margin:4px 0 0;">Actualiza o cancela desde la parte superior del formulario.</p>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('consultas.show', $showParams) }}" class="btn" style="background:#64748b;">Cancelar</a>
            <button type="submit" class="btn">Actualizar consulta</button>
        </div>
    </div>

    @include('consultas._form', [
        'consulta' => $consulta,
        'isCreate' => false,
        'prefill' => null,
    ])
</form>
@endsection
