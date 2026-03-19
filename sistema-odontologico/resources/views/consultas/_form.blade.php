@php
    /** @var \App\Modulos\Consultas\Models\Consulta $consulta */
    $isCreate = ($isCreate ?? false) === true;
    $duracionProximaCita = (int) old('proxima_cita_duracion_minutos', 30);
    $horaInicioProximaCita = (string) old('proxima_cita_hora_inicio', '');
@endphp

<div class="card" style="margin-bottom:12px;">
    <h3 style="margin-top:0;">Datos de consulta</h3>

    @if($isCreate)
    <div class="grid-2">
        <div>
            <label>Paciente *</label>
            <select id="consulta_paciente_id" name="paciente_id" required style="width:100%;" @disabled(!empty($prefill['paciente']))>
                <option value="">Seleccionar...</option>
                @foreach($pacientes as $paciente)
                    @php($selectedPaciente = old('paciente_id', $prefill['paciente']->id ?? null))
                    <option value="{{ $paciente->id }}" @selected((int) $selectedPaciente === (int) $paciente->id)>
                        {{ $paciente->nombre_completo }} ({{ $paciente->codigo_paciente }})
                    </option>
                @endforeach
            </select>
            @if(!empty($prefill['paciente']))
                <input id="consulta_paciente_id_hidden" type="hidden" name="paciente_id" value="{{ $prefill['paciente']->id }}">
                @if(!empty($prefill['historia_clinica_id']))
                    <input type="hidden" name="historia_clinica_id" value="{{ $prefill['historia_clinica_id'] }}">
                    <small style="display:block;margin-top:6px;color:#64748b;">Historia clínica asociada: {{ $prefill['paciente']->historiaClinica?->numero_historia ?? ('#'.$prefill['historia_clinica_id']) }}</small>
                @endif
            @endif
        </div>

        <div>
            <label>Especialidad *</label>
            <select name="especialidad_id" id="especialidad_id_consulta" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($especialidades as $especialidad)
                    @php($selectedEspecialidad = old('especialidad_id', $prefill['especialidad_id'] ?? null))
                    <option value="{{ $especialidad->id }}" @selected((int) $selectedEspecialidad === (int) $especialidad->id)>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="doctor_wrap_consulta">
            <label>Doctor *</label>
            <select name="doctor_id" id="doctor_id_consulta" required style="width:100%;">
                <option value="">Seleccionar...</option>
                @foreach($doctores as $doctor)
                    @php($selectedDoctor = old('doctor_id', $prefill['doctor_id'] ?? null))
                    @php($especialidadesDoctor = $doctor->especialidades->pluck('id')->map(fn ($id) => (int) $id)->implode(','))
                    <option value="{{ $doctor->id }}" data-especialidades="{{ $especialidadesDoctor }}" @selected((int) $selectedDoctor === (int) $doctor->id)>
                        {{ $doctor->nombre_mostrar }}
                    </option>
                @endforeach
            </select>
            <small id="doctor_msg_consulta" style="display:none;margin-top:6px;color:#b91c1c;">No hay doctores disponibles para esta especialidad.</small>
        </div>

        <div>
            <label>Fecha de consulta</label>
            <input type="text" value="{{ now()->format('d/m/Y H:i') }}" style="width:100%;background:#f8fafc;color:#64748b;" disabled>
            <small style="display:block;margin-top:6px;color:#64748b;">Se registra automaticamente al guardar la consulta.</small>
        </div>
    </div>

    @if(!empty($prefill['cita']))
        <input type="hidden" name="cita_id" value="{{ $prefill['cita']->id }}">
        <p class="muted" style="margin:10px 0 0;">Consulta originada desde cita #{{ $prefill['cita']->id }}.</p>
    @endif
    @else
    <div class="grid-2">
        <div>
            <label>Especialidad *</label>
            <select name="especialidad_id" id="especialidad_id_consulta" required style="width:100%;">
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected((int) old('especialidad_id', $consulta->especialidad_id) === (int) $especialidad->id)>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div id="doctor_wrap_consulta">
            <label>Doctor *</label>
            <select name="doctor_id" id="doctor_id_consulta" required style="width:100%;">
                @foreach($doctores as $doctor)
                    @php($especialidadesDoctor = $doctor->especialidades->pluck('id')->map(fn ($id) => (int) $id)->implode(','))
                    <option value="{{ $doctor->id }}" data-especialidades="{{ $especialidadesDoctor }}" @selected((int) old('doctor_id', $consulta->doctor_id) === (int) $doctor->id)>
                        {{ $doctor->nombre_mostrar }}
                    </option>
                @endforeach
            </select>
            <small id="doctor_msg_consulta" style="display:none;margin-top:6px;color:#b91c1c;">No hay doctores disponibles para esta especialidad.</small>
        </div>
        <div>
            <label>Fecha de consulta</label>
            <input type="text" value="{{ optional($consulta->fecha_consulta)->format('d/m/Y H:i') }}" style="width:100%;background:#f8fafc;color:#64748b;" disabled>
            <small style="display:block;margin-top:6px;color:#64748b;">La fecha de atencion es informativa y no se modifica manualmente.</small>
        </div>
        <div>
            <label>Proxima cita sugerida</label>
            <input type="date" name="proxima_cita_sugerida" value="{{ old('proxima_cita_sugerida', optional($consulta->proxima_cita_sugerida)->format('Y-m-d')) }}" style="width:100%;">
        </div>
    </div>
    @endif

    <div style="margin-top:10px;">
        <label>Motivo de consulta</label>
        <textarea name="motivo_consulta" rows="3" style="width:100%;">{{ old('motivo_consulta', $consulta->motivo_consulta ?? ($prefill['motivo_consulta'] ?? '')) }}</textarea>
    </div>

    <div style="margin-top:10px;">
        <label>Anamnesis (resumen)</label>
        <textarea name="anamnesis_resumen" rows="4" style="width:100%;">{{ old('anamnesis_resumen', $consulta->anamnesis_resumen) }}</textarea>
    </div>

    <div style="margin-top:10px;">
        <label>Examen clinico</label>
        <textarea name="examen_clinico" rows="4" style="width:100%;">{{ old('examen_clinico', $consulta->examen_clinico) }}</textarea>
    </div>

    <div style="margin-top:10px;">
        <label>Observaciones</label>
        <textarea name="observaciones" rows="4" style="width:100%;">{{ old('observaciones', $consulta->observaciones) }}</textarea>
    </div>

    @if($isCreate)
    <div style="margin-top:14px; border:1px dashed #cbd5e1; border-radius:10px; padding:12px; background:#f8fafc;">
        <h4 style="margin:0 0 10px; font-size:.95rem;">Proxima cita sugerida</h4>
        <div class="grid-3">
            <div>
                <label>Fecha</label>
                <input type="date" name="proxima_cita_sugerida" value="{{ old('proxima_cita_sugerida') }}" style="width:100%;">
            </div>
            <div>
                <label>Hora inicio</label>
                <input type="time" id="proxima_cita_hora_inicio" name="proxima_cita_hora_inicio" value="{{ $horaInicioProximaCita }}" style="width:100%;">
            </div>
            <div>
                <label>Duracion</label>
                <select id="proxima_cita_duracion_minutos" name="proxima_cita_duracion_minutos" style="width:100%;">
                    <option value="">Seleccionar...</option>
                    @foreach([15, 30, 45, 60, 90, 120, 180] as $duracion)
                        <option value="{{ $duracion }}" @selected($duracionProximaCita === $duracion)>{{ $duracion }} minutos</option>
                    @endforeach
                </select>
            </div>
        </div>
        <small id="proxima_cita_hora_fin" style="display:block;margin-top:8px;color:#64748b;">Si completas fecha, hora y duracion, se creara una nueva cita automaticamente al guardar la consulta.</small>
    </div>
    @endif
