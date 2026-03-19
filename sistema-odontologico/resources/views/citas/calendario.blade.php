@extends('layouts.app')

@section('title', 'Calendario de citas')

@section('content')
@include('citas._nav', ['active' => 'calendario'])

<div class="card" style="margin-bottom:12px;">
    <form id="filtros-calendario" method="GET" action="{{ route('citas.calendario') }}" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;">
        <input type="date" name="fecha" value="{{ $filtros['fecha'] }}">

        <select name="doctor_id">
            <option value="">Todos los doctores</option>
            @foreach($doctores as $doctor)
                <option value="{{ $doctor->id }}" @selected((string) $filtros['doctor_id'] === (string) $doctor->id)>{{ $doctor->nombre_mostrar }}</option>
            @endforeach
        </select>

        <select name="estado_cita_id">
            <option value="">Todos los estados</option>
            @foreach($estados as $estado)
                <option value="{{ $estado->id }}" @selected((string) $filtros['estado_cita_id'] === (string) $estado->id)>{{ $estado->nombre }}</option>
            @endforeach
        </select>

        <div style="display:flex;gap:8px;align-items:center;">
            <a class="btn" href="{{ route('citas.calendario') }}" style="background:#64748b;">Limpiar</a>
        </div>
    </form>
</div>

@php
    $citasPorFecha = $citas->groupBy(fn ($cita) => optional($cita->fecha)->format('Y-m-d'));
    $coloresCodigo = [
        'pendiente' => '#2563eb',
        'confirmada' => '#16a34a',
        'atendida' => '#0f766e',
        'cancelada' => '#dc2626',
        'no_asistio' => '#b45309',
    ];
@endphp

<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
        <h3 style="margin:0;">{{ $fechaCalendario->isoFormat('MMMM YYYY') }}</h3>
        <p class="muted" style="margin:0;">Calendario clínico con colores por estado.</p>
    </div>
</div>

<div class="calendar-desktop">
    <div class="calendar-grid calendar-head">
        @foreach(['Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab', 'Dom'] as $dia)
            <div class="calendar-head-cell">{{ $dia }}</div>
        @endforeach
    </div>

    <div class="calendar-grid calendar-body">
        @foreach($periodo as $dia)
            @php
                $fechaClave = $dia->format('Y-m-d');
                $items = $citasPorFecha->get($fechaClave, collect());
                $esMesActual = $dia->month === $fechaCalendario->month;
            @endphp
            <div class="day-cell {{ $esMesActual ? '' : 'day-muted' }}" data-date="{{ $fechaClave }}">
                <div class="day-number">{{ $dia->day }}</div>
                <div class="events-wrap">
                    @foreach($items as $cita)
                        @php
                            $codigoEstado = $cita->estado?->codigo;
                            $colorEstado = $cita->estado?->color ?: ($coloresCodigo[$codigoEstado] ?? '#64748b');
                        @endphp
                        <button
                            type="button"
                            class="event-chip js-open-cita-modal"
                            style="--estado-color: {{ $colorEstado }};"
                            data-hora="{{ optional($cita->hora_inicio)->format('H:i') }} - {{ optional($cita->hora_fin)->format('H:i') }}"
                            data-paciente="{{ $cita->paciente?->nombre_completo }}"
                            data-doctor="{{ $cita->doctor?->nombre_mostrar }}"
                            data-especialidad="{{ $cita->especialidad?->nombre }}"
                            data-estado="{{ $cita->estado?->nombre ?? 'Sin estado' }}"
                            data-url="{{ route('citas.show', $cita->id) }}"
                        >
                            <div class="chip-hour">{{ optional($cita->hora_inicio)->format('H:i') }}–{{ optional($cita->hora_fin)->format('H:i') }}</div>
                            <div class="chip-text">{{ $cita->paciente?->nombre_completo }}</div>
                            <div class="chip-meta">{{ $cita->doctor?->nombre_mostrar }} · {{ $cita->especialidad?->nombre }}</div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="calendar-mobile">
    @foreach($periodo as $dia)
        @php
            $fechaClave = $dia->format('Y-m-d');
            $items = $citasPorFecha->get($fechaClave, collect());
        @endphp

        @if($items->isNotEmpty())
        <div class="mobile-day" data-date="{{ $fechaClave }}">
            <div class="mobile-day-title">{{ $dia->isoFormat('ddd D [de] MMM') }}</div>
            <div class="mobile-events">
                @foreach($items as $cita)
                    @php
                        $codigoEstado = $cita->estado?->codigo;
                        $colorEstado = $cita->estado?->color ?: ($coloresCodigo[$codigoEstado] ?? '#64748b');
                    @endphp
                    <button
                        type="button"
                        class="mobile-chip js-open-cita-modal"
                        style="--estado-color: {{ $colorEstado }};"
                        data-hora="{{ optional($cita->hora_inicio)->format('H:i') }} - {{ optional($cita->hora_fin)->format('H:i') }}"
                        data-paciente="{{ $cita->paciente?->nombre_completo }}"
                        data-doctor="{{ $cita->doctor?->nombre_mostrar }}"
                        data-especialidad="{{ $cita->especialidad?->nombre }}"
                        data-estado="{{ $cita->estado?->nombre ?? 'Sin estado' }}"
                        data-url="{{ route('citas.show', $cita->id) }}"
                    >
                        <span class="mobile-hour">{{ optional($cita->hora_inicio)->format('H:i') }}–{{ optional($cita->hora_fin)->format('H:i') }}</span>
                    </button>
                @endforeach
            </div>
        </div>
        @endif
    @endforeach
