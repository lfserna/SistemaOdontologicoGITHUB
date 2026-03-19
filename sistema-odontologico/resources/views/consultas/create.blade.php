@extends('layouts.app')

@section('title', 'Nueva consulta')

@section('content')
@php
    $prefillPacienteId = (int) old('paciente_id', $prefill['paciente']->id ?? 0);
    $patientShowTemplate = route('pacientes.show', ['id' => '__PACIENTE_ID__']);
    $historyShowTemplate = route('historias_clinicas.show', ['pacienteId' => '__PACIENTE_ID__']);
    $consultaCreateUrl = request()->fullUrl();
@endphp

<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Registrar consulta</h1>
    <p class="muted" style="margin:0;">Diligencia la atencion clinica y deja trazabilidad en historia del paciente.</p>
</div>

<div
    id="consulta-create-quick-actions"
    class="card consulta-quick-actions"
    data-patient-template="{{ $patientShowTemplate }}"
    data-history-template="{{ $historyShowTemplate }}"
    data-create-back-to="{{ $consultaCreateUrl }}"
    style="margin-bottom:12px;"
>
    <div>
        <strong>Accesos clínicos rápidos</strong>
        <p class="muted" style="margin:4px 0 0;">Navega al expediente del paciente mientras registras la consulta.</p>
    </div>

    <div class="consulta-quick-actions__buttons">
        @permiso('pacientes.ver')
            <a id="consulta-create-link-paciente" href="{{ str_replace('__PACIENTE_ID__', (string) $prefillPacienteId, $patientShowTemplate) }}" class="btn" style="background:#2563eb;">Ficha de paciente</a>
        @endpermiso

        @permiso('historias.ver')
            <a id="consulta-create-link-historia" href="{{ str_replace('__PACIENTE_ID__', (string) $prefillPacienteId, $historyShowTemplate) }}" class="btn" style="background:#0f766e;">Historia clínica</a>
        @endpermiso

        @permiso('odontograma.ver')
            <button type="button" class="btn" style="background:#94a3b8;cursor:not-allowed;" disabled>Odontograma (disponible al guardar)</button>
        @endpermiso
    </div>
</div>

<form id="consulta-create-form" method="POST" action="{{ route('consultas.store') }}">
    @csrf
    <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
        <div>
            <strong>Acciones principales</strong>
            <p class="muted" style="margin:4px 0 0;">Guarda o cancela desde la parte superior antes de continuar con el registro clinico.</p>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
            <a id="consulta-create-cancel" href="{{ route('consultas.index') }}" class="btn" style="background:#64748b;">Cancelar</a>
            <button type="submit" class="btn">Guardar consulta</button>
        </div>
    </div>

    @include('consultas._form', [
        'consulta' => new \App\Modulos\Consultas\Models\Consulta(),
        'isCreate' => true,
        'prefill' => $prefill,
    ])
</form>

