@php
	$rutaActual = request()->route()?->getName() ?? '';

	$pacientesCrearActivo = request()->routeIs('pacientes.create', 'pacientes.store');
	$pacientesVerActivo = request()->routeIs('pacientes.*') && ! $pacientesCrearActivo;

	$citasNuevaActiva = request()->routeIs('citas.create', 'citas.store');
	$citasListadoActivo = request()->routeIs('citas.listado');
	$citasCalendarioActivo = request()->routeIs('citas.calendario');
	$citasAgendaActiva = request()->routeIs('citas.*') && ! ($citasNuevaActiva || $citasListadoActivo || $citasCalendarioActivo);

	$consultasCrearActiva = request()->routeIs('consultas.create', 'consultas.store');
	$consultasActiva = request()->routeIs('consultas.*', 'odontograma.consultas.show');
	$consultasVerActiva = $consultasActiva && ! $consultasCrearActiva;
	$configOdontogramaActiva = request()->routeIs('configuracion.index', 'configuracion.clinica.*');
	$configDisponibilidadActiva = request()->routeIs('configuracion.disponibilidad.*');
	$configSistemaActiva = request()->routeIs('configuracion.sistema.*');
	$configSistemaColoresActiva = request()->routeIs('configuracion.sistema.colores.*');
	$configSistemaZonaHorariaActiva = request()->routeIs('configuracion.sistema.zona-horaria.*');
	$gestionPanel = request()->query('panel');
	$configClinicaSeccion = request()->query('seccion');

	$seguridadActiva = request()->routeIs('seguridad.permisos.*', 'seguridad.roles.*', 'seguridad.usuarios.roles.*');
	$gestionClinicaFase5Activa = request()->routeIs('diagnosticos.*', 'diagnosticos.catalogo.*', 'tratamientos.catalogo.*', 'tratamientos.planes.*', 'tratamientos.procedimientos.*');
	$gestionClinicaActiva = request()->routeIs('seguridad.gestion.*') && in_array($gestionPanel, ['clientes', 'sucursales', 'usuarios'], true);
	$usuarioActual = auth()->user();
	$puedeVerColoresSistema = $usuarioActual?->hasAnyPermission(['seguridad.administrar', 'configuracion.editar', 'configuracion.sistema.ver', 'configuracion.sistema.editar', 'configuracion.sistema.colores.editar']) ?? false;
	$puedeVerZonaHorariaSistema = $usuarioActual?->hasAnyPermission(['seguridad.administrar', 'configuracion.editar', 'configuracion.sistema.ver', 'configuracion.sistema.editar', 'configuracion.sistema.zona_horaria.editar', 'seguridad.configuracion.timezone']) ?? false;
@endphp

<div class="sb-brand">
	@if(!empty($tenantContext['logo_url']))
		<div style="margin-bottom: 10px;">
			<img src="{{ $tenantContext['logo_url'] }}" alt="Logo cliente" style="max-width: 120px; max-height: 54px; width: auto; height: auto; object-fit: contain; border-radius: 8px; background: rgba(255,255,255,.95); padding: 4px 6px;">
		</div>
	@else
		<div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(255,255,255,.12); display: inline-flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 700; margin-bottom: 10px; color: var(--sidebar-text);">
			{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(session('tenant.cliente_nombre', 'OS'), 0, 2)) }}
		</div>
	@endif
	<h2 class="sb-title">{{ session('tenant.cliente_nombre', 'OdontoSystem') }}</h2>
	<p class="sb-subtitle">Sucursal: {{ session('tenant.sucursal_nombre', 'Sin sucursal') }}</p>
</div>