</div>

<div id="modal-cita" class="modal-cita" aria-hidden="true">
    <div class="modal-card">
        <h3 style="margin:0 0 8px;">Detalle rápido de cita</h3>
        <p><strong>Hora:</strong> <span data-role="hora">-</span></p>
        <p><strong>Paciente:</strong> <span data-role="paciente">-</span></p>
        <p><strong>Doctor:</strong> <span data-role="doctor">-</span></p>
        <p><strong>Especialidad:</strong> <span data-role="especialidad">-</span></p>
        <p><strong>Estado:</strong> <span data-role="estado">-</span></p>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
            <button type="button" class="btn" data-role="cerrar-modal" style="background:#64748b;">Cerrar</button>
            <a href="#" class="btn" data-role="ver-cita">Ver cita</a>
        </div>
    </div>
</div>

@push('styles')
<style>
input, select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; width:100%; }
.calendar-grid { display:grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
.calendar-head-cell { padding:8px; font-weight:600; font-size:.85rem; color:#334155; border-bottom:1px solid #dbe4ef; }
.day-cell { min-height:160px; border-right:1px solid #e5edf6; border-bottom:1px solid #e5edf6; padding:6px; }
.day-cell:nth-child(7n) { border-right:0; }
.day-muted { background:#f8fafc; }
.day-today { background:#ecfeff; box-shadow: inset 0 0 0 2px #06b6d4; }
.day-today .day-number { color:#0e7490; font-weight:700; }
.day-number { font-size:.82rem; color:#475569; margin-bottom:6px; }
.events-wrap { display:flex; flex-direction:column; gap:6px; }
.event-chip { border:0; border-left:4px solid var(--estado-color); border-radius:8px; background:#f1f5f9; padding:6px; text-align:left; cursor:pointer; }
.chip-hour { font-weight:700; font-size:.8rem; color:#0f172a; }
.chip-text { font-size:.78rem; color:#1e293b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.chip-meta { font-size:.72rem; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.calendar-mobile { display:none; }
.mobile-day { margin-bottom:10px; }
.mobile-day-today .mobile-day-title { color:#0e7490; font-weight:700; }
.mobile-day-title { font-size:.85rem; color:#334155; margin-bottom:6px; }
.mobile-events { display:flex; gap:6px; flex-wrap:wrap; }
.mobile-chip { border:0; border-radius:8px; background:var(--estado-color); color:#fff; padding:8px 10px; cursor:pointer; }
.mobile-hour { font-size:.85rem; font-weight:600; }
.modal-cita { position:fixed; inset:0; background:rgba(15,23,42,.55); display:none; align-items:center; justify-content:center; padding:16px; z-index:60; }
.modal-cita.open { display:flex; }
.modal-card { width:min(420px, 100%); background:#fff; border-radius:12px; border:1px solid #dbe4ef; padding:14px; }
.modal-card p { margin:0 0 6px; }
@media (max-width: 1100px) { form[method='GET'] { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; } }
@media (max-width: 900px) {
    .calendar-desktop { display:none; }
    .calendar-mobile { display:block; }
}
@media (max-width: 700px) { form[method='GET'] { grid-template-columns: 1fr !important; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filtrosForm = document.getElementById('filtros-calendario');

    if (filtrosForm) {
        const filtrosAuto = filtrosForm.querySelectorAll('input[type="date"], select');
        filtrosAuto.forEach((input) => {
            input.addEventListener('change', function () {
                filtrosForm.requestSubmit();
            });
        });
    }

    const modal = document.getElementById('modal-cita');
    const closeBtn = modal?.querySelector('[data-role="cerrar-modal"]');
    const viewLink = modal?.querySelector('[data-role="ver-cita"]');

    const setText = (role, value) => {
        const node = modal?.querySelector(`[data-role="${role}"]`);
        if (node) {
            node.textContent = value || '-';
        }
    };

    document.querySelectorAll('.js-open-cita-modal').forEach((button) => {
        button.addEventListener('click', function () {
            setText('hora', button.dataset.hora);
            setText('paciente', button.dataset.paciente);
            setText('doctor', button.dataset.doctor);
            setText('especialidad', button.dataset.especialidad);
            setText('estado', button.dataset.estado);
            if (viewLink) {
                viewLink.href = button.dataset.url || '#';
            }
            modal?.classList.add('open');
            modal?.setAttribute('aria-hidden', 'false');
        });
    });

    closeBtn?.addEventListener('click', function () {
        modal?.classList.remove('open');
        modal?.setAttribute('aria-hidden', 'true');
    });

    modal?.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        }
    });

    const marcarFechaActual = () => {
        const ahora = new Date();
        const yyyy = ahora.getFullYear();
        const mm = String(ahora.getMonth() + 1).padStart(2, '0');
        const dd = String(ahora.getDate()).padStart(2, '0');
        const hoy = `${yyyy}-${mm}-${dd}`;

        document.querySelectorAll('.day-cell[data-date]').forEach((cell) => {
            cell.classList.toggle('day-today', cell.getAttribute('data-date') === hoy);
        });

        document.querySelectorAll('.mobile-day[data-date]').forEach((cell) => {
            cell.classList.toggle('mobile-day-today', cell.getAttribute('data-date') === hoy);
        });
    };

    marcarFechaActual();
    setInterval(marcarFechaActual, 60000);
});
</script>
@endpush
@endsection
