<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Sistema Odontologico')</title>
	<style>
		:root {
			--bg: #f4f7fb;
			--card: #ffffff;
			--text: #0f172a;
			--muted: #475569;
			--primary: #0b6e99;
			--primary-dark: #085777;
			--danger: #b91c1c;
			--border: #dbe3ee;
		}

		* { box-sizing: border-box; }
		body {
			margin: 0;
			font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
			background: radial-gradient(circle at top left, #dff4ff, var(--bg));
			color: var(--text);
			min-height: 100vh;
		}
		.container {
			width: 100%;
			max-width: 520px;
			margin: 0 auto;
			padding: 24px 16px 40px;
		}
		.card {
			background: var(--card);
			border: 1px solid var(--border);
			border-radius: 14px;
			padding: 20px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
		}
		h1 { margin: 0 0 8px; font-size: 1.5rem; }
		p { margin: 0 0 14px; color: var(--muted); }
		label { display: block; font-size: 0.9rem; margin: 10px 0 6px; }
		input, select {
			width: 100%;
			border: 1px solid var(--border);
			border-radius: 10px;
			padding: 10px 12px;
			font-size: 0.95rem;
			outline: none;
			background: #fff;
		}
		input:focus, select:focus { border-color: var(--primary); }
		.btn {
			width: 100%;
			border: 0;
			border-radius: 10px;
			background: var(--primary);
			color: #fff;
			padding: 11px 14px;
			margin-top: 14px;
			font-weight: 600;
			cursor: pointer;
		}
		.btn:hover { background: var(--primary-dark); }
		.row { display: grid; grid-template-columns: 1fr; gap: 10px; }
		.alert {
			border-radius: 10px;
			padding: 10px 12px;
			margin-bottom: 12px;
			font-size: 0.9rem;
		}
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
		.alert-error { background: #fee2e2; color: var(--danger); }
		.alert-success { background: #dcfce7; color: #166534; }
		.small-link { display: inline-block; margin-top: 12px; color: var(--primary); text-decoration: none; }
		.small-link:hover { text-decoration: underline; }
		@media (min-width: 768px) {
			.container { padding-top: 42px; }
			.row.two { grid-template-columns: 1fr 1fr; }
		}
	</style>
</head>
<body>
	<div class="container">
		@yield('content')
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
	</script>
</body>
</html>
