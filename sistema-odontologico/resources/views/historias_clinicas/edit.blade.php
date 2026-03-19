@extends('layouts.app')

@section('title', 'Editar historia clínica')

@section('content')
@php
    $origen = (string) request()->query('origen', request()->input('origen', ''));
    $consultaId = (int) request()->query('consulta_id', request()->input('consulta_id', 0));
    $backToParam = trim((string) request()->query('back_to', request()->input('back_to', '')));
    $backTo = null;

    if ($backToParam !== '' && \Illuminate\Support\Str::startsWith($backToParam, url('/'))) {
        $backTo = $backToParam;
    }

    $contextParams = [];
    if ($origen === 'consulta' && $consultaId > 0) {
        $contextParams['origen'] = 'consulta';
        $contextParams['consulta_id'] = $consultaId;
        if ($backTo) {
            $contextParams['back_to'] = $backTo;
        }
    } elseif ($origen === 'consulta_create') {
        $contextParams['origen'] = 'consulta_create';
        if ($backTo) {
            $contextParams['back_to'] = $backTo;
        }
    }

    $cancelUrl = route('historias_clinicas.show', array_merge(['pacienteId' => $paciente->id], $contextParams));
@endphp

<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 4px; font-size:1.1rem;">Editar historia clínica</h1>
    <p class="muted" style="margin:0; font-size:.88rem;">{{ $paciente->nombre_completo }} · {{ $historiaClinica->numero_historia }}</p>
</div>

<form method="POST" action="{{ route('historias_clinicas.update', array_merge(['pacienteId' => $paciente->id], $contextParams)) }}">
    @csrf
    @method('PUT')
    @if(!empty($contextParams['origen']))
        <input type="hidden" name="origen" value="{{ $contextParams['origen'] }}">
        @if(($contextParams['origen'] ?? null) === 'consulta')
            <input type="hidden" name="consulta_id" value="{{ $contextParams['consulta_id'] }}">
        @endif
        @if(!empty($contextParams['back_to']))
            <input type="hidden" name="back_to" value="{{ $contextParams['back_to'] }}">
        @endif
    @endif

    <div class="card" style="margin-bottom:12px;">
        <div class="hc-edit-grid">
            <div class="hc-edit-field">
                <label>Motivo de consulta inicial</label>
                <textarea name="motivo_consulta_inicial" class="obs-edit">{{ old('motivo_consulta_inicial', $historiaClinica->motivo_consulta_inicial) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Antecedentes odontológicos</label>
                <textarea name="antecedentes_odontologicos" class="obs-edit">{{ old('antecedentes_odontologicos', $historiaClinica->antecedentes_odontologicos) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Alteraciones ATM</label>
                <textarea name="alteraciones_atm" class="obs-edit">{{ old('alteraciones_atm', $historiaClinica->alteraciones_atm) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Otros antecedentes</label>
                <textarea name="otros_antecedentes" class="obs-edit">{{ old('otros_antecedentes', $historiaClinica->otros_antecedentes) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Interpretación radiográfica general</label>
                <textarea name="interpretacion_radiografica_general" class="obs-edit">{{ old('interpretacion_radiografica_general', $historiaClinica->interpretacion_radiografica_general) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Diagnósticos definitivos</label>
                <textarea name="diagnosticos_definitivos_texto" class="obs-edit">{{ old('diagnosticos_definitivos_texto', $historiaClinica->diagnosticos_definitivos_texto) }}</textarea>
            </div>
            <div class="hc-edit-field">
                <label>Observaciones generales</label>
                <textarea name="observaciones_generales" class="obs-edit">{{ old('observaciones_generales', $historiaClinica->observaciones_generales) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card" style="display:flex;justify-content:flex-end;gap:8px;">
        <a href="{{ $cancelUrl }}" class="btn" style="background:#64748b;">Cancelar</a>
        <button class="btn" type="submit">Guardar cambios</button>
    </div>
</form>

@push('styles')
<style>
.hc-edit-grid { display: grid; gap: .85rem; }
.hc-edit-field { display: flex; flex-direction: column; gap: .3rem; }
.hc-edit-field label { font-weight: 600; font-size: .88rem; color: #334155; }
.obs-edit {
    width: 100%;
    min-height: 90px;
    padding: .6rem .8rem;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    font-family: inherit;
    font-size: .9rem;
    color: #0f172a;
    resize: vertical;
    box-sizing: border-box;
    transition: border-color .15s, box-shadow .15s;
}
.obs-edit:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); outline: none; }
</style>
@endpush
@endsection