@push('styles')
<style>
.consulta-quick-actions {
    position:relative;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    border:1px solid #dbe6f2;
    background:linear-gradient(180deg, #fbfdff 0%, #f5f9ff 100%);
}
.consulta-inline-alert {
    position:absolute;
    top:10px;
    right:10px;
    z-index:6;
    width:min(420px, calc(100% - 20px));
    margin:0;
    padding:10px 12px;
    box-shadow:0 10px 24px rgba(199, 67, 67, 0.16);
    animation:consultaAlertIn .15s ease-out;
}
.consulta-quick-actions__buttons {
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}
.consulta-quick-actions__buttons .is-disabled-link {
    opacity:.62;
    position:relative;
    cursor:not-allowed;
}
.consulta-quick-actions__buttons .is-disabled-link::after {
    content:attr(data-hover-msg);
    position:absolute;
    left:50%;
    bottom:calc(100% + 8px);
    transform:translateX(-50%);
    padding:6px 8px;
    border-radius:8px;
    background:#b45353;
    color:#fff;
    font-size:.76rem;
    line-height:1.2;
    white-space:nowrap;
    box-shadow:0 6px 16px rgba(180,83,83,.3);
    opacity:0;
    pointer-events:none;
    transition:opacity .16s ease, transform .16s ease;
    z-index:8;
}
.consulta-quick-actions__buttons .is-disabled-link:hover::after,
.consulta-quick-actions__buttons .is-disabled-link:focus-visible::after {
    opacity:1;
    transform:translateX(-50%) translateY(-2px);
}
@media (max-width: 680px) {
    .consulta-quick-actions__buttons .is-disabled-link::after {
        left:0;
        transform:none;
    }
    .consulta-quick-actions__buttons .is-disabled-link:hover::after,
    .consulta-quick-actions__buttons .is-disabled-link:focus-visible::after {
        transform:translateY(-2px);
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const draftKey = 'consulta:create:draft:v1';
    const form = document.getElementById('consulta-create-form');
    const cancelButton = document.getElementById('consulta-create-cancel');
    const quickActions = document.getElementById('consulta-create-quick-actions');
    if (!form || !quickActions) {
        return;
    }

    const selectPaciente = document.getElementById('consulta_paciente_id');
    const hiddenPaciente = document.getElementById('consulta_paciente_id_hidden');
    const linkPaciente = document.getElementById('consulta-create-link-paciente');
    const linkHistoria = document.getElementById('consulta-create-link-historia');
    const patientShowTemplate = quickActions.dataset.patientTemplate || '';
    const historyShowTemplate = quickActions.dataset.historyTemplate || '';
    const createBackTo = quickActions.dataset.createBackTo || window.location.href;

    const cargarDraft = () => {
        try {
            return JSON.parse(sessionStorage.getItem(draftKey) || '{}');
        } catch (error) {
            return {};
        }
    };

    const guardarDraft = () => {
        const payload = {};
        const fields = form.querySelectorAll('input[name], select[name], textarea[name]');

        fields.forEach((field) => {
            const name = field.name;
            if (!name || name === '_token' || name === '_method') {
                return;
            }

            const type = (field.type || '').toLowerCase();
            if (type === 'password' || type === 'file' || type === 'submit' || type === 'button') {
                return;
            }

            if (type === 'checkbox') {
                payload[name] = field.checked;
                return;
            }

            if (type === 'radio') {
                if (field.checked) {
                    payload[name] = field.value;
                }
                return;
            }

            payload[name] = field.value;
        });

        sessionStorage.setItem(draftKey, JSON.stringify(payload));
    };

    const restaurarDraft = () => {
        const draft = cargarDraft();
        if (!draft || typeof draft !== 'object') {
            return;
        }

        Object.entries(draft).forEach(([name, value]) => {
            const fields = form.querySelectorAll(`[name="${name}"]`);
            if (!fields.length) {
                return;
            }

            const first = fields[0];
            const type = (first.type || '').toLowerCase();

            if (type === 'radio') {
                fields.forEach((radio) => {
                    radio.checked = String(radio.value) === String(value);
                });
                return;
            }

            if (type === 'checkbox') {
                first.checked = Boolean(value);
                return;
            }

            const valorActual = (first.value || '').trim();
            if (valorActual !== '') {
                return;
            }

            first.value = value ?? '';
        });

        const especialidadField = document.getElementById('especialidad_id_consulta');
        if (especialidadField) {
            especialidadField.dispatchEvent(new Event('change', { bubbles: true }));
        }
    };

    const limpiarDraft = () => {
        sessionStorage.removeItem(draftKey);
    };

    const construirUrlConContexto = (baseUrl) => {
        const url = new URL(baseUrl, window.location.origin);
        url.searchParams.set('origen', 'consulta_create');
        url.searchParams.set('back_to', createBackTo);
        return url.toString();
    };

    const aplicarEstadoLink = (link, href, habilitado) => {
        if (!link) {
            return;
        }

        if (habilitado) {
            link.href = href;
            link.classList.remove('is-disabled-link');
            link.dataset.disabled = '0';
            link.removeAttribute('data-hover-msg');
            return;
        }

        link.href = '#';
        link.classList.add('is-disabled-link');
        link.dataset.disabled = '1';
        link.setAttribute('data-hover-msg', 'seleccione un paciente');
    };

    const obtenerPacienteSeleccionado = () => {
        if (selectPaciente && !selectPaciente.disabled) {
            return (selectPaciente.value || '').trim();
        }

        if (hiddenPaciente) {
            return (hiddenPaciente.value || '').trim();
        }

        return '';
    };

    const actualizarAccesos = () => {
        const pacienteId = obtenerPacienteSeleccionado();
        const tienePaciente = pacienteId !== '';

        aplicarEstadoLink(
            linkPaciente,
            construirUrlConContexto(patientShowTemplate.replace('__PACIENTE_ID__', pacienteId)),
            tienePaciente
        );

        aplicarEstadoLink(
            linkHistoria,
            construirUrlConContexto(historyShowTemplate.replace('__PACIENTE_ID__', pacienteId)),
            tienePaciente
        );
    };

    [linkPaciente, linkHistoria].forEach((link) => {
        if (!link) {
            return;
        }

        link.addEventListener('click', function (event) {
            if (link.dataset.disabled === '1') {
                event.preventDefault();
            }
        });
    });

    if (selectPaciente) {
        selectPaciente.addEventListener('change', actualizarAccesos);
    }

    form.addEventListener('input', guardarDraft);
    form.addEventListener('change', guardarDraft);

    if (cancelButton) {
        cancelButton.addEventListener('click', function () {
            limpiarDraft();
        });
    }

    restaurarDraft();
    actualizarAccesos();
});
</script>
@endpush
@endsection
