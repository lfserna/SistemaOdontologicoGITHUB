@extends('layouts.app')

@section('title', 'Colores del sistema')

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
        .theme-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(320px, .9fr);
            gap: 16px;
            align-items: start;
        }
        .theme-sidebar {
            position: sticky;
            top: 84px;
            display: grid;
            gap: 12px;
        }
        .theme-preview {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: 0 18px 34px rgba(8, 31, 53, .08);
        }
        .theme-preview-top {
            padding: 14px;
            background: linear-gradient(180deg, var(--sidebar-gradient-from) 0%, var(--sidebar-gradient-to) 100%);
            color: var(--sidebar-text);
        }
        .theme-preview-brand {
            border-radius: 12px;
            background: var(--sidebar-brand-background);
            border: 1px solid var(--sidebar-line);
            padding: 12px;
            margin-bottom: 12px;
        }
        .theme-preview-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255,255,255,.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .theme-preview-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 10px;
            background: transparent;
            color: var(--sidebar-text);
            margin-bottom: 6px;
        }
        .theme-preview-link.is-active {
            background: var(--sidebar-active-background);
            color: var(--sidebar-active-text);
            box-shadow: inset 3px 0 0 var(--sidebar-active-border);
        }
        .theme-preview-main {
            padding: 14px;
            background: var(--page-background);
        }
        .theme-preview-hero {
            border-radius: 14px;
            border: 1px solid var(--page-hero-border);
            background: linear-gradient(135deg, var(--page-hero-gradient-from) 0%, var(--card-background) 60%, var(--page-hero-gradient-to) 100%);
            padding: 14px;
            margin-bottom: 12px;
        }
        .theme-preview-card {
            border-radius: 14px;
            border: 1px solid var(--card-border);
            background: var(--card-background);
            padding: 14px;
        }
        .theme-preview-buttons {
            display: grid;
            gap: 10px;
            margin: 12px 0;
        }
        .theme-preview-state {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 10px;
            background: var(--panel);
        }
        .theme-preview-state-label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .theme-preview-button-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .theme-preview-field {
            border: 1px solid var(--input-border);
            background: var(--input-background);
            color: var(--input-text);
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 8px;
        }
        .theme-preview-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: .88rem;
        }
        .theme-preview-table th,
        .theme-preview-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--table-border);
        }
        .theme-preview-table th {
            background: var(--table-head-background);
            color: var(--table-head-text);
            text-align: left;
        }
        .theme-preview-table tbody tr:last-child td {
            border-bottom: 0;
            background: var(--table-row-hover);
        }
        .theme-form-grid {
            display: grid;
            gap: 12px 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .theme-color-field {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            background: var(--panel);
            display: grid;
            gap: 10px;
        }
        .theme-color-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .theme-color-row input[type='color'] {
            width: 52px;
            min-width: 52px;
            height: 42px;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: pointer;
        }
        .theme-color-meta {
            min-width: 0;
        }
        .theme-color-label {
            display: block;
            font-weight: 700;
            color: var(--card-title);
        }
        .theme-color-key {
            display: block;
            color: var(--muted);
            font-size: .82rem;
            margin-top: 2px;
        }
        .theme-quick-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
        }
        .theme-style-grid {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }
        .theme-preset-grid {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }
        .theme-preset-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px;
            background: var(--panel);
            display: grid;
            gap: 10px;
        }
        .theme-preset-title {
            margin: 0;
            font-size: .95rem;
            font-weight: 700;
            color: var(--card-title);
        }
        .theme-preset-description {
            margin: 0;
            font-size: .86rem;
            color: var(--muted);
            line-height: 1.35;
        }
        .theme-preset-swatches {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .theme-preset-swatch {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            border: 2px solid rgba(255,255,255,.85);
            box-shadow: 0 0 0 1px var(--line);
        }
        .theme-style-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 12px;
            background: var(--panel);
            display: grid;
            gap: 10px;
        }
        .theme-style-card.is-active {
            border-color: var(--sidebar-active-border);
            box-shadow: 0 0 0 1px var(--sidebar-active-border);
        }
        .theme-style-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 4px 8px;
            border-radius: 999px;
            background: var(--input-focus-ring);
            color: var(--link-text);
            font-size: .78rem;
            font-weight: 700;
        }
        .theme-style-swatches {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .theme-style-swatches span {
            width: 22px;
            height: 22px;
            border-radius: 999px;
            border: 2px solid rgba(255,255,255,.8);
            box-shadow: 0 0 0 1px var(--line);
        }
        .is-preview-hover.btn { background: var(--btn-primary-hover); }
        .is-preview-hover.btn-secondary { background: var(--btn-secondary-hover); }
        .is-preview-hover.btn-light { background: var(--btn-light-hover); }
        .is-preview-hover.btn-warning { background: var(--btn-warning-hover); }
        .is-preview-hover.btn-danger { background: var(--btn-danger-hover); }
        .theme-preview-link.is-hover {
            background: var(--sidebar-hover-background);
            color: var(--sidebar-text);
        }
        .theme-preview-field.is-focus {
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 4px var(--input-focus-ring);
            background: #ffffff;
        }
        @media (max-width: 1080px) {
            .theme-layout {
                grid-template-columns: 1fr;
            }
            .theme-sidebar {
                position: static;
            }
        }
        @media (max-width: 760px) {
            .theme-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-hero">
        <h1>Configuracion del sistema</h1>
        <p>Administra los colores del cliente con un control mas granular sobre menu lateral, botones, formularios, tablas y fondos.</p>
    </div>

    <div class="system-tabs">
        <a href="{{ route('configuracion.sistema.colores.index') }}" class="system-tab is-active">Colores del sistema</a>
        @if($canAccessTimezone)
            <a href="{{ route('configuracion.sistema.zona-horaria.index') }}" class="system-tab">Zona horaria</a>
        @endif
    </div>

    <div class="theme-layout">
        <section class="card">
            <div class="ui-section">
                <h3 class="ui-section-title">
                    <span class="ui-section-index">1</span>
                    Estilos guardados
                </h3>
                <p class="muted" style="margin: 0 0 12px;">Cada cliente puede conservar varias paletas y mantener una sola como activa para toda la interfaz. Incluye estilos creados manualmente y estilos base preconfigurados.</p>

                <div class="theme-style-grid" style="margin-bottom:14px;">
                    @foreach($styles as $style)
                        <article class="theme-style-card {{ $activeStyle && $activeStyle->id === $style->id ? 'is-active' : '' }}">
                            <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start;">
                                <div>
                                    <div style="font-weight:700; color:var(--card-title);">{{ $style->nombre }}</div>
                                    <div class="muted" style="margin-top:4px; font-size:.88rem;">{{ $style->descripcion ?: 'Sin descripcion adicional.' }}</div>
                                </div>
                                @if($activeStyle && $activeStyle->id === $style->id)
                                    <span class="theme-style-badge">Activo</span>
                                @endif
                            </div>
                            @php
                                $stylePalette = is_array($style->colores_ui) ? $style->colores_ui : [];
                            @endphp
                            <div class="theme-style-swatches">
                                <span data-swatch-color="{{ data_get($stylePalette, 'sidebar_gradient_from', $defaultTheme['sidebar_gradient_from']) }}"></span>
                                <span data-swatch-color="{{ data_get($stylePalette, 'sidebar_active_background', $defaultTheme['sidebar_active_background']) }}"></span>
                                <span data-swatch-color="{{ data_get($stylePalette, 'btn_primary_background', $defaultTheme['btn_primary_background']) }}"></span>
                                <span data-swatch-color="{{ data_get($stylePalette, 'btn_warning_background', $defaultTheme['btn_warning_background']) }}"></span>
                                <span data-swatch-color="{{ data_get($stylePalette, 'page_background', $defaultTheme['page_background']) }}"></span>
                            </div>
                            <div class="theme-quick-actions" style="margin-top:0;">
                                @if(! $style->es_activo && $canEditColors)
                                    <form method="POST" action="{{ route('configuracion.sistema.colores.styles.activate', $style->id) }}">
                                        @csrf
                                        <button class="btn btn-secondary" type="submit">Aplicar</button>
                                    </form>
                                @endif
                                @if($styles->count() > 1 && $canEditColors)
                                    <form method="POST" action="{{ route('configuracion.sistema.colores.styles.destroy', $style->id) }}" onsubmit="return confirm('Se eliminara este estilo guardado.');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Eliminar</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($canEditColors)
                    <div class="theme-style-grid">
                        <form method="POST" action="{{ route('configuracion.sistema.colores.styles.store') }}" class="theme-style-card">
                            @csrf
                            <div style="font-weight:700; color:var(--card-title);">Guardar como nuevo estilo</div>
                            <div class="ui-field">
                                <label>Nombre del estilo</label>
                                <input type="text" name="nombre" value="{{ old('nombre') }}" maxlength="120" required>
                            </div>
                            <div class="ui-field">
                                <label>Descripcion</label>
                                <input type="text" name="descripcion" value="{{ old('descripcion') }}" maxlength="180">
                            </div>
                            <button class="btn" type="submit">Crear estilo</button>
                        </form>

                        @if($isSuperAdmin && $availableClients->isNotEmpty() && $activeStyle)
                            <form method="POST" action="{{ route('configuracion.sistema.colores.styles.copy', $activeStyle->id) }}" class="theme-style-card">
                                @csrf
                                <div style="font-weight:700; color:var(--card-title);">Copiar a otro cliente</div>
                                <div class="ui-field">
                                    <label>Origen a copiar</label>
                                    <select name="source_choice" id="copy-source-choice" required>
                                        <optgroup label="Estilos guardados">
                                            @foreach($styles as $sourceStyle)
                                                <option value="style:{{ $sourceStyle->id }}" @selected($sourceStyle->es_activo)>
                                                    {{ $sourceStyle->nombre }}{{ $sourceStyle->es_activo ? ' (activo)' : '' }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                                <div class="ui-field">
                                    <label>Cliente destino</label>
                                    <select name="cliente_destino_id" required>
                                        <option value="">Seleccionar cliente...</option>
                                        @foreach($availableClients as $cliente)
                                            <option value="{{ $cliente->id }}">{{ $cliente->nombre_comercial }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ui-field">
                                    <label>Nombre en destino</label>
                                    <input type="text" name="nombre" value="{{ $activeStyle->nombre }} (copia)" maxlength="120">
                                </div>
                                <div class="ui-field">
                                    <label>Descripcion</label>
                                    <input type="text" name="descripcion" value="{{ $activeStyle->descripcion }}" maxlength="180">
                                </div>
                                <label style="display:inline-flex; gap:8px; align-items:center; font-weight:600; color:var(--label-text);">
                                    <input type="checkbox" name="activar" value="1">
                                    Activar en el cliente destino
                                </label>
                                <button class="btn btn-secondary" type="submit">Copiar estilo</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

            @if(! $canEditColors)
                <div class="ui-section" style="margin-bottom: 12px;">
                    <strong style="display: block; margin-bottom: 4px; color: var(--card-title);">Modo solo lectura</strong>
                    <span class="muted">Puedes revisar la paleta actual, pero no tienes permisos para guardar cambios.</span>
                </div>
            @endif

            <form method="POST" action="{{ route('configuracion.sistema.colores.update') }}" id="system-colors-form" data-can-edit="{{ $canEditColors ? '1' : '0' }}">
                @csrf
                @method('PUT')

                <div class="ui-section">
                    <h3 class="ui-section-title">
                        <span class="ui-section-index">2</span>
                        Datos del estilo activo
                    </h3>
                    <div class="ui-grid ui-grid-2">
                        <div class="ui-field">
                            <label>Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $activeStyle?->nombre) }}" maxlength="120" @disabled(! $canEditColors) required>
                        </div>
                        <div class="ui-field">
                            <label>Descripcion</label>
                            <input type="text" name="descripcion" value="{{ old('descripcion', $activeStyle?->descripcion) }}" maxlength="180" @disabled(! $canEditColors)>
                        </div>
                    </div>
                </div>

                @foreach($themeSections as $index => $section)
                    <div class="ui-section">
                        <h3 class="ui-section-title">
                            <span class="ui-section-index">{{ $index + 3 }}</span>
                            {{ $section['title'] }}
                        </h3>
                        <p class="muted" style="margin: 0 0 12px;">{{ $section['description'] }}</p>

                        <div class="theme-form-grid">
                            @foreach($section['fields'] as $field)
                                <label class="theme-color-field">
                                    <span class="theme-color-row">
                                        <input
                                            type="color"
                                            name="theme[{{ $field['key'] }}]"
                                            value="{{ old('theme.'.$field['key'], $theme[$field['key']] ?? $defaultTheme[$field['key']]) }}"
                                            data-theme-input
                                            data-theme-var="--{{ str_replace('_', '-', $field['key']) }}"
                                            @disabled(! $canEditColors)
                                            required
                                        >
                                        <span class="theme-color-meta">
                                            <span class="theme-color-label">{{ $field['label'] }}</span>
                                            <span class="theme-color-key">{{ old('theme.'.$field['key'], $theme[$field['key']] ?? $defaultTheme[$field['key']]) }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="theme-quick-actions">
                    @if($canEditColors)
                        <button class="btn" type="submit">Guardar colores</button>
                    @endif
                    @if($canAccessTimezone)
                        <a href="{{ route('configuracion.sistema.zona-horaria.index') }}" class="btn btn-secondary">Ir a zona horaria</a>
                    @endif
                </div>
            </form>

            @if($canEditColors)
                <form method="POST" action="{{ route('configuracion.sistema.reset_colors') }}" style="margin-top: 12px;">
                    @csrf
                    <button class="btn btn-light" type="submit">Restablecer colores predeterminados</button>
                </form>
            @endif
        </section>

        <aside class="theme-sidebar">
            <section class="theme-preview">
                <div class="theme-preview-top">
                    <div class="theme-preview-brand">
                        <div class="theme-preview-logo">OS</div>
                        <div style="font-weight: 700;">{{ session('tenant.cliente_nombre', 'OdontoSystem') }}</div>
                        <div style="margin-top: 4px; color: var(--sidebar-muted); font-size: .88rem;">Vista previa del menu lateral</div>
                    </div>
                    <div class="theme-preview-link is-active">
                        <span>Seguridad</span>
                        <span style="color: var(--sidebar-active-icon);">Activa</span>
                    </div>
                    <div class="theme-preview-link is-hover">
                        <span>Configuracion clinica</span>
                        <span style="color: var(--sidebar-muted);">Hover</span>
                    </div>
                    <div class="theme-preview-link">
                        <span>Configuracion del sistema</span>
                        <span style="color: var(--sidebar-muted);">Personalizable</span>
                    </div>
                </div>
                <div class="theme-preview-main">
                    <div class="theme-preview-hero">
                        <div style="font-size: 1rem; font-weight: 700; color: var(--card-title);">Interfaz principal</div>
                        <div style="margin-top: 4px; color: var(--muted);">Vista previa de tarjetas, botones, formularios y tablas.</div>
                    </div>
                    <div class="theme-preview-card">
                        <div style="font-size: .96rem; font-weight: 700; color: var(--card-title);">Acciones</div>
                        <div class="theme-preview-buttons">
                            <div class="theme-preview-state">
                                <span class="theme-preview-state-label">Estado normal</span>
                                <div class="theme-preview-button-row">
                                    <button class="btn" type="button">Guardar</button>
                                    <button class="btn btn-secondary" type="button">Cancelar</button>
                                    <button class="btn btn-warning" type="button">Pausar</button>
                                    <button class="btn btn-danger" type="button">Eliminar</button>
                                </div>
                            </div>
                            <div class="theme-preview-state">
                                <span class="theme-preview-state-label">Estado hover</span>
                                <div class="theme-preview-button-row">
                                    <button class="btn is-preview-hover" type="button">Guardar</button>
                                    <button class="btn btn-secondary is-preview-hover" type="button">Cancelar</button>
                                    <button class="btn btn-warning is-preview-hover" type="button">Pausar</button>
                                    <button class="btn btn-danger is-preview-hover" type="button">Eliminar</button>
                                </div>
                            </div>
                        </div>
                        <div style="font-size: .86rem; color: var(--label-text); font-weight: 600;">Campo de muestra</div>
                        <div class="theme-preview-field">Clinica central - recepcion</div>
                        <div class="theme-preview-field is-focus">Clinica central - recepcion enfocada</div>
                        <table class="theme-preview-table">
                            <thead>
                                <tr>
                                    <th>Modulo</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Agenda</td>
                                    <td>Operativa</td>
                                </tr>
                                <tr>
                                    <td>Facturacion</td>
                                    <td>Revisar</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <script>
        const colorsScrollStorageKey = 'configuracion-sistema-colores-scroll-y';

        const persistColorsScrollPosition = () => {
            try {
                window.sessionStorage.setItem(colorsScrollStorageKey, String(window.scrollY || window.pageYOffset || 0));
            } catch (error) {
                // Ignore storage errors and continue with normal navigation.
            }
        };

        const restoreColorsScrollPosition = () => {
            try {
                const storedPosition = window.sessionStorage.getItem(colorsScrollStorageKey);

                if (storedPosition === null) {
                    return;
                }

                window.sessionStorage.removeItem(colorsScrollStorageKey);

                const scrollY = Number(storedPosition);
                if (Number.isNaN(scrollY)) {
                    return;
                }

                window.requestAnimationFrame(() => {
                    window.scrollTo(0, scrollY);
                });
            } catch (error) {
                // Ignore storage errors and continue with default browser behavior.
            }
        };

        document.querySelectorAll('[data-swatch-color]').forEach((swatch) => {
            swatch.style.background = swatch.dataset.swatchColor;
        });

        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', persistColorsScrollPosition);
        });

        document.querySelectorAll('[data-theme-input]').forEach((input) => {
            const meta = input.closest('.theme-color-row')?.querySelector('.theme-color-key');
            const update = () => {
                document.documentElement.style.setProperty(input.dataset.themeVar, input.value);
                if (meta) {
                    meta.textContent = input.value;
                }
            };

            input.addEventListener('input', update);
            update();
        });

        restoreColorsScrollPosition();
    </script>
@endsection