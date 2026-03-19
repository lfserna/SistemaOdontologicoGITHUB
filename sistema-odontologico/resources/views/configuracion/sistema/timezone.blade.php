@extends('layouts.app')

@section('title', 'Zona horaria')

@section('content')
    <style>
        .system-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .system-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
        }
        .system-tab.is-active {
            background: var(--btn-primary-background);
            border-color: var(--btn-primary-background);
            color: var(--btn-primary-text);
        }
        .timezone-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(280px, .8fr);
            gap: 16px;
            align-items: start;
        }
        .timezone-card {
            display: grid;
            gap: 14px;
        }
        .timezone-helper {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: linear-gradient(180deg, var(--card-background) 0%, var(--page-background) 100%);
            padding: 16px;
        }
        .timezone-helper h3 {
            margin: 0 0 8px;
            color: var(--card-title);
        }
        .timezone-helper p {
            margin: 0 0 10px;
            color: var(--muted);
        }
        .timezone-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 8px 12px;
            background: var(--btn-light-background);
            color: var(--btn-light-text);
            font-weight: 600;
        }
        @media (max-width: 960px) {
            .timezone-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-hero">
        <h1>Configuracion del sistema</h1>
        <p>Separa la administracion horaria de la identidad visual para que cada ajuste sea mas facil de mantener.</p>
    </div>

    <div class="system-tabs">
        @if($canAccessColors)
            <a href="{{ route('configuracion.sistema.colores.index') }}" class="system-tab">Colores del sistema</a>
        @endif
        <a href="{{ route('configuracion.sistema.zona-horaria.index') }}" class="system-tab is-active">Zona horaria</a>
    </div>

    <div class="timezone-grid">
        <section class="card timezone-card">
            <div>
                <h2 style="margin: 0 0 6px; color: var(--card-title);">Zona horaria del cliente</h2>
                <p class="muted" style="margin: 0;">Este ajuste impacta agenda, citas, reportes, timestamps y cualquier calculo temporal del cliente activo.</p>
            </div>

            @if(! $canEditTimezone)
                <div class="ui-section">
                    <strong style="display: block; margin-bottom: 4px; color: var(--card-title);">Modo solo lectura</strong>
                    <span class="muted">Tienes acceso para revisar la zona configurada, pero no para modificarla.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('configuracion.sistema.zona-horaria.update') }}">
                @csrf
                @method('PUT')

                <div class="ui-section">
                    <div class="ui-field">
                        <label for="zona_horaria">Zona horaria</label>
                        <select id="zona_horaria" name="zona_horaria" @disabled(! $canEditTimezone) required>
                            @foreach($timezoneOptions as $groupLabel => $options)
                                <optgroup label="{{ $groupLabel }}">
                                    @foreach($options as $value => $label)
                                        <option value="{{ $value }}" @selected(old('zona_horaria', $config->zona_horaria) === $value)>{{ $label }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('zona_horaria')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions-row" style="justify-content: flex-start;">
                    @if($canEditTimezone)
                        <button class="btn" type="submit">Guardar zona horaria</button>
                    @endif
                    @if($canAccessColors)
                        <a href="{{ route('configuracion.sistema.colores.index') }}" class="btn btn-secondary">Ir a colores</a>
                    @endif
                </div>
            </form>
        </section>

        <aside class="timezone-helper">
            <h3>Contexto actual</h3>
            <p>La zona guardada se aplica por cliente. Si trabajas con sedes en paises distintos, conviene definir el horario real del centro principal para evitar desfases en agenda y notificaciones.</p>
            <div class="timezone-badge">
                <span>Actual</span>
                <strong>{{ $config->zona_horaria ?: config('app.timezone') }}</strong>
            </div>
        </aside>
    </div>
@endsection