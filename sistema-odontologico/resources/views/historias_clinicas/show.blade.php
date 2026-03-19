@extends('layouts.app')

@section('title', 'Historia clínica — ' . $paciente->nombre_completo)

@section('content')

@php
    $cntAlergias    = $paciente->alergias->where('activa', true)->count();
    $cntMeds        = $paciente->medicamentos->where('activo', true)->count();
    $cntAlertas     = $paciente->alertas->where('activa', true)->count();
    $cntAntecSi     = $paciente->antecedentesMedicos->where('respuesta', true)->count();
    $totalAnteced   = count($tiposAntecedentes);
    $cntMedsTotal   = $paciente->medicamentos->count();
    $cntAlergiasTotal = $paciente->alergias->count();
    $cntAlertasAct  = $paciente->alertas->where('activa', true)->count();
    $cntNotas       = $paciente->notas->count();
    $cntConsultas   = $paciente->consultas->count();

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

    $pacienteLinkParams = array_merge(['id' => $paciente->id], $contextParams);
    $odontogramaLinkParams = $contextoConsulta
        ? array_merge(['consultaId' => $consultaId], $contextParams)
        : array_merge(['pacienteId' => $paciente->id], $contextParams);
@endphp

{{-- CABECERA DEL PACIENTE --}}
<div class="hc-hero">
    <div class="hc-hero-left">
        <h1 class="hc-hero-name">{{ $paciente->nombre_completo }}</h1>
        <p class="hc-hero-sub">
            Historia: <strong>{{ $historiaClinica->numero_historia }}</strong>
            &nbsp;·&nbsp; Apertura: {{ optional($historiaClinica->fecha_apertura)->format('d/m/Y') ?: '—' }}
        </p>
        <div class="hc-hero-badges">
            @if($cntAlergias)
                <span class="hc-badge danger">⚠ {{ $cntAlergias }} alergia{{ $cntAlergias != 1 ? 's' : '' }} activa{{ $cntAlergias != 1 ? 's' : '' }}</span>
            @endif
            @if($cntMeds)
                <span class="hc-badge ok">💊 {{ $cntMeds }} medicamento{{ $cntMeds != 1 ? 's' : '' }} activo{{ $cntMeds != 1 ? 's' : '' }}</span>
            @endif
            @if($cntAlertas)
                <span class="hc-badge warn">🔔 {{ $cntAlertas }} alerta{{ $cntAlertas != 1 ? 's' : '' }} activa{{ $cntAlertas != 1 ? 's' : '' }}</span>
            @endif
        </div>
    </div>
    <div class="hc-hero-actions">
        @if($contextoConsulta && $consultaReturnUrl)
            <a href="{{ $consultaReturnUrl }}" class="btn" style="background:#64748b;">Volver a consulta</a>
        @elseif($contextoRegistroConsulta && $registroReturnUrl)
            <a href="{{ $registroReturnUrl }}" class="btn" style="background:#64748b;">Volver a registrar consulta</a>
        @endif
        @permiso('odontograma.ver')
            @if($contextoConsulta)
                <a href="{{ route('odontograma.consultas.show', $odontogramaLinkParams) }}" class="btn">Ver odontograma</a>
            @else
                <a href="{{ route('odontograma.historias.show', $odontogramaLinkParams) }}" class="btn">Ver odontograma</a>
            @endif
        @endpermiso
        <a href="{{ route('pacientes.show', $pacienteLinkParams) }}" class="btn" style="background:#64748b;">← Volver a paciente</a>
    </div>
</div>

