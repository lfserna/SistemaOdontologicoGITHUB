@php
    /** @var \App\Modulos\Citas\Models\Cita $cita */
    $mostrarEstado = $mostrarEstado ?? true;
    $duracionSeleccionada = (int) old('duracion_minutos', $cita->duracion_minutos_calculada ?? 30);
    $horaInicioSeleccionada = (string) old('hora_inicio', optional($cita->hora_inicio)->format('H:i'));
    $horaFinCalculada = null;

    if (preg_match('/^\d{2}:\d{2}$/', $horaInicioSeleccionada) === 1 && $duracionSeleccionada > 0) {
        $horaFinCalculada = \Carbon\Carbon::createFromFormat('H:i', $horaInicioSeleccionada)
            ->addMinutes($duracionSeleccionada)
            ->format('H:i');
    }
@endphp

<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0;">Datos de la cita</h3>
    <div class="grid-2">
        <div>
            <label>Paciente *</label>
            <select name="paciente_id" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($pacientes as $paciente)
                    <option value="{{ $paciente->id }}" @selected((int) old('paciente_id', $cita->paciente_id) === (int) $paciente->id)>
                        {{ $paciente->nombre_completo }} ({{ $paciente->codigo_paciente }})
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Sucursal *</label>
            <select name="sucursal_id" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($sucursales as $sucursal)
                    @php($defaultSucursal = old('sucursal_id', $cita->sucursal_id ?? ($sucursalIdDefault ?? null)))
                    <option value="{{ $sucursal->id }}" @selected((int) $defaultSucursal === (int) $sucursal->id)>
                        {{ $sucursal->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Especialidad *</label>
            <select name="especialidad_id" id="especialidad_id_cita" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected((int) old('especialidad_id', $cita->especialidad_id) === (int) $especialidad->id)>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="doctor_wrap_cita">
            <label>Doctor *</label>
            <select name="doctor_id" id="doctor_id_cita" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($doctores as $doctor)
                    @php($especialidadesDoctor = $doctor->especialidades->pluck('id')->map(fn ($id) => (int) $id)->implode(','))
                    <option value="{{ $doctor->id }}" data-especialidades="{{ $especialidadesDoctor }}" @selected((int) old('doctor_id', $cita->doctor_id) === (int) $doctor->id)>
                        {{ $doctor->nombre_mostrar }}
                    </option>
                @endforeach
            </select>
            <small id="doctor_msg_cita" style="display:none;margin-top:6px;color:#b91c1c;">No hay doctores disponibles para esta especialidad.</small>
        </div>

        @if($mostrarEstado)
        <div>
            <label>Estado *</label>
            <select name="estado_cita_id" required style="width:100%;">
                @foreach($estados as $estado)
                    <option value="{{ $estado->id }}" @selected((int) old('estado_cita_id', $cita->estado_cita_id) === (int) $estado->id)>
                        {{ $estado->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif
        <div>
            <label>Fecha *</label>
            <input type="date" name="fecha" required value="{{ old('fecha', optional($cita->fecha)->format('Y-m-d')) }}" style="width:100%;">
        </div>

        <div>
            <label>Hora inicio *</label>
            <input type="time" name="hora_inicio" id="hora_inicio" required value="{{ $horaInicioSeleccionada }}" style="width:100%;">
        </div>
        <div>
            <label>Duracion *</label>
            <select name="duracion_minutos" id="duracion_minutos" required style="width:100%;">
                @foreach([15, 20, 30, 45, 60, 90, 120, 180] as $duracion)
                    <option value="{{ $duracion }}" @selected($duracionSeleccionada === $duracion)>{{ $duracion }} minutos</option>
                @endforeach
            </select>
            <small id="hora_fin_calculada" style="display:block;margin-top:6px;color:#64748b;">Finaliza automaticamente a las {{ $horaFinCalculada ?? '--:--' }}.</small>
        </div>
    </div>

    {{-- URL de disponibilidad embebida para JS --}}
    <span id="disponibilidad-url-data" data-url="{{ route('citas.disponibilidad') }}" hidden></span>
    {{-- Indicador de disponibilidad de horario --}}
    @if($cita->exists)
        <input type="hidden" id="cita_id_actual" value="{{ $cita->id }}">
    @endif
    <div id="disponibilidad-status" style="display:none;margin-top:10px;border-radius:8px;padding:8px 12px;font-size:.88rem;"></div>

    <div style="margin-top:10px;">
        <label>Motivo</label>
        <textarea name="motivo" rows="3" style="width:100%;">{{ old('motivo', $cita->motivo) }}</textarea>
    </div>

    <div style="margin-top:10px;">
        <label>Observaciones</label>
        <textarea name="observaciones" rows="3" style="width:100%;">{{ old('observaciones', $cita->observaciones) }}</textarea>
    </div>
</div>

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px; }
label { display:block; font-size:.86rem; margin-bottom:4px; color:#334155; }
input, select, textarea { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
small { font-size:.78rem; }
@media (max-width: 920px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const horaInicio = document.getElementById('hora_inicio');
    const duracion = document.getElementById('duracion_minutos');
    const horaFinCalculada = document.getElementById('hora_fin_calculada');
    const especialidad = document.getElementById('especialidad_id_cita');
    const doctor = document.getElementById('doctor_id_cita');
    const doctorWrap = document.getElementById('doctor_wrap_cita');
    const doctorMsg = document.getElementById('doctor_msg_cita');

    if (!horaInicio || !duracion || !horaFinCalculada) {
        return;
    }

    const actualizarHoraFin = () => {
        if (!horaInicio.value || !duracion.value) {
            horaFinCalculada.textContent = 'Finaliza automaticamente a las --:--.';
            return;
        }

        const [horas, minutos] = horaInicio.value.split(':').map(Number);
        const totalMinutos = (horas * 60) + minutos + Number(duracion.value);
        const horasFinales = String(Math.floor((totalMinutos % 1440) / 60)).padStart(2, '0');
        const minutosFinales = String(totalMinutos % 60).padStart(2, '0');

        horaFinCalculada.textContent = `Finaliza automaticamente a las ${horasFinales}:${minutosFinales}.`;
    };

    horaInicio.addEventListener('input', actualizarHoraFin);
    duracion.addEventListener('change', actualizarHoraFin);
    actualizarHoraFin();

    // ---- Verificación de disponibilidad de horario ----
    const disponibilidadUrl = document.getElementById('disponibilidad-url-data')?.dataset.url || '';
    const disponibilidadStatus = document.getElementById('disponibilidad-status');
    const citaIdActual = document.getElementById('cita_id_actual')?.value || '';
    let disponibilidadTimer = null;
    let disponibilidadOk = null;

    const mostrarDisponibilidad = (disponible, mensaje) => {
        if (!disponibilidadStatus || !mensaje) {
            if (disponibilidadStatus) disponibilidadStatus.style.display = 'none';
            return;
        }
        disponibilidadStatus.style.display = 'block';
        disponibilidadStatus.textContent = mensaje;
        if (disponible) {
            disponibilidadStatus.style.cssText = 'display:block;margin-top:10px;border-radius:8px;padding:8px 12px;font-size:.88rem;background:#dcfce7;color:#166534;border:1px solid #86efac;';
        } else {
            disponibilidadStatus.style.cssText = 'display:block;margin-top:10px;border-radius:8px;padding:8px 12px;font-size:.88rem;background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;';
        }
    };

    const verificarDisponibilidad = () => {
        const fechaInput = document.querySelector('[name="fecha"]');
        const doctorInput = document.getElementById('doctor_id_cita');
        const especialidadInput = document.getElementById('especialidad_id_cita');
        const sucursalInput = document.querySelector('[name="sucursal_id"]');

        const fechaVal = fechaInput?.value || '';
        const horaVal = horaInicio?.value || '';
        const duracionVal = duracion?.value || '';
        const doctorVal = doctorInput?.value || '';
        const especialidadVal = especialidadInput?.value || '';
        const sucursalVal = sucursalInput?.value || '';

        if (!fechaVal || !horaVal || !duracionVal) {
            disponibilidadOk = null;
            if (disponibilidadStatus) disponibilidadStatus.style.display = 'none';
            return;
        }

        if (disponibilidadStatus) {
            disponibilidadStatus.style.cssText = 'display:block;margin-top:10px;border-radius:8px;padding:8px 12px;font-size:.88rem;background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;';
            disponibilidadStatus.textContent = 'Verificando disponibilidad...';
        }

        const params = new URLSearchParams({
            fecha: fechaVal,
            hora_inicio: horaVal,
            duracion_minutos: duracionVal,
            doctor_id: doctorVal,
            especialidad_id: especialidadVal,
            sucursal_id: sucursalVal,
        });
        if (citaIdActual) {
            params.set('cita_id', citaIdActual);
        }

        fetch(`${disponibilidadUrl}?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        })
            .then((r) => r.json())
            .then((data) => {
                disponibilidadOk = Boolean(data.disponible);
                mostrarDisponibilidad(data.disponible, data.mensaje || '');
            })
            .catch(() => {
                disponibilidadOk = null;
                if (disponibilidadStatus) disponibilidadStatus.style.display = 'none';
            });
    };

    const programarVerificacion = () => {
        clearTimeout(disponibilidadTimer);
        disponibilidadOk = null;
        disponibilidadTimer = setTimeout(verificarDisponibilidad, 400);
    };

    horaInicio?.addEventListener('input', programarVerificacion);
    duracion?.addEventListener('change', programarVerificacion);
    document.querySelector('[name="fecha"]')?.addEventListener('change', programarVerificacion);
    document.getElementById('doctor_id_cita')?.addEventListener('change', programarVerificacion);
    document.getElementById('especialidad_id_cita')?.addEventListener('change', programarVerificacion);
    document.querySelector('[name="sucursal_id"]')?.addEventListener('change', programarVerificacion);

    // Interceptar el submit del formulario si el horario no está disponible
    const parentForm = horaInicio?.closest('form');
    if (parentForm) {
        parentForm.addEventListener('submit', function (e) {
            if (disponibilidadOk === false) {
                e.preventDefault();
                mostrarDisponibilidad(false, 'No se puede guardar: el horario no está disponible. Elige otro horario.');
                disponibilidadStatus?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    const opcionesDoctor = doctor ? Array.from(doctor.querySelectorAll('option[value]')) : [];

    const filtrarDoctoresPorEspecialidad = () => {
        if (!especialidad || !doctor || !doctorWrap || !doctorMsg) {
            return;
        }

        const especialidadId = especialidad.value;
        let visibles = [];

        opcionesDoctor.forEach((opcion) => {
            const ids = (opcion.dataset.especialidades || '').split(',').filter(Boolean);
            const visible = !especialidadId || ids.includes(especialidadId);
            opcion.hidden = !visible;
            if (visible) {
                visibles.push(opcion);
            }
        });

        const seleccionActual = doctor.options[doctor.selectedIndex];
        const seleccionVisible = seleccionActual && !seleccionActual.hidden && seleccionActual.value !== '';

        if (!seleccionVisible) {
            doctor.value = '';
        }

        if (visibles.length === 0 && especialidadId) {
            doctor.value = '';
            doctorWrap.style.display = '';
            doctor.style.display = 'none';
            doctorMsg.style.display = 'block';
            return;
        }

        doctor.style.display = '';
        doctorMsg.style.display = 'none';

        if (visibles.length === 1 && especialidadId) {
            doctor.value = visibles[0].value;
            doctorWrap.style.display = 'none';
            programarVerificacion();
            return;
        }

        doctorWrap.style.display = '';
        programarVerificacion();
    };

    if (especialidad) {
        especialidad.addEventListener('change', filtrarDoctoresPorEspecialidad);
        filtrarDoctoresPorEspecialidad();
    }

    // Ejecuta una validación inicial al cargar el formulario.
    programarVerificacion();
});
</script>
@endpush
