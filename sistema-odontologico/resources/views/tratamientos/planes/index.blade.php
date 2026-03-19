@extends('layouts.app')

@section('title', 'Planes de tratamiento')

@section('content')
<div class="page-hero" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
    <div>
        <h1>Planes de tratamiento</h1>
        <p class="muted" style="margin:0;">Propuesta clínica formal por paciente y consulta. Cada plan agrupa los tratamientos acordados y su seguimiento de estado.</p>
    </div>
    @algunoPermiso(['tratamientos.ver','tratamientos.crear'])
    <a href="{{ route('tratamientos.catalogo.index') }}" class="btn btn-secondary">Catálogo de tratamientos</a>
    @endalgunoPermiso
</div>

{{-- FILTROS --}}
<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('tratamientos.planes.index') }}" id="planes-filtros-form" class="ui-grid ui-grid-3">
        <div class="ui-field">
            <label>Consulta</label>
            <select name="consulta_id" id="planes-filtro-consulta">
                <option value="">Todas</option>
                @foreach($consultas as $consulta)
                    <option value="{{ $consulta->id }}" @selected($filtros['consulta_id'] === (int) $consulta->id)>
                        #{{ $consulta->id }} &middot; {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: 'Sin fecha' }} &middot; {{ $consulta->paciente?->nombre_completo ?? 'Sin paciente' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Estado</label>
            <select name="estado" id="planes-filtro-estado">
                <option value="">Todos</option>
                @foreach($estadosPlan as $estado)
                    <option value="{{ $estado }}" @selected($filtros['estado'] === $estado)>{{ ucfirst(str_replace('_', ' ', $estado)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Paciente</label>
            <input type="text" name="paciente_q" id="planes-filtro-paciente" value="{{ $filtros['paciente_q'] }}" placeholder="Nombre o apellido...">
        </div>
    </form>
</div>

{{-- CREAR PLAN --}}
@permiso('planes_tratamiento.crear')
<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0; margin-bottom:4px;">Crear plan de tratamiento</h3>
    <p class="muted" style="margin:0 0 12px 0; font-size:0.85rem;">
        El plan es la propuesta clínica inicial. Después de crearlo podrás agregar detalles y registrar procedimientos realizados.
    </p>
    <form method="POST" action="{{ route('tratamientos.planes.store') }}" class="ui-grid ui-grid-3" id="plan-create-form">
        @csrf
        <div class="ui-field">
            <label>Consulta *</label>
            <select name="consulta_id" id="plan-consulta" required>
                <option value="">Seleccionar consulta...</option>
                @foreach($consultas as $consulta)
                    <option value="{{ $consulta->id }}" data-paciente-id="{{ $consulta->paciente_id }}" data-doctor-id="{{ $consulta->doctor_id }}"
                        @selected(($consultaSeleccionada?->id ?? old('consulta_id')) == $consulta->id)>
                        #{{ $consulta->id }} &middot; {{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') ?: 'Sin fecha' }} &middot; {{ $consulta->paciente?->nombre_completo ?? 'Sin paciente' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Fecha *</label>
            <input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" required>
        </div>
        <div class="ui-field">
            <label>Estado inicial *</label>
            <select name="estado" required>
                @foreach($estadosPlan as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', 'borrador') === $estado)>{{ ucfirst(str_replace('_', ' ', $estado)) }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="paciente_id" id="plan-paciente-id" value="{{ (int) ($consultaSeleccionada?->paciente_id ?? old('paciente_id', 0)) }}">
        <div class="ui-field">
            <label>Doctor responsable</label>
            <select name="doctor_id" id="plan-doctor-id">
                <option value="">Sin asignar</option>
                @foreach($doctores as $doctor)
                    <option value="{{ $doctor->id }}" @selected((int) old('doctor_id', (int) ($doctorPrefillId ?? 0)) === (int) $doctor->id)>
                        {{ $doctor->usuario?->nombres }} {{ $doctor->usuario?->apellidos }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="ui-field">
            <label>Descuento</label>
            <input type="number" step="0.01" min="0" name="descuento" value="{{ old('descuento', '0.00') }}">
        </div>
        <div class="ui-field ui-col-full">
            <label>Observaciones</label>
            <textarea name="observaciones" rows="2">{{ old('observaciones') }}</textarea>
        </div>
        <div class="form-actions-row ui-col-full" style="justify-content:flex-start;">
            <button class="btn" type="submit">Crear plan</button>
        </div>
    </form>
</div>
@endpermiso

{{-- LISTADO --}}
<div class="card">
    <h3 style="margin-top:0;">Listado de planes</h3>
    @if($planes->isEmpty())
        <p class="muted">No hay planes registrados con los filtros seleccionados.</p>
    @else
    <div style="overflow:auto;">
        <table class="table" style="width:100%; min-width:980px;">
            <thead>
                <tr>
                    <th>Plan</th>
                    <th>Consulta</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Detalles</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($planes as $plan)
                    <tr>
                        <td>#{{ $plan->id }} &middot; {{ optional($plan->fecha)->format('d/m/Y') }}</td>
                        <td>#{{ $plan->consulta_id }}</td>
                        <td>{{ $plan->paciente?->nombre_completo ?? '—' }}</td>
                        <td>{{ $plan->doctor?->nombre_mostrar ?? '—' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $plan->estado)) }}</td>
                        <td><strong>{{ number_format((float)$plan->total, 2) }}</strong></td>
                        <td>{{ $plan->detalles->count() }}</td>
                        <td><a href="{{ route('tratamientos.planes.show', $plan->id) }}" class="btn btn-sm">Abrir plan</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    <div style="margin-top:10px;">{{ $planes->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filtrosForm = document.getElementById('planes-filtros-form');
    const pacienteFiltro = document.getElementById('planes-filtro-paciente');
    let timer = null;

    ['planes-filtro-consulta', 'planes-filtro-estado'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => filtrosForm?.submit());
    });
    pacienteFiltro?.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => filtrosForm?.submit(), 350);
    });

    // Sync paciente/doctor al seleccionar consulta
    const consultaSelect = document.getElementById('plan-consulta');
    const pacienteInput  = document.getElementById('plan-paciente-id');
    const doctorInput    = document.getElementById('plan-doctor-id');

    const syncContext = () => {
        const opt = consultaSelect?.selectedOptions?.[0];
        if (!opt) return;
        if (pacienteInput) pacienteInput.value = opt.dataset.pacienteId || '';
        if (doctorInput && !doctorInput.value) doctorInput.value = opt.dataset.doctorId || '';
    };

    consultaSelect?.addEventListener('change', syncContext);
    syncContext();
});
</script>
@endsection