{{-- ACCESOS RÁPIDOS --}}
<nav class="hc-quicknav" aria-label="Ir a sección">
    <button class="hc-nav-btn" onclick="openAndScroll('sec-resumen')" type="button">📋 Resumen</button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-antecedentes')" type="button">
        🩺 Antecedentes
        @if($paciente->antecedentesMedicos->isNotEmpty())
            <span class="hc-nav-count">{{ $cntAntecSi }}/{{ $totalAnteced }}</span>
        @endif
    </button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-medicamentos')" type="button">
        💊 Medicamentos
        @if($cntMedsTotal) <span class="hc-nav-count">{{ $cntMeds }} activo{{ $cntMeds != 1 ? 's' : '' }}</span> @endif
    </button>
    <button class="hc-nav-btn {{ $cntAlergias ? 'hc-nav-btn--danger' : '' }}" onclick="openAndScroll('sec-alergias')" type="button">
        ⚕ Alergias
        @if($cntAlergiasTotal) <span class="hc-nav-count">{{ $cntAlergias }} activa{{ $cntAlergias != 1 ? 's' : '' }}</span> @endif
    </button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-habitos')" type="button">
        🦷 Hábitos
        @if($paciente->habitoOral) <span class="hc-nav-count">✓</span> @endif
    </button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-higiene')" type="button">
        🪥 Higiene
        @if($paciente->higieneOral) <span class="hc-nav-count">{{ $nivelesHigiene[$paciente->higieneOral->nivel_higiene] ?? '✓' }}</span> @endif
    </button>
    <button class="hc-nav-btn {{ $cntAlertasAct ? 'hc-nav-btn--warn' : '' }}" onclick="openAndScroll('sec-alertas')" type="button">
        🔔 Alertas
        @if($cntAlertasAct) <span class="hc-nav-count">{{ $cntAlertasAct }}</span> @endif
    </button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-notas')" type="button">
        📝 Notas
        @if($cntNotas) <span class="hc-nav-count">{{ $cntNotas }}</span> @endif
    </button>
    <button class="hc-nav-btn" onclick="openAndScroll('sec-consultas')" type="button">
        🗂 Consultas
        @if($cntConsultas) <span class="hc-nav-count">{{ $cntConsultas }}</span> @endif
    </button>
</nav>

