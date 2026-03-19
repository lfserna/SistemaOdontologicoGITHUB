@extends('layouts.app')

@section('title', 'Configuracion clinica')

@section('content')
@php
    $seccionActiva = request()->query('seccion');
    $ordenSuperior = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
    $ordenInferior = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
    $ordenTemporalSuperior = ['55','54','53','52','51','61','62','63','64','65'];
    $ordenTemporalInferior = ['85','84','83','82','81','71','72','73','74','75'];

    $piezasPorCodigo = collect($piezasNomenclatura)->keyBy('codigo_base');

    $definicionesFilas = [
        [
            'key' => 'permanente_superior',
            'titulo' => 'Dentición permanente · Arcada superior',
            'subtitulo' => 'Orden visual del odontograma permanente',
            'columnas' => 16,
            'codigos' => $ordenSuperior,
        ],
        [
            'key' => 'permanente_inferior',
            'titulo' => 'Dentición permanente · Arcada inferior',
            'subtitulo' => 'Edición directa por posición clínica',
            'columnas' => 16,
            'codigos' => $ordenInferior,
        ],
        [
            'key' => 'temporal_superior',
            'titulo' => 'Dentición temporal · Arcada superior',
            'subtitulo' => 'Nomenclatura temporal para odontopediatría',
            'columnas' => 10,
            'codigos' => $ordenTemporalSuperior,
        ],
        [
            'key' => 'temporal_inferior',
            'titulo' => 'Dentición temporal · Arcada inferior',
            'subtitulo' => 'Edición directa por posición clínica',
            'columnas' => 10,
            'codigos' => $ordenTemporalInferior,
        ],
    ];

    $filasNomenclatura = collect($definicionesFilas)
        ->map(function (array $definicion) use ($piezasPorCodigo) {
            $piezas = collect($definicion['codigos'])
                ->map(fn ($codigo) => $piezasPorCodigo->get($codigo))
                ->filter()
                ->values();

            return array_merge($definicion, ['piezas' => $piezas]);
        })
        ->filter(fn (array $fila) => $fila['piezas']->isNotEmpty())
        ->values();

    $totalPiezasConfigurables = $filasNomenclatura->sum(fn (array $fila) => $fila['piezas']->count());
    $totalPermanentes = $filasNomenclatura
        ->filter(fn (array $fila) => str_starts_with((string) $fila['key'], 'permanente_'))
        ->sum(fn (array $fila) => $fila['piezas']->count());
    $totalTemporales = $filasNomenclatura
        ->filter(fn (array $fila) => str_starts_with((string) $fila['key'], 'temporal_'))
        ->sum(fn (array $fila) => $fila['piezas']->count());
@endphp

<div class="card" style="margin-bottom:12px;">
    <h1 style="margin:0 0 6px;">Configuracion clinica</h1>
    <p class="muted" style="margin:0;">Personaliza nomenclatura dental, estados del odontograma y superficies por cliente sin alterar la logica clinica interna.</p>
</div>

<div class="card" style="margin-bottom:12px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
    <a href="{{ route('configuracion.index', ['seccion' => 'nomenclatura']) }}#clinica-nomenclatura" class="btn {{ $seccionActiva === 'nomenclatura' || $seccionActiva === null ? '' : 'btn-light' }}">Nomenclatura dental</a>
    <a href="{{ route('configuracion.index', ['seccion' => 'estados']) }}#clinica-estados" class="btn {{ $seccionActiva === 'estados' ? '' : 'btn-light' }}">Estados odontograma</a>
    <a href="{{ route('configuracion.index', ['seccion' => 'superficies']) }}#clinica-superficies" class="btn {{ $seccionActiva === 'superficies' ? '' : 'btn-light' }}">Superficies dentales</a>
    <a href="{{ route('configuracion.disponibilidad.index') }}" class="btn btn-secondary">Disponibilidad de citas</a>
</div>