<nav class="sb-nav" aria-label="Menu principal del sistema">
	@algunoPermiso(['dashboard.ver','seguridad.administrar'])
	<a href="{{ route('dashboard.index') }}" class="sb-link {{ request()->routeIs('dashboard.*') ? 'is-active' : '' }}">
		<span class="sb-icon" aria-hidden="true">🏠</span>
		<span>Dashboard</span>
	</a>
	@endalgunoPermiso

	@algunoPermiso(['pacientes.ver','pacientes.crear'])
	<section class="sb-group {{ request()->routeIs('pacientes.*') ? 'is-active' : '' }}" data-group="pacientes" data-active="{{ request()->routeIs('pacientes.*') ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">🧑</span>
				<span>Pacientes</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@permiso('pacientes.ver')
			<a href="{{ route('pacientes.index') }}" class="sb-sublink {{ $pacientesVerActivo ? 'is-active' : '' }}">Ver pacientes</a>
			@endpermiso
			@permiso('pacientes.crear')
			<a href="{{ route('pacientes.create') }}" class="sb-sublink {{ $pacientesCrearActivo ? 'is-active' : '' }}">Nuevo paciente</a>
			@endpermiso
		</div>
	</section>
	@endalgunoPermiso

	@algunoPermiso(['citas.ver','citas.crear'])
	<section class="sb-group {{ request()->routeIs('citas.*') ? 'is-active' : '' }}" data-group="citas" data-active="{{ request()->routeIs('citas.*') ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">📅</span>
				<span>Citas</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@permiso('citas.ver')
			<a href="{{ route('citas.index') }}" class="sb-sublink {{ $citasAgendaActiva ? 'is-active' : '' }}">Ver agenda</a>
			<a href="{{ route('citas.listado') }}" class="sb-sublink {{ $citasListadoActivo ? 'is-active' : '' }}">Ver listado</a>
			<a href="{{ route('citas.calendario') }}" class="sb-sublink {{ $citasCalendarioActivo ? 'is-active' : '' }}">Ver calendario</a>
			@endpermiso
			@permiso('citas.crear')
			<a href="{{ route('citas.create') }}" class="sb-sublink {{ $citasNuevaActiva ? 'is-active' : '' }}">Nueva cita</a>
			@endpermiso
		</div>
	</section>
	@endalgunoPermiso

	@algunoPermiso(['consultas.ver','consultas.crear'])
	<section class="sb-group {{ $consultasActiva ? 'is-active' : '' }}" data-group="consultas" data-active="{{ $consultasActiva ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">🩺</span>
				<span>Consultas</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@permiso('consultas.ver')
			<a href="{{ route('consultas.index') }}" class="sb-sublink {{ $consultasVerActiva ? 'is-active' : '' }}">Ver consultas</a>
			@endpermiso
			@permiso('consultas.crear')
			<a href="{{ route('consultas.create') }}" class="sb-sublink {{ $consultasCrearActiva ? 'is-active' : '' }}">Registrar consulta</a>
			@endpermiso
		</div>
	</section>
	@endalgunoPermiso

	@algunoPermiso([
		'diagnosticos.ver',
		'planes_tratamiento.ver',
		'procedimientos_realizados.ver',
		'tratamientos.ver',
		'tratamientos.crear',
		'seguridad.administrar'
	])
	<section class="sb-group {{ $gestionClinicaFase5Activa ? 'is-active' : '' }}" data-group="gestion-clinica" data-active="{{ $gestionClinicaFase5Activa ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">🦷</span>
				<span>Gestion clinica</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@algunoPermiso(['diagnosticos.ver','seguridad.administrar'])
			<a href="{{ route('diagnosticos.index') }}" class="sb-sublink {{ request()->routeIs('diagnosticos.index', 'diagnosticos.store', 'diagnosticos.update', 'diagnosticos.destroy') ? 'is-active' : '' }}">Diagnosticos</a>
			@endalgunoPermiso

			@algunoPermiso(['diagnosticos.catalogo.ver','diagnosticos.catalogo.crear','diagnosticos.catalogo.editar','seguridad.administrar'])
			<a href="{{ route('diagnosticos.catalogo.index') }}" class="sb-sublink {{ request()->routeIs('diagnosticos.catalogo.*') ? 'is-active' : '' }}">Catalogo diagnosticos</a>
			@endalgunoPermiso

			@algunoPermiso(['tratamientos.ver','tratamientos.crear','tratamientos.editar','seguridad.administrar'])
			<a href="{{ route('tratamientos.catalogo.index') }}" class="sb-sublink {{ request()->routeIs('tratamientos.catalogo.*') ? 'is-active' : '' }}">Catalogo tratamientos</a>
			@endalgunoPermiso

			@algunoPermiso(['planes_tratamiento.ver','planes_tratamiento.crear','seguridad.administrar'])
			<a href="{{ route('tratamientos.planes.index') }}" class="sb-sublink {{ request()->routeIs('tratamientos.planes.*') ? 'is-active' : '' }}">Planes tratamiento</a>
			@endalgunoPermiso

			@algunoPermiso(['procedimientos_realizados.ver','seguridad.administrar'])
			<a href="{{ route('tratamientos.procedimientos.index') }}" class="sb-sublink {{ request()->routeIs('tratamientos.procedimientos.*') ? 'is-active' : '' }}">Procedimientos</a>
			@endalgunoPermiso
		</div>
	</section>
	@endalgunoPermiso

	@algunoPermiso(['seguridad.administrar','seguridad.roles.ver','roles.ver','roles.crear','roles.asignar_permisos','usuarios.asignar_roles','seguridad.usuarios.ver','seguridad.usuarios.crear'])
	<section class="sb-group {{ $seguridadActiva ? 'is-active' : '' }}" data-group="seguridad" data-active="{{ $seguridadActiva ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">🔐</span>
				<span>Seguridad</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@algunoPermiso(['seguridad.administrar','seguridad.roles.ver','roles.ver','roles.crear','roles.asignar_permisos'])
			<a href="{{ route('seguridad.permisos.index') }}" class="sb-sublink {{ request()->routeIs('seguridad.permisos.*', 'seguridad.roles.*') ? 'is-active' : '' }}">Roles y permisos</a>
			@endalgunoPermiso

			@algunoPermiso(['seguridad.administrar','usuarios.asignar_roles'])
			<a href="{{ route('seguridad.permisos.index') }}" class="sb-sublink {{ request()->routeIs('seguridad.usuarios.roles.*') ? 'is-active' : '' }}">Asignacion de roles</a>
			@endalgunoPermiso
		</div>
	</section>
	@endalgunoPermiso

	@algunoPermiso(['especialidades.ver','especialidades.crear','doctores.ver','doctores.crear','configuracion.editar','seguridad.clientes.ver','seguridad.sucursales.ver','seguridad.usuarios.ver'])
	<section class="sb-group {{ request()->routeIs('especialidades.*', 'doctores.*', 'configuracion.index', 'configuracion.clinica.*', 'configuracion.disponibilidad.*') || $gestionClinicaActiva ? 'is-active' : '' }}" data-group="config-clinica" data-active="{{ request()->routeIs('especialidades.*', 'doctores.*', 'configuracion.index', 'configuracion.clinica.*', 'configuracion.disponibilidad.*') || $gestionClinicaActiva ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">⚙</span>
				<span>Configuracion clinica</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@algunoPermiso(['seguridad.administrar','seguridad.clientes.ver','seguridad.clientes.crear','seguridad.clientes.editar','seguridad.clientes.eliminar'])
			<a href="{{ route('seguridad.gestion.index', ['panel' => 'clientes']) }}#gestion-clientes" class="sb-sublink {{ request()->routeIs('seguridad.gestion.*') && $gestionPanel === 'clientes' ? 'is-active' : '' }}">Clientes</a>
			@endalgunoPermiso
			@algunoPermiso(['seguridad.administrar','seguridad.sucursales.ver','seguridad.sucursales.crear','seguridad.sucursales.editar','seguridad.sucursales.eliminar'])
			<a href="{{ route('seguridad.gestion.index', ['panel' => 'sucursales']) }}#gestion-sucursales" class="sb-sublink {{ request()->routeIs('seguridad.gestion.*') && $gestionPanel === 'sucursales' ? 'is-active' : '' }}">Sucursales</a>
			@endalgunoPermiso
			@algunoPermiso(['seguridad.administrar','seguridad.usuarios.ver','seguridad.usuarios.crear','seguridad.usuarios.editar','seguridad.usuarios.eliminar'])
			<a href="{{ route('seguridad.gestion.index', ['panel' => 'usuarios']) }}#usuarios-panel" class="sb-sublink {{ request()->routeIs('seguridad.gestion.*') && $gestionPanel === 'usuarios' ? 'is-active' : '' }}">Usuarios</a>
			@endalgunoPermiso

			@permiso('especialidades.ver')
			<a href="{{ route('especialidades.index') }}" class="sb-sublink {{ request()->routeIs('especialidades.*') ? 'is-active' : '' }}">Especialidades</a>
			@endpermiso
			@permiso('doctores.ver')
			<a href="{{ route('doctores.index') }}" class="sb-sublink {{ request()->routeIs('doctores.*') ? 'is-active' : '' }}">Doctores</a>
			@endpermiso
			@permiso('configuracion.editar')
			<a href="{{ route('configuracion.index', ['seccion' => 'nomenclatura']) }}#clinica-nomenclatura" class="sb-sublink {{ $configOdontogramaActiva && ($configClinicaSeccion === 'nomenclatura' || $configClinicaSeccion === null) ? 'is-active' : '' }}">Nomenclatura dental</a>
			<a href="{{ route('configuracion.index', ['seccion' => 'estados']) }}#clinica-estados" class="sb-sublink {{ $configOdontogramaActiva && $configClinicaSeccion === 'estados' ? 'is-active' : '' }}">Estados odontograma</a>
			<a href="{{ route('configuracion.index', ['seccion' => 'superficies']) }}#clinica-superficies" class="sb-sublink {{ $configOdontogramaActiva && $configClinicaSeccion === 'superficies' ? 'is-active' : '' }}">Superficies dentales</a>
			<a href="{{ route('configuracion.disponibilidad.index') }}" class="sb-sublink {{ $configDisponibilidadActiva ? 'is-active' : '' }}">Disponibilidad de citas</a>
			@endpermiso
		</div>
	</section>
	@endalgunoPermiso

	@if($puedeVerColoresSistema || $puedeVerZonaHorariaSistema)
	<section class="sb-group {{ $configSistemaActiva ? 'is-active' : '' }}" data-group="config-sistema" data-active="{{ $configSistemaActiva ? '1' : '0' }}">
		<button class="sb-group-toggle" type="button" aria-expanded="false">
			<span class="sb-group-main">
				<span class="sb-icon" aria-hidden="true">🎨</span>
				<span>Configuracion del sistema</span>
			</span>
			<span class="sb-caret" aria-hidden="true">▾</span>
		</button>
		<div class="sb-submenu">
			@if($puedeVerColoresSistema)
			<a href="{{ route('configuracion.sistema.colores.index') }}" class="sb-sublink {{ $configSistemaColoresActiva ? 'is-active' : '' }}">Colores del sistema</a>
			@endif
			@if($puedeVerZonaHorariaSistema)
			<a href="{{ route('configuracion.sistema.zona-horaria.index') }}" class="sb-sublink {{ $configSistemaZonaHorariaActiva ? 'is-active' : '' }}">Zona horaria</a>
			@endif
		</div>
	</section>
	@endif

	@if(\Illuminate\Support\Facades\Route::has('inventario.index') || \Illuminate\Support\Facades\Route::has('pagos.index') || \Illuminate\Support\Facades\Route::has('archivos.index') || \Illuminate\Support\Facades\Route::has('reportes.index'))
		@if(\Illuminate\Support\Facades\Route::has('inventario.index'))
			<a href="{{ route('inventario.index') }}" class="sb-link {{ request()->routeIs('inventario.*') ? 'is-active' : '' }}">
				<span class="sb-icon" aria-hidden="true">📦</span>
				<span>Inventario</span>
			</a>
		@endif
		@if(\Illuminate\Support\Facades\Route::has('pagos.index'))
			<a href="{{ route('pagos.index') }}" class="sb-link {{ request()->routeIs('pagos.*') ? 'is-active' : '' }}">
				<span class="sb-icon" aria-hidden="true">💳</span>
				<span>Pagos</span>
			</a>
		@endif
		@if(\Illuminate\Support\Facades\Route::has('archivos.index'))
			<a href="{{ route('archivos.index') }}" class="sb-link {{ request()->routeIs('archivos.*') ? 'is-active' : '' }}">
				<span class="sb-icon" aria-hidden="true">📁</span>
				<span>Archivos</span>
			</a>
		@endif
		@if(\Illuminate\Support\Facades\Route::has('reportes.index'))
			<a href="{{ route('reportes.index') }}" class="sb-link {{ request()->routeIs('reportes.*') ? 'is-active' : '' }}">
				<span class="sb-icon" aria-hidden="true">📊</span>
				<span>Reportes</span>
			</a>
		@endif
	@endif
</nav>
