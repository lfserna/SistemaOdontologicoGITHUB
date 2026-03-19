@extends('layouts.app')

@section('title', 'Gestion de usuarios: Roles y permisos')

@section('content')
<div class="rbac-page">
    <div class="page-hero">
        <h1>Roles y permisos</h1>
        <p>Gestiona roles por cliente, asigna permisos por modulo y controla el acceso de usuarios de forma clara.</p>
    </div>

    @algunoPermiso(['seguridad.administrar','seguridad.roles.ver','roles.ver','roles.crear','roles.asignar_permisos','usuarios.asignar_roles'])
    <div class="card block roles-overview">
        <div class="section-head">
            <h2>Roles disponibles</h2>
            <span class="count-badge">{{ $roles->count() }}</span>
        </div>
        @if($roles->isNotEmpty())
            <div class="tag-cloud readonly-tags">
                @foreach($roles as $rol)
                    <span class="selection-chip is-readonly">{{ $rol->nombre }}</span>
                @endforeach
            </div>
        @else
            <p class="muted">No hay roles creados para este cliente.</p>
        @endif
    </div>
    @endalgunoPermiso

    <div class="grid-two">
        @algunoPermiso(['seguridad.administrar','roles.crear'])
        <div class="card block">
            <h2>Crear rol</h2>
            <form method="POST" action="{{ route('seguridad.roles.store') }}" class="form-grid form-grid-single">
                @csrf
                <div>
                    <label>Nombre del rol *</label>
                    <input name="nombre" value="{{ old('nombre') }}" required maxlength="80">
                </div>
                <div>
                    <label>Descripcion</label>
                    <input name="descripcion" value="{{ old('descripcion') }}" maxlength="255">
                </div>
                <div class="full">
                    <button class="btn" type="submit">Crear rol</button>
                </div>
            </form>
        </div>
        @endalgunoPermiso

        @algunoPermiso(['seguridad.administrar','usuarios.asignar_roles'])
        <div class="card block">
            <h2>Asignar roles a usuario</h2>
            <p class="muted helper-note" style="margin-top:0;">Se muestran solo los roles del cliente seleccionado.</p>
            <form method="GET" action="{{ route('seguridad.permisos.index') }}" class="selector-row selector-row-usuarios" id="filtro-roles-form">
                @if($isSuperAdmin)
                    <select name="cliente_id" id="filtro-cliente-roles" required>
                        <option value="">Seleccionar cliente...</option>
                        @foreach($clientesDisponibles as $clienteDisponible)
                            <option value="{{ $clienteDisponible->id }}" {{ $clienteSeleccionadoId === $clienteDisponible->id ? 'selected' : '' }}>
                                {{ $clienteDisponible->nombre_comercial }}
                            </option>
                        @endforeach
                    </select>
                @endif
                <select name="usuario_id" id="filtro-usuario-roles" required>
                    <option value="">Seleccionar usuario...</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id }}" data-cliente-id="{{ $u->cliente_id }}" {{ optional($usuarioSeleccionado)->id === $u->id ? 'selected' : '' }}>
                            {{ $u->nombre_completo }} ({{ $u->username }})
                        </option>
                    @endforeach
                </select>
                @if($rolSeleccionado)
                    <input type="hidden" name="rol_id" value="{{ $rolSeleccionado->id }}">
                @endif
            </form>

            @if($usuarioSeleccionado)
                <form method="POST" action="{{ route('seguridad.usuarios.roles.sync', $usuarioSeleccionado->id) }}" class="list-form">
                    @csrf
                    @if($isSuperAdmin)
                        <input type="hidden" name="cliente_id" value="{{ $clienteSeleccionadoId }}">
                    @endif
                    <p class="target"><strong>Usuario:</strong> {{ $usuarioSeleccionado->nombre_completo }}</p>
                    <div class="chip-grid role-chip-grid">
                        @forelse($rolesParaUsuario as $rol)
                            <label class="selection-card">
                                <input class="selection-input" type="checkbox" name="roles[]" value="{{ $rol->id }}" {{ $rolesDelUsuario->contains($rol->id) ? 'checked' : '' }} @disabled(! auth()->user()->hasAnyPermission(['seguridad.administrar','usuarios.asignar_roles']))>
                                <span class="selection-chip">{{ $rol->nombre }}</span>
                            </label>
                        @empty
                            <p class="muted">No hay roles creados para este cliente.</p>
                        @endforelse
                    </div>
                    @if(auth()->user()->hasAnyPermission(['seguridad.administrar','usuarios.asignar_roles']))
                        <button class="btn" type="submit">Guardar roles del usuario</button>
                    @else
                        <p class="muted helper-note">Modo lectura. Puedes ver los roles del usuario, pero no modificarlos.</p>
                    @endif
                </form>
            @endif
        </div>
        @endalgunoPermiso
    </div>

    @permiso('super.admin')
    <div class="card block">
        <h2>Transferir rol a cliente</h2>
        <p class="muted helper-note" style="margin-top:0;">Mueve el rol seleccionado al cliente destino (incluyendo sus permisos).</p>
        <form method="POST" action="{{ route('seguridad.roles.transferir') }}" class="selector-row">
            @csrf
            <select name="rol_origen_id" required>
                <option value="">Seleccionar rol origen...</option>
                @foreach($rolesTransferibles as $rolTransferible)
                    <option value="{{ $rolTransferible->id }}" @selected(old('rol_origen_id') == $rolTransferible->id)>
                        {{ $rolTransferible->nombre }} - {{ $rolTransferible->cliente?->nombre_comercial ?? 'Sin cliente' }}
                    </option>
                @endforeach
            </select>
            <select name="cliente_destino_id" required>
                <option value="">Seleccionar cliente destino...</option>
                @foreach($clientesDisponibles as $clienteDisponible)
                    <option value="{{ $clienteDisponible->id }}" @selected(old('cliente_destino_id') == $clienteDisponible->id)>
                        {{ $clienteDisponible->nombre_comercial }}
                    </option>
                @endforeach
            </select>
            <button class="btn" type="submit">Transferir rol</button>
        </form>
    </div>
    @endpermiso

    @algunoPermiso(['seguridad.administrar','seguridad.roles.ver','roles.ver','roles.asignar_permisos'])
    <div class="card block">
        <h2>Asignar permisos a rol</h2>
        <p class="muted helper-note" style="margin-top:0;">Visualiza y asigna permisos por módulo al rol seleccionado según tu nivel de administración.</p>
        <form method="GET" action="{{ route('seguridad.permisos.index') }}" class="selector-row" id="filtro-permisos-form">
            @if($isSuperAdmin)
                <select name="cliente_roles_id" id="filtro-cliente-roles-permisos" required>
                    <option value="">Seleccionar cliente...</option>
                    @foreach($clientesDisponibles as $clienteDisponible)
                        <option value="{{ $clienteDisponible->id }}" {{ $clienteRolesSeleccionadoId === $clienteDisponible->id ? 'selected' : '' }}>
                            {{ $clienteDisponible->nombre_comercial }}
                        </option>
                    @endforeach
                </select>
            @endif
            <select name="rol_id" id="filtro-rol-por-cliente" required>
                <option value="">Seleccionar rol...</option>
                @foreach($rolesCatalogo as $rol)
                    <option value="{{ $rol->id }}" data-cliente-id="{{ $rol->cliente_id }}" {{ optional($rolSeleccionado)->id === $rol->id ? 'selected' : '' }}>
                        {{ $rol->nombre }}
                    </option>
                @endforeach
            </select>
            @if($usuarioSeleccionado)
                <input type="hidden" name="usuario_id" value="{{ $usuarioSeleccionado->id }}">
            @endif
            @if($isSuperAdmin)
                <input type="hidden" name="cliente_id" value="{{ $clienteSeleccionadoId }}">
            @endif
            <button class="btn" type="button" id="toggle-permisos-btn">Mostrar/ocultar permisos</button>
        </form>

        <form method="POST" action="{{ $rolSeleccionado ? route('seguridad.roles.permisos.sync', $rolSeleccionado->id) : '#' }}" class="list-form" id="form-permisos-rol" data-action-template="{{ route('seguridad.roles.permisos.sync', ['rol' => '__ROL__']) }}">
                @csrf
                <p class="target"><strong>Rol:</strong> <span id="rol-permisos-nombre">{{ $rolSeleccionado?->nombre ?? 'Sin seleccionar' }}</span></p>

                <div id="permisos-panel" class="{{ $rolSeleccionado ? '' : 'is-collapsed' }}">
                @foreach($permisosPorModulo as $modulo => $permisos)
                    <div class="modulo-edit">
                        <div class="section-head">
                            <h3>{{ $modulo }}</h3>
                            <span class="count-badge">{{ $permisos->count() }}</span>
                        </div>
                        <div class="chip-grid">
                            @foreach($permisos as $permiso)
                                <label class="selection-card">
                                    <input class="selection-input" type="checkbox" name="permisos[]" value="{{ $permiso->id }}" {{ $permisosDelRol->contains($permiso->id) ? 'checked' : '' }} @disabled(! auth()->user()->hasAnyPermission(['seguridad.administrar','roles.asignar_permisos']))>
                                    <span class="selection-chip">{{ $permiso->nombre }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                </div>

                @if(auth()->user()->hasAnyPermission(['seguridad.administrar','roles.asignar_permisos']))
                    <div class="selector-row" style="margin-top: .9rem;">
                        <button class="btn" type="submit">Guardar permisos del rol</button>
                        <button class="btn" type="button" id="collapse-permisos-btn">Contraer permisos</button>
                    </div>
                @else
                    <p class="muted helper-note">Modo lectura. Puedes ver los permisos actuales del rol, pero no modificarlos.</p>
                @endif
            </form>
    </div>
    @endalgunoPermiso

    @algunoPermiso(['seguridad.administrar','roles.eliminar'])
    <div class="card block">
        <h2>Eliminar rol</h2>
        <p class="muted helper-note" style="margin-top:0;">Solo puedes eliminar roles que no tengan usuarios asignados.</p>
        <form method="POST" action="{{ route('seguridad.roles.destroy') }}" class="selector-row">
            @csrf
            <select name="rol_id" id="filtro-rol-eliminar" required>
                <option value="">Seleccionar rol a eliminar...</option>
                @foreach($rolesCatalogo as $rol)
                    <option value="{{ $rol->id }}" data-cliente-id="{{ $rol->cliente_id }}">{{ $rol->nombre }}</option>
                @endforeach
            </select>
            @if($isSuperAdmin)
                <input type="hidden" name="cliente_roles_id" value="{{ $clienteRolesSeleccionadoId }}">
            @endif
            <button class="btn" type="submit" onclick="return confirm('Esta accion eliminara el rol seleccionado. Deseas continuar?')">Eliminar rol</button>
        </form>
    </div>
    @endalgunoPermiso
</div>
@endsection

@push('styles')
<style>
.rbac-page { width: 100%; max-width: none; }
.block { margin-bottom: 1rem; padding: 1rem 1.1rem; overflow: hidden; border-radius: 14px; }
.block h2 { margin: 0 0 .6rem; font-size: 1.08rem; color: #143249; }
.roles-overview { padding-bottom: .9rem; }
.grid-two { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1rem; }
.selector-row { display: flex; flex-wrap: wrap; gap: .5rem; margin: .6rem 0 0; }
.selector-row > * { min-width: 0; }
.selector-row select { flex: 1 1 0; width: 100%; }
.selector-row .btn { flex: 0 0 auto; white-space: nowrap; max-width: 100%; }
.form-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: .75rem; }
.form-grid > div { min-width: 0; }
.form-grid input, .form-grid select { width: 100%; }
.form-grid-single { grid-template-columns: 1fr; }
.form-grid .full { grid-column: 1 / -1; }
.list-form { margin-top: .8rem; }
.target { margin: .35rem 0 .75rem; }
.helper-note { margin: .85rem 0 0; }
.section-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: .55rem; }
.section-head h2, .section-head h3 { margin: 0; }
.count-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 2rem; padding: .2rem .5rem; border-radius: 999px; background: #e2e8f0; color: #334155; font-size: .78rem; font-weight: 700; }
.tag-cloud, .chip-grid { display: flex; flex-wrap: wrap; gap: .65rem; }
.role-chip-grid { margin-bottom: .6rem; }
.selection-card { position: relative; display: inline-flex; }
.selection-input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.selection-input:disabled { cursor: default; }
.selection-chip { display: inline-flex; align-items: center; min-height: 2.4rem; padding: .55rem .85rem; border-radius: 999px; border: 1px solid #cbd5e1; background: #f8fafc; color: #334155; font-size: .9rem; line-height: 1.2; transition: background-color .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease; }
.selection-card:hover .selection-chip { border-color: #94a3b8; background: #f1f5f9; }
.selection-input:focus + .selection-chip { outline: none; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16); }
.selection-input:checked + .selection-chip { background: #dcfce7; border-color: #86efac; color: #166534; }
.selection-input:disabled + .selection-chip { cursor: default; }
.readonly-tags { margin-top: .35rem; }
.selection-chip.is-readonly { background: #f8fafc; border-color: #dbe4ee; color: #475569; }
.modulo-edit {
    border: 1px solid #dbe7f3;
    border-radius: 12px;
    margin-top: .8rem;
    padding: .75rem;
    background: #fbfdff;
}
.is-collapsed { display: none; }
@media (max-width: 900px) {
    .grid-two, .form-grid { grid-template-columns: 1fr; }
        .selector-row { flex-direction: column; }
        .selection-card { width: 100%; }
        .selection-chip { width: 100%; }
}
</style>
@endpush

<script id="roles-permisos-map" type="application/json">@json($rolesPermisosMap)</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rolSelect = document.getElementById('filtro-rol-por-cliente');
    const panel = document.getElementById('permisos-panel');
    const rolNombre = document.getElementById('rol-permisos-nombre');
    const formPermisos = document.getElementById('form-permisos-rol');
    const toggleBtn = document.getElementById('toggle-permisos-btn');
    const collapseBtn = document.getElementById('collapse-permisos-btn');

    if (!rolSelect || !panel || !rolNombre || !formPermisos) {
        return;
    }

    const rolesPermisosMapNode = document.getElementById('roles-permisos-map');
    const rolesPermisosMap = rolesPermisosMapNode ? JSON.parse(rolesPermisosMapNode.textContent) : {};

    const updateRolePermissionsUI = function () {
        const rolId = rolSelect.value;
        const selectedOption = rolSelect.options[rolSelect.selectedIndex];

        if (!rolId) {
            rolNombre.textContent = 'Sin seleccionar';
            panel.classList.add('is-collapsed');
            formPermisos.setAttribute('action', '#');
            return;
        }

        rolNombre.textContent = selectedOption ? selectedOption.textContent.trim() : 'Sin seleccionar';
        panel.classList.remove('is-collapsed');

        const actionTemplate = formPermisos.dataset.actionTemplate;
        formPermisos.setAttribute('action', actionTemplate.replace('__ROL__', rolId));

        const permitidos = new Set((rolesPermisosMap[rolId] || []).map(function (id) {
            return Number(id);
        }));

        document.querySelectorAll('input[name="permisos[]"]').forEach(function (input) {
            input.checked = permitidos.has(Number(input.value));
        });
    };

    rolSelect.addEventListener('change', updateRolePermissionsUI);

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            panel.classList.toggle('is-collapsed');
        });
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function () {
            panel.classList.add('is-collapsed');
        });
    }

    updateRolePermissionsUI();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const clienteSelect = document.getElementById('filtro-cliente-roles');
    const usuarioSelect = document.getElementById('filtro-usuario-roles');
    const filtroForm = document.getElementById('filtro-roles-form');
    const clienteRolesPermisosSelect = document.getElementById('filtro-cliente-roles-permisos');
    const rolPorClienteSelect = document.getElementById('filtro-rol-por-cliente');
    const rolEliminarSelect = document.getElementById('filtro-rol-eliminar');

    function filtrarUsuariosPorCliente() {
        if (!clienteSelect || !usuarioSelect) {
            return;
        }

        const clienteId = clienteSelect.value;
        let selectedVisible = false;

        Array.from(usuarioSelect.options).forEach((option, index) => {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const optionClienteId = option.dataset.clienteId;
            const mostrar = !clienteId || optionClienteId === clienteId;
            option.hidden = !mostrar;

            if (!mostrar && option.selected) {
                option.selected = false;
            }

            if (mostrar && option.selected) {
                selectedVisible = true;
            }
        });

        if (!selectedVisible) {
            usuarioSelect.value = '';
        }
    }

    function filtrarRolesPorCliente(selectElement, clienteId) {
        if (!selectElement) {
            return;
        }

        let selectedVisible = false;

        Array.from(selectElement.options).forEach((option, index) => {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const optionClienteId = option.dataset.clienteId;
            const mostrar = !clienteId || optionClienteId === clienteId;
            option.hidden = !mostrar;

            if (!mostrar && option.selected) {
                option.selected = false;
            }

            if (mostrar && option.selected) {
                selectedVisible = true;
            }
        });

        if (!selectedVisible) {
            selectElement.value = '';
        }
    }

    if (clienteSelect && usuarioSelect && filtroForm) {
        clienteSelect.addEventListener('change', function () {
            filtrarUsuariosPorCliente();
            filtroForm.submit();
        });

        usuarioSelect.addEventListener('change', function () {
            filtroForm.submit();
        });

        filtrarUsuariosPorCliente();
    } else if (usuarioSelect && filtroForm) {
        usuarioSelect.addEventListener('change', function () {
            filtroForm.submit();
        });
    }

    if (clienteRolesPermisosSelect) {
        const actualizarRoles = function () {
            const clienteId = clienteRolesPermisosSelect.value;
            filtrarRolesPorCliente(rolPorClienteSelect, clienteId);
            filtrarRolesPorCliente(rolEliminarSelect, clienteId);
        };

        clienteRolesPermisosSelect.addEventListener('change', actualizarRoles);
        actualizarRoles();
    }

});
</script>
