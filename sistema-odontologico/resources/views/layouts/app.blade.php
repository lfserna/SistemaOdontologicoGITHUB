<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Panel')</title>
	@php
		$theme = $tenantTheme ?? [];
		$themeInlineVariables = collect($theme)
			->map(fn ($themeValue, $themeKey) => '--'.str_replace('_', '-', $themeKey).': '.$themeValue)
			->implode('; ');
	@endphp
	<style>
		:root {
			--bg: var(--page-background);
			--panel: var(--card-background);
			--line: var(--card-border);
			--text: var(--body-text);
			--muted: var(--muted-text);
			--accent: var(--btn-primary-background);
			--accent-soft: var(--input-focus-ring);
			--radius: 12px;
		}
		a {
			color: var(--link-text);
		}
		a:hover {
			color: var(--link-hover);
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
			background: var(--bg);
			color: var(--text);
		}
		.shell {
			min-height: 100vh;
			display: grid;
			grid-template-columns: 290px minmax(0, 1fr);
			transition: grid-template-columns .24s ease;
			position: relative;
		}
		.shell.sidebar-hidden {
			grid-template-columns: 0 minmax(0, 1fr);
		}
		.sidebar {
			background: linear-gradient(180deg, var(--sidebar-gradient-from) 0%, var(--sidebar-gradient-to) 100%);
			color: var(--sidebar-text);
			padding: 14px;
			overflow-y: auto;
			overflow-x: hidden;
			position: sticky;
			top: 0;
			height: 100vh;
			border-right: 1px solid var(--sidebar-line);
			transition: transform .24s ease, opacity .24s ease;
			z-index: 40;
		}

		.shell.sidebar-hidden .sidebar {
			transform: translateX(-110%);
			opacity: 0;
		}

		.sb-brand {
			padding: 10px 10px 12px;
			margin-bottom: 10px;
			background: var(--sidebar-brand-background);
			border-radius: 12px;
			border-bottom: 1px solid var(--sidebar-line);
		}
		.sb-title {
			margin: 0;
			font-size: 1.04rem;
			line-height: 1.3;
			color: var(--sidebar-text);
		}
		.sb-subtitle {
			margin: 4px 0 0;
			font-size: .83rem;
			color: var(--sidebar-muted);
		}
		.sb-nav {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.sb-link,
		.sb-group-toggle,
		.sb-sublink {
			display: flex;
			align-items: center;
			gap: 9px;
			width: 100%;
			text-decoration: none;
			border: 0;
			color: var(--sidebar-text);
			font: inherit;
			background: transparent;
			border-radius: 10px;
			padding: 9px 11px;
			cursor: pointer;
			transition: background .18s ease, color .18s ease, transform .18s ease;
		}
		.sb-link:hover,
		.sb-group-toggle:hover,
		.sb-sublink:hover {
			background: var(--sidebar-hover-background);
			color: var(--sidebar-text);
		}
		.sb-link.is-active,
		.sb-sublink.is-active {
			background: var(--sidebar-active-background);
			color: var(--sidebar-active-text);
			box-shadow: inset 3px 0 0 var(--sidebar-active-border);
		}
		.sb-link.is-active .sb-icon,
		.sb-sublink.is-active .sb-icon {
			color: var(--sidebar-active-icon);
		}
		.sb-icon {
			width: 18px;
			text-align: center;
			opacity: .94;
		}
		.sb-group {
			border: 1px solid transparent;
			border-radius: 11px;
		}
		.sb-group.is-active {
			border-color: var(--sidebar-active-border);
			background: var(--sidebar-group-background);
		}
		.sb-group-main {
			display: inline-flex;
			align-items: center;
			gap: 9px;
		}
		.sb-group-toggle {
			justify-content: space-between;
			font-weight: 600;
		}
		.sb-caret {
			font-size: .78rem;
			opacity: .88;
			transition: transform .2s ease;
		}
		.sb-group.is-open .sb-caret {
			transform: rotate(180deg);
		}
		.sb-submenu {
			overflow: hidden;
			max-height: 0;
			opacity: 0;
			transform: translateY(-4px);
			transition:
				max-height .42s cubic-bezier(.22, .61, .36, 1),
				opacity .24s ease,
				transform .32s ease;
		}
		.sb-group.is-open .sb-submenu {
			max-height: 560px;
			opacity: 1;
			transform: translateY(0);
		}
		.sb-sublink {
			margin: 2px 8px 2px 31px;
			padding: 8px 9px;
			font-size: .9rem;
			color: var(--sidebar-text);
		}
		.sb-sublink.is-active {
			color: var(--sidebar-active-text);
		}

		.sidebar-backdrop {
			position: fixed;
			inset: 0;
			background: rgba(2, 12, 24, .56);
			opacity: 0;
			visibility: hidden;
			transition: opacity .2s ease;
			z-index: 30;
		}
		.shell.sidebar-mobile-open .sidebar-backdrop {
			opacity: 1;
			visibility: visible;
		}

		.content {
			display: flex;
			flex-direction: column;
			min-width: 0;
		}
		.navbar {
			border-bottom: 1px solid var(--line);
			background: var(--navbar-background);
			padding: 11px 16px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 10px;
			position: sticky;
			top: 0;
			z-index: 20;
		}
		.sidebar-toggle-btn {
			width: 38px;
			height: 38px;
			display: inline-flex;
			flex-direction: column;
			justify-content: center;
			gap: 5px;
			padding: 0 9px;
			border-radius: 10px;
			border: 1px solid var(--navbar-button-border);
			background: var(--navbar-button-background);
			cursor: pointer;
		}
		.sidebar-toggle-btn span {
			display: block;
			height: 2px;
			background: var(--navbar-button-icon);
			border-radius: 10px;
		}
		.sidebar-toggle-btn:hover {
			background: var(--btn-light-hover);
		}
		.main {
			padding: 16px;
		}
		.card {
			background: var(--panel);
			border: 1px solid var(--line);
			border-radius: var(--radius);
			padding: 16px;
			box-shadow: 0 6px 18px rgba(8, 31, 53, .04);
		}
		.muted { color: var(--muted); }
		.btn {
			border: 0;
			border-radius: 8px;
			padding: 9px 12px;
			background: var(--btn-primary-background);
			color: var(--btn-primary-text);
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			text-decoration: none;
			font-weight: 600;
			transition: background .18s ease, color .18s ease;
		}
		.btn:hover { background: var(--btn-primary-hover); }
		.btn-secondary {
			background: var(--btn-secondary-background);
			color: var(--btn-secondary-text);
		}
		.btn-secondary:hover { background: var(--btn-secondary-hover); }
		.btn-light {
			background: var(--btn-light-background);
			color: var(--btn-light-text);
		}
		.btn-light:hover { background: var(--btn-light-hover); }
		.btn-warning {
			background: var(--btn-warning-background);
			color: var(--btn-warning-text);
		}
		.btn-warning:hover { background: var(--btn-warning-hover); }
		.btn-danger {
			background: var(--btn-danger-background);
			color: var(--btn-danger-text);
		}
		.btn-danger:hover { background: var(--btn-danger-hover); }
		.page-hero {
			margin-bottom: 12px;
			background: linear-gradient(135deg, var(--page-hero-gradient-from) 0%, var(--card-background) 62%, var(--page-hero-gradient-to) 100%);
			border: 1px solid var(--page-hero-border);
			border-radius: 14px;
			padding: 16px 18px;
			box-shadow: 0 10px 28px rgba(8, 31, 53, .06);
		}
		.page-hero h1 {
			margin: 0 0 6px;
			font-size: 1.4rem;
			color: var(--card-title);
		}
		.page-hero p {
			margin: 0;
			color: var(--muted);
		}
		.ui-section {
			margin-bottom: 14px;
			border: 1px solid var(--line);
			border-radius: 12px;
			padding: 14px;
			background: var(--panel);
		}
		.ui-section-title {
			display: flex;
			align-items: center;
			gap: 9px;
			margin: 0 0 10px;
			font-size: 1rem;
			color: var(--card-title);
		}
		.ui-section-index {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 26px;
			height: 26px;
			border-radius: 999px;
			background: var(--input-focus-ring);
			color: var(--link-text);
			font-size: .82rem;
			font-weight: 700;
		}
		.ui-grid {
			display: grid;
			gap: 12px 14px;
		}
		.ui-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
		.ui-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
		.ui-col-full { grid-column: 1 / -1; }
		.ui-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.ui-field label {
			font-weight: 600;
			color: var(--label-text);
			font-size: .92rem;
		}
		.main input:not([type='checkbox']):not([type='radio']):not([type='color']),
		.main select,
		.main textarea {
			width: 100%;
			border: 1px solid var(--input-border);
			border-radius: 10px;
			padding: 10px 12px;
			font-size: .94rem;
			background: var(--input-background);
			color: var(--input-text);
			outline: none;
			transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
		}
		.main input:not([type='checkbox']):not([type='radio']):not([type='color']):focus,
		.main select:focus,
		.main textarea:focus {
			border-color: var(--input-focus-border);
			box-shadow: 0 0 0 4px var(--input-focus-ring);
			background: #ffffff;
		}
		.main input[disabled],
		.main select[disabled],
		.main textarea[disabled] {
			background: #f1f5f9;
			color: #64748b;
			cursor: not-allowed;
		}
		.form-actions-row {
			display: flex;
			justify-content: flex-end;
			gap: 8px;
			flex-wrap: wrap;
		}
		.error-text { color: #b91c1c; font-size: .82rem; }
		.alert-shell {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 10px;
		}
		.alert-close {
			border: 0;
			background: transparent;
			font-size: 18px;
			line-height: 1;
			cursor: pointer;
			padding: 0;
			color: currentColor;
			opacity: .8;
		}
		.alert-close:hover { opacity: 1; }
		.footer {
			margin-top: 14px;
			color: var(--muted);
			font-size: .9rem;
		}
		@media (max-width: 900px) {
			.ui-grid-2,
			.ui-grid-3 {
				grid-template-columns: 1fr;
			}
			.ui-col-full {
				grid-column: auto;
			}
			.shell,
			.shell.sidebar-hidden {
				grid-template-columns: 1fr;
			}
			.sidebar {
				position: fixed;
				left: 0;
				top: 0;
				bottom: 0;
				width: min(300px, 88vw);
				height: auto;
				transform: translateX(-110%);
				opacity: 1;
			}
			.shell.sidebar-mobile-open .sidebar {
				transform: translateX(0);
			}
			.main {
				padding: 13px;
			}
		}
	</style>
	<script type="application/json" id="tenant-theme-vars">{{ $themeInlineVariables }};</script>
	<script>
		const tenantThemeVars = document.getElementById('tenant-theme-vars');
		if (tenantThemeVars) {
			document.documentElement.style.cssText += tenantThemeVars.textContent;
		}
	</script>
	@stack('styles')
</head>
	<body>
	<div class="shell" id="app-shell">
		<aside class="sidebar" id="app-sidebar">
			@include('layouts.partials.sidebar')
		</aside>
		<div class="sidebar-backdrop" id="sidebar-backdrop"></div>

		<div class="content">
			<header class="navbar">
				@include('layouts.partials.navbar')
			</header>

			<main class="main">
				@if (session('success'))
					<div class="card alert-dismissible" style="background:#dcfce7;border-color:#86efac;color:#166534;margin-bottom:12px;">
						<div class="alert-shell">
							<div>{{ session('success') }}</div>
							<button type="button" class="alert-close" aria-label="Cerrar alerta">&times;</button>
						</div>
					</div>
				@endif

				@if ($errors->any())
					<div class="card alert-dismissible" style="background:#fee2e2;border-color:#fca5a5;color:#b91c1c;margin-bottom:12px;">
						<div class="alert-shell">
							<ul style="margin:0;padding-left:18px;">
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
							<button type="button" class="alert-close" aria-label="Cerrar alerta">&times;</button>
						</div>
					</div>
				@endif

				@yield('content')
				<footer class="footer">@include('layouts.partials.footer')</footer>
			</main>
		</div>
	</div>
	<script>
		document.querySelectorAll('.alert-dismissible .alert-close').forEach(function (button) {
			button.addEventListener('click', function () {
				const container = button.closest('.alert-dismissible');
				if (container) {
					container.remove();
				}
			});
		});

		document.addEventListener('DOMContentLoaded', function () {
			const shell = document.getElementById('app-shell');
			const sidebar = document.getElementById('app-sidebar');
			const backdrop = document.getElementById('sidebar-backdrop');
			const sidebarToggleButtons = document.querySelectorAll('[data-sidebar-toggle]');
			const mobileQuery = window.matchMedia('(max-width: 900px)');
			const storageSidebarKey = 'odonto.sidebar.hidden';
			const storageGroupKey = 'odonto.sidebar.group';

			const leerSidebarOculto = function () {
				return localStorage.getItem(storageSidebarKey) === '1';
			};

			const setAriaToggle = function () {
				const expanded = mobileQuery.matches
					? shell.classList.contains('sidebar-mobile-open')
					: !shell.classList.contains('sidebar-hidden');

				sidebarToggleButtons.forEach(function (button) {
					button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
				});
			};

			const aplicarSidebarDesktop = function () {
				if (mobileQuery.matches) {
					shell.classList.remove('sidebar-hidden');
					return;
				}

				shell.classList.toggle('sidebar-hidden', leerSidebarOculto());
			};

			const cerrarSidebarMobile = function () {
				shell.classList.remove('sidebar-mobile-open');
				setAriaToggle();
			};

			const toggleSidebar = function () {
				if (mobileQuery.matches) {
					shell.classList.toggle('sidebar-mobile-open');
					setAriaToggle();
					return;
				}

				const ocultar = !shell.classList.contains('sidebar-hidden');
				shell.classList.toggle('sidebar-hidden', ocultar);
				localStorage.setItem(storageSidebarKey, ocultar ? '1' : '0');
				setAriaToggle();
			};

			sidebarToggleButtons.forEach(function (button) {
				button.addEventListener('click', toggleSidebar);
			});

			backdrop?.addEventListener('click', cerrarSidebarMobile);

			sidebar?.querySelectorAll('a').forEach(function (link) {
				link.addEventListener('click', function () {
					if (mobileQuery.matches) {
						cerrarSidebarMobile();
					}
				});
			});

			mobileQuery.addEventListener('change', function () {
				shell.classList.remove('sidebar-mobile-open');
				aplicarSidebarDesktop();
				setAriaToggle();
			});

			aplicarSidebarDesktop();
			setAriaToggle();

			const grupos = document.querySelectorAll('.sb-group[data-group]');
			const grupoGuardado = localStorage.getItem(storageGroupKey) || '';

			const setEstadoGrupo = function (grupo, abierto) {
				grupo.classList.toggle('is-open', abierto);
				const toggle = grupo.querySelector('.sb-group-toggle');
				if (toggle) {
					toggle.setAttribute('aria-expanded', abierto ? 'true' : 'false');
				}
			};

			const cerrarTodosExcepto = function (groupKey) {
				grupos.forEach(function (grupo) {
					const key = grupo.dataset.group || '';
					setEstadoGrupo(grupo, key === groupKey);
				});
			};

			let grupoActivoRuta = '';
			grupos.forEach(function (grupo) {
				if (grupo.dataset.active === '1' && grupoActivoRuta === '') {
					grupoActivoRuta = grupo.dataset.group || '';
				}
			});

			const grupoInicial = grupoActivoRuta || grupoGuardado;
			if (grupoInicial !== '') {
				cerrarTodosExcepto(grupoInicial);
				localStorage.setItem(storageGroupKey, grupoInicial);
			} else {
				cerrarTodosExcepto('__ninguno__');
				localStorage.removeItem(storageGroupKey);
			}

			grupos.forEach(function (grupo) {
				const key = grupo.dataset.group || '';
				const toggle = grupo.querySelector('.sb-group-toggle');
				if (toggle) {
					toggle.addEventListener('click', function () {
						const estabaAbierto = grupo.classList.contains('is-open');
						if (estabaAbierto) {
							setEstadoGrupo(grupo, false);
							localStorage.removeItem(storageGroupKey);
							return;
						}

						cerrarTodosExcepto(key);
						localStorage.setItem(storageGroupKey, key);
					});
				}
			});
		});
	</script>
	@stack('scripts')
</body>
</html>