@push('styles')
<style>
    .nomenclatura-panel-shell {
        max-width: 100%;
        min-width: 0;
    }

    .nomenclatura-editor-shell {
        display: grid;
        gap: 10px;
        min-width: 0;
    }

    .nomenclatura-row-block {
        border: 1px solid #dbe6f2;
        border-radius: 12px;
        background: linear-gradient(180deg, #f8fbff 0%, #eef6ff 100%);
        padding: 8px;
        min-width: 0;
        overflow: hidden;
    }

    .nomenclatura-row-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .nomenclatura-row-title {
        margin: 0;
        font-size: .95rem;
        color: #0f172a;
    }

    .nomenclatura-grid-scroll {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        overscroll-behavior-x: contain;
        touch-action: pan-x;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 2px;
    }

    .nomenclatura-grid {
        display: grid;
        grid-template-columns: repeat(16, 94px);
        gap: 6px;
        width: max-content;
        min-width: 0;
    }

    .nomenclatura-grid--10 {
        grid-template-columns: repeat(10, 94px);
    }

    .pieza-editor-card {
        border: 1px solid #cddbea;
        border-radius: 12px;
        background: #ffffff;
        padding: 6px;
        display: grid;
        gap: 4px;
        box-shadow: 0 5px 12px rgba(15, 23, 42, .04);
        min-height: 164px;
        min-width: 0;
        overflow: hidden;
    }

    .pieza-editor-head {
        padding-bottom: 5px;
        border-bottom: 1px solid #e5edf5;
    }

    .pieza-editor-base-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        padding: 2px 6px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 700;
        font-size: .72rem;
    }

    .pieza-editor-base-name {
        margin-top: 4px;
        font-size: .7rem;
        line-height: 1.2;
        color: #334155;
        min-height: 42px;
        max-width: 100%;
        line-clamp: 3;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .pieza-editor-field {
        display: grid;
        gap: 3px;
        min-width: 0;
    }

    .pieza-editor-label {
        font-size: .62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #475569;
        line-height: 1.1;
    }

    .pieza-editor-input {
        width: 100%;
        min-width: 0;
        height: 25px;
        padding: 3px 6px;
        border-radius: 7px;
        font-size: .68rem;
        line-height: 1.2;
    }

    .pieza-editor-input--code {
        max-width: 56px;
    }

    .pieza-editor-input--name {
        max-width: 100%;
    }

    @media (max-width: 1500px) {
        .nomenclatura-grid {
            grid-template-columns: repeat(16, 90px);
        }

        .nomenclatura-grid--10 {
            grid-template-columns: repeat(10, 90px);
        }

        .pieza-editor-card {
            min-height: 160px;
        }
    }

    @media (max-width: 900px) {
        .nomenclatura-row-block {
            padding: 8px;
        }

        .pieza-editor-card {
            padding: 7px;
            min-height: 156px;
        }

        .nomenclatura-grid {
            grid-template-columns: repeat(16, 86px);
        }

        .nomenclatura-grid--10 {
            grid-template-columns: repeat(10, 86px);
        }

        .pieza-editor-base-name {
            min-height: 38px;
        }
    }
</style>
@endpush

<div class="card" id="clinica-nomenclatura" style="margin-bottom:12px; scroll-margin-top:84px;">
    <h3 style="margin:0 0 10px;">Nomenclatura dental</h3>
    <form method="POST" action="{{ route('configuracion.clinica.nomenclatura.update') }}" style="display:grid; gap:10px;">
        @csrf
        @method('PUT')
        <input type="hidden" name="nomenclatura_dental" value="PERSONALIZADO">

        <div>
            <label>Nomenclatura activa</label>
            <div class="form-control" style="margin-top:4px; background:#f8fafc; color:#0f172a; font-weight:700;">PERSONALIZADO</div>
            <small class="muted" style="display:block; margin-top:6px;">Esta configuración usa una única nomenclatura editable por pieza.</small>
            @error('nomenclatura_dental')
                <small style="color:#b91c1c;">{{ $message }}</small>
            @enderror
        </div>

        <div class="muted" style="font-size:.9rem;">Esta configuración usa la nomenclatura personalizada para dentición permanente y temporal.</div>

        <div>
            <button class="btn" type="submit">Guardar nomenclatura</button>
        </div>

        <div id="panel-piezas-personalizadas" class="nomenclatura-panel-shell" style="display:block; margin-top:8px; border-top:1px solid #e2e8f0; padding-top:12px;">
            <h4 style="margin:0 0 8px;">Nomenclatura personalizada por pieza</h4>
            <p class="muted" style="margin:0 0 10px; font-size:.9rem;">Se aplica sobre piezas activas permanentes y temporales.</p>

            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
                <span class="muted" style="font-size:.9rem;">Piezas configurables: <strong>{{ $totalPiezasConfigurables }}</strong> ({{ $totalPermanentes }} permanentes + {{ $totalTemporales }} temporales).</span>
                <span class="muted" style="font-size:.9rem;">Si dejas un campo vacio, el sistema hara fallback al valor base o a la nomenclatura estandar.</span>
            </div>

            @php $piezaIndex = 0; @endphp
            <div class="nomenclatura-editor-shell">
                @foreach($filasNomenclatura as $fila)
                    <section class="nomenclatura-row-block">
                        <div class="nomenclatura-row-header">
                            <h5 class="nomenclatura-row-title">{{ $fila['titulo'] }}</h5>
                            <span class="muted" style="font-size:.85rem;">{{ $fila['subtitulo'] }}</span>
                        </div>
                        <div class="nomenclatura-grid-scroll">
                            <div class="nomenclatura-grid {{ (int) $fila['columnas'] === 10 ? 'nomenclatura-grid--10' : '' }}">
                                @foreach($fila['piezas'] as $pieza)
                                    <article class="pieza-editor-card">
                                        <div class="pieza-editor-head">
                                            <input type="hidden" name="piezas[{{ $piezaIndex }}][id]" value="{{ $pieza['id'] }}">
                                            <span class="pieza-editor-base-code">{{ $pieza['codigo_base'] }}</span>
                                            <div class="pieza-editor-base-name">{{ $pieza['nombre_base'] }}</div>
                                        </div>
                                        <label class="pieza-editor-field">
                                            <span class="pieza-editor-label">Codigo</span>
                                            <input type="text" name="piezas[{{ $piezaIndex }}][codigo_mostrado]" value="{{ $pieza['codigo_mostrado'] }}" maxlength="20" class="form-control pieza-editor-input pieza-editor-input--code">
                                        </label>
                                        <label class="pieza-editor-field">
                                            <span class="pieza-editor-label">Nombre</span>
                                            <input type="text" name="piezas[{{ $piezaIndex }}][nombre_mostrado]" value="{{ $pieza['nombre_mostrado'] }}" maxlength="150" class="form-control pieza-editor-input pieza-editor-input--name">
                                        </label>
                                    </article>
                                    @php $piezaIndex++; @endphp
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </form>
</div>

<div class="card" id="clinica-estados" style="margin-bottom:12px; scroll-margin-top:84px;">
    <h3 style="margin:0 0 10px;">Estados del odontograma</h3>
    <form method="POST" action="{{ route('configuracion.clinica.estados.update') }}">
        @csrf
        @method('PUT')

        <div style="overflow-x:auto;">
            <table class="table" style="width:100%; min-width:860px; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="text-align:left; padding:8px;">Codigo</th>
                        <th style="text-align:left; padding:8px;">Nombre base</th>
                        <th style="text-align:left; padding:8px;">Tipo</th>
                        <th style="text-align:left; padding:8px;">Color</th>
                        <th style="text-align:left; padding:8px;">Simbolo</th>
                        <th style="text-align:left; padding:8px;">Nombre personalizado</th>
                        <th style="text-align:left; padding:8px;">Activo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estados as $index => $estado)
                        <tr style="border-bottom:1px solid #edf2f7;">
                            <td style="padding:8px; font-weight:700;">{{ $estado['codigo'] }}</td>
                            <td style="padding:8px;">{{ $estado['nombre'] }}</td>
                            <td style="padding:8px;">{{ ucfirst(str_replace('_', ' ', $estado['tipo'])) }}</td>
                            <td style="padding:8px; display:flex; align-items:center; gap:8px;">
                                <input type="hidden" name="estados[{{ $index }}][id]" value="{{ $estado['id'] }}">
                                <input type="color" name="estados[{{ $index }}][color_hex]" value="{{ $estado['color_hex'] }}">
                                <small class="muted">Base: {{ $estado['color_base'] }}</small>
                            </td>
                            <td style="padding:8px;">
                                <input type="text" name="estados[{{ $index }}][simbolo]" value="{{ $estado['simbolo'] }}" maxlength="20" class="form-control" style="max-width:110px;">
                                <small class="muted">Base: {{ $estado['simbolo_base'] ?: '—' }}</small>
                            </td>
                            <td style="padding:8px;">
                                <input type="text" name="estados[{{ $index }}][nombre_personalizado]" value="{{ $estado['nombre_personalizado'] }}" maxlength="120" class="form-control">
                            </td>
                            <td style="padding:8px;">
                                <label style="display:inline-flex; align-items:center; gap:6px;">
                                    <input type="hidden" name="estados[{{ $index }}][activo]" value="0">
                                    <input type="checkbox" name="estados[{{ $index }}][activo]" value="1" {{ $estado['activo'] ? 'checked' : '' }}>
                                    <span>Si</span>
                                </label>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="btn" type="submit" style="margin-top:10px;">Guardar estados</button>
    </form>