{{-- SECCIONES COLAPSABLES --}}
<div class="hc-sections" id="hc-sections" data-paciente="{{ $paciente->id }}">

    {{-- RESUMEN --}}
    <section class="hc-section" id="sec-resumen">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-resumen')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">📋</span>
                <span>Resumen de historia clínica</span>
                <span class="hc-sec-badge badge-off">
                    Apertura {{ optional($historiaClinica->fecha_apertura)->format('d/m/Y') ?: 'sin fecha' }}
                </span>
            </div>
            <div class="hc-sec-right">
                @permiso('historias.editar')
                    <a href="{{ route('historias_clinicas.edit', array_merge(['pacienteId' => $paciente->id], $contextParams)) }}" class="hc-sec-action-btn" onclick="event.stopPropagation()">Editar</a>
                @endpermiso
                <span class="hc-chevron">›</span>
            </div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.resumen_general')
        </div>
    </section>

    {{-- ANTECEDENTES MÉDICOS --}}
    <section class="hc-section" id="sec-antecedentes">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-antecedentes')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">🩺</span>
                <span>Antecedentes médicos</span>
                @if($paciente->antecedentesMedicos->isNotEmpty())
                    <span class="hc-sec-badge {{ $cntAntecSi ? 'badge-warn' : 'badge-ok' }}">
                        {{ $cntAntecSi }} positivo{{ $cntAntecSi != 1 ? 's' : '' }} de {{ $totalAnteced }}
                    </span>
                @else
                    <span class="hc-sec-badge badge-off">Sin registro</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.antecedentes_medicos')
        </div>
    </section>

    {{-- MEDICAMENTOS --}}
    <section class="hc-section" id="sec-medicamentos">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-medicamentos')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">💊</span>
                <span>Medicamentos</span>
                @if($cntMedsTotal)
                    <span class="hc-sec-badge {{ $cntMeds ? 'badge-ok' : 'badge-off' }}">
                        {{ $cntMedsTotal }} registrado{{ $cntMedsTotal != 1 ? 's' : '' }}, {{ $cntMeds }} activo{{ $cntMeds != 1 ? 's' : '' }}
                    </span>
                @else
                    <span class="hc-sec-badge badge-off">Sin registro</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.medicamentos')
        </div>
    </section>

    {{-- ALERGIAS --}}
    <section class="hc-section" id="sec-alergias">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-alergias')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">⚕</span>
                <span>Alergias</span>
                @if($cntAlergiasTotal)
                    <span class="hc-sec-badge {{ $cntAlergias ? 'badge-danger' : 'badge-off' }}">
                        {{ $cntAlergiasTotal }} registrada{{ $cntAlergiasTotal != 1 ? 's' : '' }}, {{ $cntAlergias }} activa{{ $cntAlergias != 1 ? 's' : '' }}
                    </span>
                @else
                    <span class="hc-sec-badge badge-off">Sin alergias registradas</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.alergias')
        </div>
    </section>

    {{-- HÁBITOS ORALES --}}
    <section class="hc-section" id="sec-habitos">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-habitos')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">🦷</span>
                <span>Hábitos orales</span>
                @if($paciente->habitoOral)
                    <span class="hc-sec-badge badge-ok">Registro cargado</span>
                @else
                    <span class="hc-sec-badge badge-off">Sin registro</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.habitos_orales')
        </div>
    </section>

    {{-- HIGIENE ORAL --}}
    <section class="hc-section" id="sec-higiene">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-higiene')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">🪥</span>
                <span>Higiene oral</span>
                @if($paciente->higieneOral)
                    <span class="hc-sec-badge badge-ok">
                        Higiene {{ $nivelesHigiene[$paciente->higieneOral->nivel_higiene] ?? '—' }}
                    </span>
                @else
                    <span class="hc-sec-badge badge-off">Sin registro</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.higiene_oral')
        </div>
    </section>

    {{-- ALERTAS --}}
    <section class="hc-section" id="sec-alertas">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-alertas')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">🔔</span>
                <span>Alertas del paciente</span>
                @if($paciente->alertas->isNotEmpty())
                    <span class="hc-sec-badge {{ $cntAlertasAct ? 'badge-danger' : 'badge-off' }}">
                        {{ $cntAlertasAct }} activa{{ $cntAlertasAct != 1 ? 's' : '' }} de {{ $paciente->alertas->count() }}
                    </span>
                @else
                    <span class="hc-sec-badge badge-off">Sin alertas</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.alertas')
        </div>
    </section>

    {{-- NOTAS CLÍNICAS --}}
    <section class="hc-section" id="sec-notas">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-notas')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">📝</span>
                <span>Notas clínicas</span>
                @if($cntNotas)
                    <span class="hc-sec-badge badge-ok">{{ $cntNotas }} nota{{ $cntNotas != 1 ? 's' : '' }}</span>
                @else
                    <span class="hc-sec-badge badge-off">Sin notas</span>
                @endif
            </div>
            <div class="hc-sec-right"><span class="hc-chevron">›</span></div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.notas')
        </div>
    </section>

    {{-- HISTORIAL DE CONSULTAS --}}
    <section class="hc-section" id="sec-consultas">
        <div class="hc-sec-hdr" onclick="toggleSection('sec-consultas')" role="button" tabindex="0">
            <div class="hc-sec-title">
                <span class="hc-sec-icon">🗂</span>
                <span>Historial de consultas</span>
                @if($cntConsultas)
                    <span class="hc-sec-badge badge-ok">{{ $cntConsultas }} consulta{{ $cntConsultas != 1 ? 's' : '' }}</span>
                @else
                    <span class="hc-sec-badge badge-off">Sin consultas registradas</span>
                @endif
            </div>
            <div class="hc-sec-right">
                @permiso('consultas.crear')
                    <a
                        href="{{ route('consultas.create', ['paciente_id' => $paciente->id, 'historia_clinica_id' => $historiaClinica->id]) }}"
                        class="hc-sec-action-btn"
                        onclick="event.stopPropagation()"
                    >Nueva consulta</a>
                @endpermiso
                <span class="hc-chevron">›</span>
            </div>
        </div>
        <div class="hc-sec-body">
            @include('historias_clinicas.partials.consultas')
        </div>
    </section>

</div>{{-- /.hc-sections --}}

