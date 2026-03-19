@extends('layouts.app')

@section('title', 'Gestion de usuarios')

@section('content')
    <style>
        .hidden { display: none; }
        .accordion {
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 14px;
            background: var(--panel);
            box-shadow: 0 8px 20px rgba(8, 31, 53, .05);
        }
        .accordion-header {
            background: linear-gradient(180deg, var(--card-background) 0%, var(--page-background) 100%);
            border-bottom: 1px solid var(--line);
            padding: 14px 16px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            color: var(--card-title);
            user-select: none;
        }
        .accordion-header:hover { background: var(--table-row-hover); }
        .accordion-header.open { background: var(--input-focus-ring); }
        .accordion-toggle { display: inline-block; transition: transform 0.2s; }
        .accordion-header.open .accordion-toggle { transform: rotate(180deg); }
        .accordion-body { display: none; padding: 16px; }
        .accordion-body.open { display: block; }
        .row-inactivo td { opacity: .52; }
        .form-shell {
            max-width: 1060px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--panel);
            padding: 14px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 16px;
            align-items: start;
        }
        .form-field { display: flex; flex-direction: column; gap: 6px; }
        .form-field.full { grid-column: 1 / -1; }
        .form-field label { font-weight: 600; color: var(--label-text); font-size: .92rem; }
        .form-subtitle {
            grid-column: 1 / -1;
            margin: 2px 0;
            padding-top: 6px;
            border-top: 1px dashed var(--line);
            color: var(--link-text);
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
        }
        .form-actions { margin-top: 16px; display: flex; gap: 8px; flex-wrap: wrap; }
        .filters-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
            align-items: end;
        }
        .roles-stack { display: flex; flex-wrap: wrap; gap: .3rem; }
        .role-pill {
            display: inline-flex;
            align-items: center;
            padding: .2rem .6rem;
            border-radius: 999px;
            background: var(--input-focus-ring);
            border: 1px solid var(--input-border);
            color: var(--link-text);
            font-size: .8rem;
            font-weight: 500;
            white-space: nowrap;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: .2rem .6rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
        }
        .status-pill.is-active { background: #dcfce7; color: #166534; }
        .status-pill.is-inactive { background: #f1f5f9; color: #64748b; }
        .table-shell { overflow-x: auto; border: 1px solid var(--table-border); border-radius: 12px; }
        .table-shell table { width: 100%; border-collapse: collapse; font-size: .92rem; }
        .table-shell th {
            text-align: left;
            border-bottom: 2px solid var(--table-border);
            padding: 10px;
            font-weight: 700;
            color: var(--table-head-text);
            background: var(--table-head-background);
        }
        .table-shell td { border-bottom: 1px solid var(--table-border); padding: 10px; }
        .table-shell tbody tr:hover { background: var(--table-row-hover); }
        .inline-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .inline-actions form {
            margin: 0;
        }
        @media (max-width: 900px) {
            .form-grid,
            .filters-grid { grid-template-columns: 1fr; }
            .form-field.full,
            .form-subtitle { grid-column: auto; }
        }
    </style>

    <div class="page-hero">
        <h1>Gestion de clientes, sucursales y usuarios</h1>
        <p>Centraliza altas, asignaciones y configuracion organizacional con una experiencia mas clara y ordenada.</p>
    </div>

    <div class="card" style="margin-bottom:14px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <a href="{{ route('seguridad.gestion.index', ['panel' => 'clientes']) }}#gestion-clientes" class="btn {{ $panelActivo === 'clientes' ? '' : 'btn-light' }}">Clientes</a>
        <a href="{{ route('seguridad.gestion.index', ['panel' => 'sucursales']) }}#gestion-sucursales" class="btn {{ $panelActivo === 'sucursales' ? '' : 'btn-light' }}">Sucursales</a>
        <a href="{{ route('seguridad.gestion.index', ['panel' => 'usuarios']) }}#usuarios-panel" class="btn {{ $panelActivo === 'usuarios' ? '' : 'btn-light' }}">Usuarios</a>
        <a href="{{ route('seguridad.permisos.index') }}" class="btn btn-secondary">Roles y permisos</a>
    </div>

    <!-- CREAR CLIENTE -->
    @algunoPermiso(['seguridad.administrar','seguridad.clientes.crear'])
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>+ Crear nuevo cliente</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body">
            <form method="POST" action="{{ route('seguridad.clientes.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-shell">
                <div class="form-grid">
                    <div class="form-subtitle">Informacion general</div>
                    <div class="form-field">
                        <label>Codigo *</label>
                        <input name="codigo" value="{{ old('codigo') }}" required>
                    </div>
                    <div class="form-field">
                        <label>Nombre comercial *</label>
                        <input name="nombre_comercial" value="{{ old('nombre_comercial') }}" required>
                    </div>
                    <div class="form-field full">
                        <label>Razon social</label>
                        <input name="razon_social" value="{{ old('razon_social') }}">
                    </div>
                    <div class="form-subtitle">Datos fiscales y contacto</div>
                    <div class="form-field">
                        <label>NIT</label>
                        <input name="nit" value="{{ old('nit') }}">
                    </div>
                    <div class="form-field">
                        <label>Pais</label>
                        <input name="pais" value="{{ old('pais') }}">
                    </div>
                    <div class="form-field">
                        <label>Ciudad</label>
                        <input name="ciudad" value="{{ old('ciudad') }}">
                    </div>
                    <div class="form-field">
                        <label>Telefono</label>
                        <input name="telefono" value="{{ old('telefono') }}">
                    </div>
                    <div class="form-field full">
                        <label>Email</label>
                        <input name="email" type="email" value="{{ old('email') }}">
                    </div>
                    <div class="form-field full">
                        <label>Direccion</label>
                        <input name="direccion" value="{{ old('direccion') }}">
                    </div>
                    <div class="form-field full">
                        <label>Logo (opcional)</label>
                        <input name="logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">Guardar cliente</button>
                </div>
                </div>
            </form>
        </div>
    </div>
    @endalgunoPermiso

    <!-- CREAR SUCURSAL -->
    @algunoPermiso(['seguridad.administrar','seguridad.sucursales.crear'])
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>+ Crear nueva sucursal</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body">
            <form method="POST" action="{{ route('seguridad.sucursales.store') }}">
                @csrf
                <div class="form-shell">
                <div class="form-grid">
                    <div class="form-subtitle">Relacion y datos generales</div>
                    <div class="form-field">
                        <label>Cliente *</label>
                        <select name="cliente_id" required>
                            <option value="">Seleccionar cliente...</option>
                            @foreach ($todosLosClientes as $c)
                                <option value="{{ $c->id }}" @selected(old('cliente_id') == $c->id)>
                                    {{ $c->nombre_comercial }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label>Nombre *</label>
                        <input name="nombre" value="{{ old('nombre') }}" required>
                    </div>
                    <div class="form-field">
                        <label>Codigo *</label>
                        <input name="codigo" value="{{ old('codigo') }}" required>
                    </div>
                    <div class="form-field">
                        <label>Responsable</label>
                        <input name="responsable" value="{{ old('responsable') }}">
                    </div>
                    <div class="form-subtitle">Contacto y ubicacion</div>
                    <div class="form-field">
                        <label>Telefono</label>
                        <input name="telefono" value="{{ old('telefono') }}">
                    </div>
                    <div class="form-field">
                        <label>Email</label>
                        <input name="email" type="email" value="{{ old('email') }}">
                    </div>
                    <div class="form-field">
                        <label>Ciudad</label>
                        <input name="ciudad" value="{{ old('ciudad') }}">
                    </div>
                    <div class="form-field full">
                        <label>Direccion</label>
                        <input name="direccion" value="{{ old('direccion') }}">
                    </div>
                    <div class="form-subtitle">Horarios</div>
                    <div class="form-field">
                        <label>Hora apertura (HH:MM)</label>
                        <input name="hora_apertura" type="time" value="{{ old('hora_apertura') }}">
                    </div>
                    <div class="form-field">
                        <label>Hora cierre (HH:MM)</label>
                        <input name="hora_cierre" type="time" value="{{ old('hora_cierre') }}">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn" type="submit">Guardar sucursal</button>
                </div>
                </div>
            </form>
        </div>
    </div>
    @endalgunoPermiso

    <!-- CREAR USUARIO -->
    @algunoPermiso(['seguridad.administrar','seguridad.usuarios.crear'])
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>+ Crear nuevo usuario</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body">
            <form method="POST" action="{{ route('seguridad.usuarios.store') }}">
                @csrf
                <div class="form-shell">
                    <div class="form-grid">
                        <div class="form-subtitle">Datos basicos</div>
                        @if($isSuperAdmin)
                        <div class="form-field full">
                            <label>Cliente *</label>
                            <select name="cliente_id" id="crear-usuario-cliente" required>
                                <option value="">Seleccionar cliente...</option>
                                @foreach ($todosLosClientes as $cliente)
                                    <option value="{{ $cliente->id }}" @selected(old('cliente_id', $clienteActual?->id) == $cliente->id)>
                                        {{ $cliente->nombre_comercial }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="form-field">
                            <label>Nombres *</label>
                            <input name="nombres" value="{{ old('nombres') }}" required>
                        </div>
                        <div class="form-field">
                            <label>Apellidos *</label>
                            <input name="apellidos" value="{{ old('apellidos') }}" required>
                        </div>
                        <div class="form-field">
                            <label>Username *</label>
                            <input name="username" value="{{ old('username') }}" required>
                        </div>
                        <div class="form-field">
                            <label>Sucursal *</label>
                            <select name="sucursal_id" id="crear-usuario-sucursal" required>
                                <option value="">Seleccionar...</option>
                                @foreach ($sucursales as $sucursal)
                                    <option value="{{ $sucursal->id }}" data-cliente-id="{{ $sucursal->cliente_id }}" @selected(old('sucursal_id') == $sucursal->id)>
                                        {{ $sucursal->codigo }} - {{ $sucursal->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isSuperAdmin)
                                <small class="muted">Solo se mostraran sucursales del cliente seleccionado.</small>
                            @endif
                        </div>
                        <div class="form-subtitle">Contacto y credenciales</div>
                        <div class="form-field full">
                            <label>Email</label>
                            <input name="email" type="email" value="{{ old('email') }}">
                        </div>
                        <div class="form-field full">
                            <label>Telefono</label>
                            <input name="telefono" value="{{ old('telefono') }}">
                        </div>
                        <div class="form-field">
                            <label>Contrasena *</label>
                            <input name="password" type="password" required>
                        </div>
                        <div class="form-field">
                            <label>Confirmar contrasena *</label>
                            <input name="password_confirmation" type="password" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn" type="submit">Guardar usuario</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endalgunoPermiso

    <!-- ASIGNAR USUARIO A CLIENTE -->
    @algunoPermiso(['seguridad.administrar','seguridad.usuarios.asignar_cliente'])
    <div class="accordion">
        <div class="accordion-header" onclick="toggleAccordion(this)">
            <span>+ Asignar usuario a cliente</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body">
            <form method="POST" action="{{ route('seguridad.usuarios.asignar_cliente') }}">
                @csrf
                <div class="form-shell">
                    <div class="form-grid">
                        <div class="form-subtitle">Seleccion de usuario</div>
                        <div class="form-field full">
                            <label>Usuario *</label>
                            <select name="usuario_id" required>
                                <option value="">Seleccionar usuario...</option>
                                @foreach ($usuariosParaAsignacion as $usuarioAsignable)
                                    <option value="{{ $usuarioAsignable->id }}" @selected(old('usuario_id') == $usuarioAsignable->id)>
                                        {{ $usuarioAsignable->nombre_completo }} ({{ $usuarioAsignable->username }}) - Cliente actual: {{ $usuarioAsignable->cliente?->nombre_comercial ?? 'Sin cliente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-subtitle">Destino de asignacion</div>
                        <div class="form-field">
                            <label>Cliente destino *</label>
                            <select name="cliente_id" id="asignar-cliente" required>
                                <option value="">Seleccionar cliente...</option>
                                @foreach ($todosLosClientes as $cliente)
                                    <option value="{{ $cliente->id }}" @selected(old('cliente_id', $clienteActual?->id) == $cliente->id)>
                                        {{ $cliente->nombre_comercial }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label>Sucursal destino *</label>
                            <select name="sucursal_id" id="asignar-sucursal" required>
                                <option value="">Seleccionar sucursal...</option>
                                @foreach ($sucursalesParaAsignacion as $sucursalAsignable)
                                    <option value="{{ $sucursalAsignable->id }}" data-cliente-id="{{ $sucursalAsignable->cliente_id }}" @selected(old('sucursal_id') == $sucursalAsignable->id)>
                                        {{ $sucursalAsignable->codigo }} - {{ $sucursalAsignable->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="muted">Solo se mostraran sucursales del cliente destino.</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="btn" type="submit">Guardar asignacion</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endalgunoPermiso

    <!-- LISTADO DE CLIENTES -->
    @algunoPermiso(['seguridad.administrar','seguridad.clientes.ver','seguridad.clientes.editar','seguridad.clientes.eliminar'])
    <div class="accordion" id="gestion-clientes">
        <div class="accordion-header {{ $panelActivo === 'clientes' ? 'open' : '' }}" onclick="toggleAccordion(this)">
            <span>Clientes registrados</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body {{ $panelActivo === 'clientes' ? 'open' : '' }}">
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            <th>Logo</th>
                            <th>Codigo</th>
                            <th>Nombre comercial</th>
                            <th>Contacto</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clientesGestion as $cliente)
                            <tr class="{{ $cliente->estado === 'activo' ? '' : 'row-inactivo' }}">
                                <td>
                                    @if($cliente->logo_path)
                                        <img src="{{ asset('storage/'.$cliente->logo_path) }}" alt="Logo" style="max-width:58px; max-height:28px; object-fit:contain;">
                                    @else
                                        <span class="muted">Sin logo</span>
                                    @endif
                                </td>
                                <td>{{ $cliente->codigo }}</td>
                                <td>{{ $cliente->nombre_comercial }}</td>
                                <td>{{ $cliente->email ?: '—' }}</td>
                                <td>{{ ucfirst($cliente->estado) }}</td>
                                <td>
                                    <div class="inline-actions">
                                        @algunoPermiso(['seguridad.administrar','seguridad.clientes.editar'])
                                        <form method="POST" action="{{ route('seguridad.clientes.update', $cliente->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <input name="codigo" value="{{ $cliente->codigo }}" style="width:85px;" required>
                                            <input name="nombre_comercial" value="{{ $cliente->nombre_comercial }}" style="width:160px;" required>
                                            <input name="email" value="{{ $cliente->email }}" placeholder="Email" style="width:150px;">
                                            <input name="logo" type="file" accept="image/png,image/jpeg,image/webp,image/svg+xml" style="width:180px;">
                                            <button class="btn" type="submit">Guardar</button>
                                        </form>
                                        @endalgunoPermiso
                                        @algunoPermiso(['seguridad.administrar','seguridad.clientes.eliminar'])
                                        <form method="POST" action="{{ route('seguridad.clientes.toggle_estado', $cliente->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn {{ $cliente->estado === 'activo' ? 'btn-warning' : 'btn-secondary' }}" type="submit">
                                                {{ $cliente->estado === 'activo' ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                        @endalgunoPermiso
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="muted">No hay clientes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endalgunoPermiso

    <!-- LISTADO DE SUCURSALES -->
    @algunoPermiso(['seguridad.administrar','seguridad.sucursales.ver','seguridad.sucursales.editar','seguridad.sucursales.eliminar'])
    <div class="accordion" id="gestion-sucursales">
        <div class="accordion-header {{ $panelActivo === 'sucursales' ? 'open' : '' }}" onclick="toggleAccordion(this)">
            <span>Sucursales registradas</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body {{ $panelActivo === 'sucursales' ? 'open' : '' }}">
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            @if($isSuperAdmin)
                            <th>Cliente</th>
                            @endif
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <th>Ciudad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sucursalesGestion as $sucursalItem)
                            <tr class="{{ $sucursalItem->estado === 'activa' ? '' : 'row-inactivo' }}">
                                @if($isSuperAdmin)
                                <td>{{ $sucursalItem->cliente?->nombre_comercial ?? '—' }}</td>
                                @endif
                                <td>{{ $sucursalItem->codigo }}</td>
                                <td>{{ $sucursalItem->nombre }}</td>
                                <td>{{ $sucursalItem->ciudad ?: '—' }}</td>
                                <td>{{ ucfirst($sucursalItem->estado) }}</td>
                                <td>
                                    <div class="inline-actions">
                                        @algunoPermiso(['seguridad.administrar','seguridad.sucursales.editar'])
                                        <form method="POST" action="{{ route('seguridad.sucursales.update', $sucursalItem->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <select name="cliente_id" style="width:150px;" required>
                                                @foreach($todosLosClientes as $cliente)
                                                    <option value="{{ $cliente->id }}" @selected($cliente->id === $sucursalItem->cliente_id)>
                                                        {{ $cliente->nombre_comercial }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input name="codigo" value="{{ $sucursalItem->codigo }}" style="width:80px;" required>
                                            <input name="nombre" value="{{ $sucursalItem->nombre }}" style="width:150px;" required>
                                            <input name="ciudad" value="{{ $sucursalItem->ciudad }}" placeholder="Ciudad" style="width:110px;">
                                            <button class="btn" type="submit">Guardar</button>
                                        </form>
                                        @endalgunoPermiso
                                        @algunoPermiso(['seguridad.administrar','seguridad.sucursales.eliminar'])
                                        <form method="POST" action="{{ route('seguridad.sucursales.toggle_estado', $sucursalItem->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn {{ $sucursalItem->estado === 'activa' ? 'btn-warning' : 'btn-secondary' }}" type="submit">
                                                {{ $sucursalItem->estado === 'activa' ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                        @endalgunoPermiso
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isSuperAdmin ? 6 : 5 }}" class="muted">No hay sucursales registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endalgunoPermiso

    <!-- LISTADO DE USUARIOS -->
    @algunoPermiso(['seguridad.administrar','seguridad.usuarios.ver'])
    <div class="accordion" id="usuarios-panel">
        <div class="accordion-header {{ $mostrarUsuariosPanel ? 'open' : '' }}" onclick="toggleAccordion(this)">
            <span>Ver usuarios</span>
            <span class="accordion-toggle">▼</span>
        </div>
        <div class="accordion-body {{ $mostrarUsuariosPanel ? 'open' : '' }}">
            <form method="GET" action="{{ route('seguridad.gestion.index') }}" style="margin-bottom:16px;" id="usuarios-filtros-form">
                <input type="hidden" name="usuarios_panel" value="1">
                <div class="filters-grid">
                    @if($isSuperAdmin)
                    <div class="form-field">
                        <label>Cliente</label>
                        <select name="usuarios_cliente_id" id="usuarios-filtro-cliente">
                            <option value="">Todos los clientes</option>
                            @foreach ($todosLosClientes as $cliente)
                                <option value="{{ $cliente->id }}" @selected($usuarioFiltroClienteId === $cliente->id)>
                                    {{ $cliente->nombre_comercial }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="form-field">
                        <label>Rol</label>
                        <select name="usuarios_rol_id" id="usuarios-filtro-rol">
                            <option value="">Todos los roles</option>
                            @foreach ($rolesFiltroUsuarios as $rolFiltro)
                                <option value="{{ $rolFiltro->id }}" data-cliente-id="{{ $rolFiltro->cliente_id }}" @selected($usuarioFiltroRolId === $rolFiltro->id)>
                                    {{ $rolFiltro->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label>Buscar por nombre</label>
                        <input type="text" name="usuarios_nombre" id="usuarios-filtro-nombre" value="{{ $usuarioFiltroNombre }}" placeholder="Escribe un nombre o apellido...">
                    </div>
                </div>
                <div class="form-actions" style="margin-top:0;display:flex;gap:10px;flex-wrap:wrap;">
                    <a href="{{ route('seguridad.gestion.index', ['usuarios_panel' => 1]) }}" class="btn" style="background:#64748b;" id="usuarios-limpiar-filtros">Limpiar filtros</a>
                </div>
            </form>

            @if($usuarios->isEmpty())
                <p class="muted">No hay usuarios registrados.</p>
            @else
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Username</th>
                            <th>Email</th>
                            @if($isSuperAdmin)
                            <th>Cliente</th>
                            @endif
                            <th>Roles asignados</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                        <tr class="{{ $usuario->activo ? '' : 'row-inactivo' }}">
                            <td style="font-weight:500;">{{ $usuario->nombre_completo }}</td>
                            <td style="font-family:monospace;font-size:.88rem;color:#64748b;">{{ $usuario->username }}</td>
                            <td style="color:#64748b;">{{ $usuario->email ?? '—' }}</td>
                            @if($isSuperAdmin)
                            <td style="color:#64748b;">{{ $usuario->cliente?->nombre_comercial ?? '—' }}</td>
                            @endif
                            <td>
                                <div class="roles-stack">
                                    @forelse($usuario->roles as $rol)
                                        <span class="role-pill">{{ $rol->nombre }}</span>
                                    @empty
                                        <span style="color:#94a3b8;font-size:.88rem;">Sin roles</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>
                                @if($usuario->activo)
                                    <span class="status-pill is-active">Activo</span>
                                @else
                                    <span class="status-pill is-inactive">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <div class="inline-actions">
                                    @algunoPermiso(['seguridad.administrar','seguridad.usuarios.editar'])
                                    <form method="POST" action="{{ route('seguridad.usuarios.update', $usuario->id) }}">
                                        @csrf
                                        @method('PUT')
                                        @if($isSuperAdmin)
                                        <select name="cliente_id" style="width:130px;">
                                            @foreach ($todosLosClientes as $cliente)
                                                <option value="{{ $cliente->id }}" @selected($cliente->id === $usuario->cliente_id)>
                                                    {{ $cliente->nombre_comercial }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @endif
                                        <input name="nombres" value="{{ $usuario->nombres }}" style="width:100px;" required>
                                        <input name="apellidos" value="{{ $usuario->apellidos }}" style="width:100px;" required>
                                        <input name="username" value="{{ $usuario->username }}" style="width:90px;" required>
                                        <input name="email" value="{{ $usuario->email }}" placeholder="Email" style="width:130px;">
                                        <select name="sucursal_id" style="width:130px;" required>
                                            @foreach ($sucursalesParaAsignacion as $suc)
                                                @if($isSuperAdmin || $suc->cliente_id === $usuario->cliente_id)
                                                    <option value="{{ $suc->id }}" @selected($usuario->sucursales->contains('id', $suc->id))>
                                                        {{ $suc->nombre }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button class="btn" type="submit">Guardar</button>
                                    </form>
                                    @endalgunoPermiso
                                    @algunoPermiso(['seguridad.administrar','seguridad.usuarios.eliminar'])
                                    <form method="POST" action="{{ route('seguridad.usuarios.toggle_estado', $usuario->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn {{ $usuario->activo ? 'btn-warning' : 'btn-secondary' }}" type="submit">
                                            {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                    @endalgunoPermiso
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    @endalgunoPermiso

    <script>
        function syncBranchOptions(clientSelectId, branchSelectId, fallbackClientId = '') {
            const clientSelect = document.getElementById(clientSelectId);
            const branchSelect = document.getElementById(branchSelectId);

            if (!branchSelect) {
                return;
            }

            const selectedClientId = clientSelect ? clientSelect.value : fallbackClientId;
            let hasVisibleSelectedOption = false;

            Array.from(branchSelect.options).forEach((option, index) => {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                const optionClientId = option.dataset.clienteId;
                const shouldShow = !selectedClientId || optionClientId === selectedClientId;

                option.hidden = !shouldShow;

                if (!shouldShow && option.selected) {
                    option.selected = false;
                }

                if (shouldShow && option.selected) {
                    hasVisibleSelectedOption = true;
                }
            });

            if (!hasVisibleSelectedOption) {
                branchSelect.value = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const assignClientSelect = document.getElementById('asignar-cliente');
            const createUserClientSelect = document.getElementById('crear-usuario-cliente');
            const usersFilterForm = document.getElementById('usuarios-filtros-form');
            const usersFilterClientSelect = document.getElementById('usuarios-filtro-cliente');
            const usersFilterRoleSelect = document.getElementById('usuarios-filtro-rol');
            const usersFilterNameInput = document.getElementById('usuarios-filtro-nombre');
            const usersClearFiltersLink = document.getElementById('usuarios-limpiar-filtros');
            let usersFilterTypingTimer = null;
            const usersScrollStorageKey = 'gestion-usuarios-scroll-y';
            const usersSearchFocusStorageKey = 'gestion-usuarios-search-focus';

            function persistUsersScrollPosition() {
                try {
                    window.sessionStorage.setItem(usersScrollStorageKey, String(window.scrollY || window.pageYOffset || 0));
                } catch (error) {
                    // Ignore storage errors and continue with default browser behavior.
                }
            }

            function restoreUsersScrollPosition() {
                try {
                    const storedPosition = window.sessionStorage.getItem(usersScrollStorageKey);

                    if (storedPosition === null) {
                        return;
                    }

                    window.sessionStorage.removeItem(usersScrollStorageKey);

                    const scrollY = Number(storedPosition);
                    if (Number.isNaN(scrollY)) {
                        return;
                    }

                    window.requestAnimationFrame(function () {
                        window.scrollTo(0, scrollY);
                    });
                } catch (error) {
                    // Ignore storage errors and continue with default browser behavior.
                }
            }

            function persistUsersSearchFocus() {
                if (!usersFilterNameInput) {
                    return;
                }

                try {
                    const shouldRestoreFocus = document.activeElement === usersFilterNameInput;
                    window.sessionStorage.setItem(usersSearchFocusStorageKey, shouldRestoreFocus ? '1' : '0');
                } catch (error) {
                    // Ignore storage errors and continue with default browser behavior.
                }
            }

            function restoreUsersSearchFocus() {
                if (!usersFilterNameInput) {
                    return;
                }

                try {
                    const shouldRestoreFocus = window.sessionStorage.getItem(usersSearchFocusStorageKey) === '1';
                    window.sessionStorage.removeItem(usersSearchFocusStorageKey);

                    if (!shouldRestoreFocus) {
                        return;
                    }

                    window.requestAnimationFrame(function () {
                        usersFilterNameInput.focus();

                        const textLength = usersFilterNameInput.value.length;
                        if (typeof usersFilterNameInput.setSelectionRange === 'function') {
                            usersFilterNameInput.setSelectionRange(textLength, textLength);
                        }
                    });
                } catch (error) {
                    // Ignore storage errors and continue with default browser behavior.
                }
            }

            function submitUsersFilters() {
                if (!usersFilterForm) {
                    return;
                }

                persistUsersScrollPosition();
                persistUsersSearchFocus();
                usersFilterForm.submit();
            }

            function syncRoleFilterOptions() {
                if (!usersFilterRoleSelect) {
                    return;
                }

                const selectedClientId = usersFilterClientSelect ? usersFilterClientSelect.value : '';
                let hasVisibleSelectedOption = false;

                Array.from(usersFilterRoleSelect.options).forEach((option, index) => {
                    if (index === 0) {
                        option.hidden = false;
                        return;
                    }

                    const optionClientId = option.dataset.clienteId;
                    const shouldShow = !selectedClientId || optionClientId === selectedClientId;

                    option.hidden = !shouldShow;

                    if (!shouldShow && option.selected) {
                        option.selected = false;
                    }

                    if (shouldShow && option.selected) {
                        hasVisibleSelectedOption = true;
                    }
                });

                if (!hasVisibleSelectedOption) {
                    usersFilterRoleSelect.value = '';
                }
            }

            if (assignClientSelect) {
                assignClientSelect.addEventListener('change', function () {
                    syncBranchOptions('asignar-cliente', 'asignar-sucursal', '{{ $clienteActual?->id }}');
                });
            }

            if (createUserClientSelect) {
                createUserClientSelect.addEventListener('change', function () {
                    syncBranchOptions('crear-usuario-cliente', 'crear-usuario-sucursal', '{{ $clienteActual?->id }}');
                });
            }

            if (usersFilterClientSelect) {
                usersFilterClientSelect.addEventListener('change', function () {
                    syncRoleFilterOptions();
                    submitUsersFilters();
                });
            }

            if (usersFilterRoleSelect) {
                usersFilterRoleSelect.addEventListener('change', submitUsersFilters);
            }

            if (usersFilterNameInput) {
                usersFilterNameInput.addEventListener('input', function () {
                    window.clearTimeout(usersFilterTypingTimer);
                    usersFilterTypingTimer = window.setTimeout(submitUsersFilters, 350);
                });
            }

            if (usersClearFiltersLink) {
                usersClearFiltersLink.addEventListener('click', function () {
                    persistUsersScrollPosition();
                    persistUsersSearchFocus();
                });
            }

            syncBranchOptions('asignar-cliente', 'asignar-sucursal', '{{ $clienteActual?->id }}');
            syncBranchOptions('crear-usuario-cliente', 'crear-usuario-sucursal', '{{ $clienteActual?->id }}');
            syncRoleFilterOptions();
            restoreUsersScrollPosition();
            restoreUsersSearchFocus();
        });

        function toggleAccordion(header) {
            const body = header.nextElementSibling;
            const isOpen = body.classList.contains('open');
            
            document.querySelectorAll('.accordion-body').forEach(el => {
                el.classList.remove('open');
            });
            document.querySelectorAll('.accordion-header').forEach(el => {
                el.classList.remove('open');
            });
            
            if (!isOpen) {
                body.classList.add('open');
                header.classList.add('open');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const hash = window.location.hash;
            if (!hash) {
                return;
            }

            const target = document.querySelector(hash);
            if (!target) {
                return;
            }

            window.requestAnimationFrame(function () {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
@endsection