</div>

<div class="card" id="clinica-superficies" style="scroll-margin-top:84px;">
    <h3 style="margin:0 0 10px;">Superficies dentales</h3>
    <form method="POST" action="{{ route('configuracion.clinica.superficies.update') }}">
        @csrf
        @method('PUT')

        <div style="overflow-x:auto;">
            <table class="table" style="width:100%; min-width:780px; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="text-align:left; padding:8px;">Codigo base</th>
                        <th style="text-align:left; padding:8px;">Nombre base</th>
                        <th style="text-align:left; padding:8px;">Codigo personalizado</th>
                        <th style="text-align:left; padding:8px;">Nombre personalizado</th>
                        <th style="text-align:left; padding:8px;">Activo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($superficies as $index => $superficie)
                        <tr style="border-bottom:1px solid #edf2f7;">
                            <td style="padding:8px; font-weight:700;">{{ $superficie['codigo_base'] }}</td>
                            <td style="padding:8px;">{{ $superficie['nombre_base'] }}</td>
                            <td style="padding:8px;">
                                <input type="hidden" name="superficies[{{ $index }}][id]" value="{{ $superficie['id'] }}">
                                <input type="text" name="superficies[{{ $index }}][codigo_personalizado]" value="{{ $superficie['codigo_personalizado'] }}" maxlength="10" class="form-control" style="max-width:150px;">
                            </td>
                            <td style="padding:8px;">
                                <input type="text" name="superficies[{{ $index }}][nombre_personalizado]" value="{{ $superficie['nombre_personalizado'] }}" maxlength="50" class="form-control">
                            </td>
                            <td style="padding:8px;">
                                <label style="display:inline-flex; align-items:center; gap:6px;">
                                    <input type="hidden" name="superficies[{{ $index }}][activo]" value="0">
                                    <input type="checkbox" name="superficies[{{ $index }}][activo]" value="1" {{ $superficie['activo'] ? 'checked' : '' }}>
                                    <span>Si</span>
                                </label>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="btn" type="submit" style="margin-top:10px;">Guardar superficies</button>
    </form>
</div>
@endsection
