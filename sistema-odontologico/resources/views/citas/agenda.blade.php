@extends('layouts.app')

@section('title', 'Agenda de citas')

@section('content')
@include('citas._nav', ['active' => 'agenda'])

<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('citas.index') }}" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;">
        <input type="date" name="fecha" value="{{ $filtros['fecha'] }}" required>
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
        <div style="display:flex;gap:8px;">
            <a href="{{ route('citas.index') }}" class="btn" style="background:#64748b;">Hoy</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Hora</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Estado</th>
                    <th>Accion</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>
                            {{ optional($cita->hora_inicio)->format('H:i') }} - {{ optional($cita->hora_fin)->format('H:i') }}
                            <div class="muted" style="font-size:.78rem;">{{ $cita->duracion_minutos_calculada ? $cita->duracion_minutos_calculada.' min' : 'Duracion no definida' }}</div>
                        </td>
                        <td>{{ $cita->paciente?->nombre_completo }}</td>
                        <td>{{ $cita->doctor?->nombre_mostrar }}</td>
                        <td>{{ $cita->especialidad?->nombre }}</td>
                        <td>{{ $cita->estado?->nombre }}</td>
                        <td><a href="{{ route('citas.show', $cita->id) }}" class="btn" style="padding:6px 10px;">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:#94a3b8;">No hay citas para la fecha seleccionada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $citas->links() }}</div>
</div>

@push('styles')
<style>
input, select { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; width:100%; }
.tabla { width:100%; border-collapse:collapse; font-size:.93rem; }
.tabla th, .tabla td { text-align:left; padding:10px; border-bottom:1px solid #e5edf6; }
.tabla thead th { background:#f8fafc; border-bottom:2px solid #d7e1ee; }
@media (max-width: 900px) { form[method='GET'] { grid-template-columns: 1fr !important; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector("form[method='GET'][action='{{ route('citas.index') }}']");
    if (!form) {
        return;
    }

    const filtros = form.querySelectorAll('input[type="date"], select');
    filtros.forEach((input) => {
        input.addEventListener('change', function () {
            form.requestSubmit();
        });
    });
});
</script>
@endpush
@endsection
