<div class="hc-grid two">
    <div>
        <label>Número de historia</label>
        <div class="hc-readonly">{{ $historiaClinica->numero_historia }}</div>
    </div>
    <div>
        <label>Fecha de apertura</label>
        <div class="hc-readonly">{{ optional($historiaClinica->fecha_apertura)->format('d/m/Y') ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Motivo de consulta inicial</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->motivo_consulta_inicial ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Antecedentes odontológicos</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->antecedentes_odontologicos ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Alteraciones ATM</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->alteraciones_atm ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Otros antecedentes</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->otros_antecedentes ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Interpretación radiográfica general</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->interpretacion_radiografica_general ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Diagnósticos definitivos</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->diagnosticos_definitivos_texto ?: '—' }}</div>
    </div>
    <div class="full">
        <label>Observaciones generales</label>
        <div class="hc-readonly multiline">{{ $historiaClinica->observaciones_generales ?: '—' }}</div>
    </div>
</div>