</div>

@push('styles')
<style>
.grid-2 { display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:10px; }
.grid-3 { display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap:10px; }
label { display:block; font-size:.86rem; margin-bottom:4px; color:#334155; }
input, select, textarea { border:1px solid #cbd5e1; border-radius:8px; padding:8px; font:inherit; }
small { font-size:.78rem; }
@media (max-width: 920px) { .grid-2, .grid-3 { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const horaInicio = document.getElementById('proxima_cita_hora_inicio');
    const duracion = document.getElementById('proxima_cita_duracion_minutos');
    const horaFinInfo = document.getElementById('proxima_cita_hora_fin');
    const especialidad = document.getElementById('especialidad_id_consulta');
    const doctor = document.getElementById('doctor_id_consulta');
    const doctorWrap = document.getElementById('doctor_wrap_consulta');
    const doctorMsg = document.getElementById('doctor_msg_consulta');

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
            doctorWrap.style.display = '';
            doctor.value = '';
            doctor.style.display = 'none';
            doctorMsg.style.display = 'block';
            return;
        }

        doctor.style.display = '';
        doctorMsg.style.display = 'none';

        if (visibles.length === 1 && especialidadId) {
            doctor.value = visibles[0].value;
            doctorWrap.style.display = 'none';
            return;
        }

        doctorWrap.style.display = '';
    };

    if (especialidad) {
        especialidad.addEventListener('change', filtrarDoctoresPorEspecialidad);
        filtrarDoctoresPorEspecialidad();
    }

    if (!horaInicio || !duracion || !horaFinInfo) {
        return;
    }

    const actualizarInfoHoraFin = () => {
        if (!horaInicio.value || !duracion.value) {
            horaFinInfo.textContent = 'Si completas fecha, hora y duracion, se creara una nueva cita automaticamente al guardar la consulta.';
            return;
        }

        const [horas, minutos] = horaInicio.value.split(':').map(Number);
        const totalMinutos = (horas * 60) + minutos + Number(duracion.value);
        const horasFinales = String(Math.floor((totalMinutos % 1440) / 60)).padStart(2, '0');
        const minutosFinales = String(totalMinutos % 60).padStart(2, '0');

        horaFinInfo.textContent = `La cita de seguimiento finalizara automaticamente a las ${horasFinales}:${minutosFinales}.`;
    };

    horaInicio.addEventListener('input', actualizarInfoHoraFin);
    duracion.addEventListener('change', actualizarInfoHoraFin);
    actualizarInfoHoraFin();
});
</script>
@endpush
