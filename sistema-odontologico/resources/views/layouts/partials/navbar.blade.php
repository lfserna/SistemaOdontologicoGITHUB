<div style="display:flex;align-items:center;gap:10px;min-width:0;">
	<button type="button" class="sidebar-toggle-btn" data-sidebar-toggle aria-label="Mostrar u ocultar menu lateral" aria-controls="app-sidebar" aria-expanded="true">
		<span></span>
		<span></span>
		<span></span>
	</button>
	<div style="min-width:0;">
		<strong style="display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->nombre_completo ?? 'Usuario' }}</strong>
		<div class="muted" style="font-size:.86rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->username ?? '' }}</div>
	</div>
</div>

<form method="POST" action="{{ route('seguridad.logout') }}">
	@csrf
	<button class="btn" type="submit">Cerrar sesion</button>
</form>