@push('styles')
<style>
/* ---- HERO ---- */
.hc-hero {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    flex-wrap: wrap;
    background: #fff;
    border: 1px solid #d7e1ee;
    border-radius: 12px;
    padding: 1rem 1.2rem;
    margin-bottom: .75rem;
}
.hc-hero-name { margin: 0 0 .2rem; font-size: 1.15rem; font-weight: 700; color: #0f172a; }
.hc-hero-sub { margin: 0 0 .45rem; font-size: .87rem; color: #64748b; }
.hc-hero-badges { display: flex; flex-wrap: wrap; gap: .4rem; }
.hc-hero-actions { display: flex; gap: .5rem; align-items: center; flex-wrap: wrap; }

/* ---- QUICK NAV ---- */
.hc-quicknav {
    display: flex;
    flex-wrap: wrap;
    gap: .35rem;
    margin-bottom: .75rem;
}
.hc-nav-btn {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    border: 1px solid #d7e1ee;
    background: #f8fafc;
    color: #334155;
    border-radius: 999px;
    padding: .3rem .7rem;
    font-size: .82rem;
    cursor: pointer;
    white-space: nowrap;
    transition: background .12s, border-color .12s;
}
.hc-nav-btn:hover, .hc-nav-btn:focus { background: #e2e8f0; border-color: #94a3b8; outline: none; }
.hc-nav-btn--danger { border-color: #fca5a5; background: #fff1f2; color: #991b1b; }
.hc-nav-btn--warn { border-color: #fcd34d; background: #fffbeb; color: #92400e; }
.hc-nav-count {
    background: #e2e8f0;
    color: #475569;
    border-radius: 999px;
    padding: .05rem .4rem;
    font-size: .75rem;
    font-weight: 600;
}

/* ---- BADGES ---- */
.hc-badge {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: .2rem .6rem;
    font-size: .78rem;
    font-weight: 500;
}
.hc-badge.ok, .badge.ok { background: #dcfce7; color: #166534; }
.hc-badge.danger, .badge.danger { background: #fee2e2; color: #991b1b; }
.hc-badge.warn { background: #fef3c7; color: #92400e; }
.hc-badge.info, .badge.info { background: #e2e8f0; color: #334155; }
.badge { display: inline-flex; align-items: center; border-radius: 999px; padding: .2rem .55rem; font-size: .78rem; }
.badge.off { background: #f1f5f9; color: #64748b; }

/* ---- SECTIONS ---- */
.hc-sections { display: grid; gap: .55rem; }
.hc-section { border: 1px solid #d7e1ee; border-radius: 12px; overflow: hidden; background: #fff; }

.hc-sec-hdr {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: .75rem;
    padding: .8rem 1rem;
    cursor: pointer;
    background: #f8fafc;
    user-select: none;
    transition: background .12s;
}
.hc-sec-hdr:hover { background: #eef2f8; }
.hc-section.is-open > .hc-sec-hdr {
    background: #eff6ff;
    border-bottom: 1px solid #dbeafe;
}
.hc-sec-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-weight: 600;
    font-size: .95rem;
    color: #0f172a;
    flex-wrap: wrap;
}
.hc-sec-icon { font-size: 1rem; line-height: 1; }
.hc-sec-right { display: flex; align-items: center; gap: .6rem; flex-shrink: 0; }
.hc-sec-action-btn {
    font-size: .8rem;
    padding: .2rem .6rem;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    background: #fff;
    color: #334155;
    text-decoration: none;
    white-space: nowrap;
    transition: background .12s;
}
.hc-sec-action-btn:hover { background: #e2e8f0; }
.hc-sec-badge {
    font-size: .75rem;
    padding: .15rem .55rem;
    border-radius: 999px;
    font-weight: 500;
    white-space: nowrap;
}
.badge-ok { background: #dcfce7; color: #166534; }
.badge-off { background: #f1f5f9; color: #64748b; }
.badge-danger { background: #fee2e2; color: #991b1b; }
.badge-warn { background: #fef3c7; color: #92400e; }
.hc-chevron {
    font-size: 1.25rem;
    color: #94a3b8;
    display: inline-block;
    transition: transform .2s ease;
    font-style: normal;
    line-height: 1;
}
.hc-section.is-open > .hc-sec-hdr .hc-chevron { transform: rotate(90deg); }

.hc-sec-body { display: none; padding: .9rem 1rem 1rem; }
.hc-section.is-open > .hc-sec-body { display: block; }

/* ---- CONTENT ELEMENTS ---- */
.hc-grid { display: grid; gap: .65rem; }
.hc-grid.two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.hc-grid .full { grid-column: 1 / -1; }
.hc-grid label,
.hc-field-label { display: block; margin-bottom: .3rem; font-weight: 600; font-size: .87rem; color: #334155; }
.hc-readonly {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    padding: .5rem .65rem;
    min-height: 2.1rem;
    font-size: .9rem;
    color: #0f172a;
}
.hc-readonly.multiline { white-space: pre-line; min-height: 3rem; }
.hc-actions { display: flex; gap: .5rem; margin-top: .5rem; flex-wrap: wrap; align-items: center; }

/* OBSERVACIONES */
.obs-field { width: 100%; }
.obs-label { display: block; margin-bottom: .35rem; font-weight: 600; font-size: .87rem; color: #334155; }
.obs-textarea {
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
    transition: border-color .15s, box-shadow .15s;
    box-sizing: border-box;
}
.obs-textarea:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.1); outline: none; }

/* TABLA */
.table-wrap { overflow-x: auto; }
.hc-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
.hc-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    padding: .5rem .7rem;
    border-bottom: 2px solid #d7e1ee;
    text-align: left;
    white-space: nowrap;
}
.hc-table td { padding: .5rem .7rem; border-bottom: 1px solid #eef2f8; vertical-align: top; }
.hc-table tbody tr:last-child td { border-bottom: none; }

/* NOTAS */
.hc-notes-list { display: grid; gap: .6rem; }
.hc-note { border: 1px solid #d7e1ee; border-radius: 10px; padding: .7rem .9rem; background: #f8fafc; }
.hc-note h4 { margin: 0 0 .15rem; font-size: .95rem; }
.hc-note-meta { font-size: .82rem; color: #64748b; margin-bottom: .35rem; }

/* ANTECEDENTES CARD */
.hc-card-soft { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: .6rem .75rem; }
.hc-card-soft label { font-weight: 600; font-size: .87rem; display: block; margin-bottom: .2rem; }

.muted { color: #64748b; font-size: .88rem; }

/* FORM ELEMENTS */
input, select, textarea {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: .45rem .6rem;
    font-family: inherit;
    font-size: .9rem;
    width: 100%;
    box-sizing: border-box;
    color: #0f172a;
    background: #fff;
}
input:focus, select:focus, textarea:focus { border-color: #3b82f6; outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
label { display: block; margin-bottom: .25rem; font-weight: 600; font-size: .87rem; color: #334155; }
.hc-sec-body .form-sep { margin-top: .9rem; padding-top: .9rem; border-top: 1px solid #e2e8f0; }

@media (max-width: 768px) {
    .hc-grid.two { grid-template-columns: 1fr; }
    .hc-quicknav { gap: .25rem; }
    .hc-hero { flex-direction: column; }
}
</style>
@endpush

<script>
(function () {
    var STORAGE_KEY = 'hc-open-secs-{{ $paciente->id }}';

    function getSections() {
        try { return JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '[]'); }
        catch (e) { return []; }
    }

    function saveSections(ids) {
        try { sessionStorage.setItem(STORAGE_KEY, JSON.stringify(ids)); } catch (e) {}
    }

    function openSection(id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.classList.add('is-open');
        var open = getSections();
        if (open.indexOf(id) === -1) { open.push(id); saveSections(open); }
    }

    function closeSection(id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('is-open');
        saveSections(getSections().filter(function (s) { return s !== id; }));
    }

    window.toggleSection = function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (el.classList.contains('is-open')) { closeSection(id); }
        else { openSection(id); }
    };

    window.openAndScroll = function (id) {
        openSection(id);
        requestAnimationFrame(function () {
            var el = document.getElementById(id);
            if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        var params = new URLSearchParams(window.location.search);
        var targetSection = params.get('open_section');

        if (targetSection) {
            // Primero restaurar las secciones guardadas, luego abrir/scrollar la indicada
            getSections().forEach(openSection);
            var targetId = 'sec-' + targetSection;
            openSection(targetId);
            requestAnimationFrame(function () {
                var el = document.getElementById(targetId);
                if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
            });
            // Limpiar el param de la URL sin recargar
            var url = new URL(window.location.href);
            url.searchParams.delete('open_section');
            history.replaceState(null, '', url.toString());
        } else {
            var saved = getSections();
            if (saved.length === 0) {
                // Primera visita: abrir Resumen por defecto
                openSection('sec-resumen');
            } else {
                saved.forEach(openSection);
            }
        }

        // Soporte teclado para headers de sección
        document.querySelectorAll('.hc-sec-hdr').forEach(function (hdr) {
            hdr.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    hdr.click();
                }
            });
        });
    });
})();
</script>

@endsection
