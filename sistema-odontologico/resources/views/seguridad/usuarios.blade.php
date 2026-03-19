@extends('layouts.app')

@section('title', 'Gestion de usuarios')

@section('content')
<div class="usuarios-page">
    <div class="page-header">
        <h1>Usuarios</h1>
        <p class="subtitle">Listado de usuarios del sistema con sus roles asignados.</p>
    </div>

    @if($isSuperAdmin)
    <div class="card block">
        <form method="GET" action="{{ route('seguridad.usuarios.index') }}" class="selector-row">
            <select name="cliente_id" onchange="this.form.submit()">
                <option value="">Todos los clientes</option>
                @foreach($clientesDisponibles as $clienteDisponible)
                    <option value="{{ $clienteDisponible->id }}" {{ $clienteSeleccionadoId === $clienteDisponible->id ? 'selected' : '' }}>
                        {{ $clienteDisponible->nombre_comercial }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>
    @endif

    <div class="card block">
        <div class="section-head">
            <h2>
                @if($isSuperAdmin && $clienteSeleccionadoId)
                    Usuarios de {{ $clientesDisponibles->firstWhere('id', $clienteSeleccionadoId)?->nombre_comercial ?? 'cliente seleccionado' }}
                @elseif($isSuperAdmin)
                    Todos los usuarios
                @else
                    Usuarios
                @endif
            </h2>
            <span class="count-badge">{{ $usuarios->count() }}</span>
        </div>

        @if($usuarios->isEmpty())
            <p class="muted">No hay usuarios registrados.</p>
        @else
        <div class="table-wrap">
            <table class="usuarios-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Email</th>
                        @if($isSuperAdmin)
                            <th>Cliente</th>
                        @endif
                        <th>Roles asignados</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                    <tr class="{{ $usuario->activo ? '' : 'row-inactivo' }}">
                        <td class="td-nombre">{{ $usuario->nombre_completo }}</td>
                        <td class="td-username">{{ $usuario->username }}</td>
                        <td class="td-email">{{ $usuario->email ?? '—' }}</td>
                        @if($isSuperAdmin)
                            <td>{{ $usuario->cliente?->nombre_comercial ?? '—' }}</td>
                        @endif
                        <td class="td-roles">
                            @forelse($usuario->roles as $rol)
                                <span class="role-badge">{{ $rol->nombre }}</span>
                            @empty
                                <span class="muted">Sin roles</span>
                            @endforelse
                        </td>
                        <td>
                            @if($usuario->activo)
                                <span class="badge-activo">Activo</span>
                            @else
                                <span class="badge-inactivo">Inactivo</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.usuarios-page { width: 100%; max-width: none; }
.page-header { margin-bottom: 1rem; }
.page-header h1 { margin: 0 0 .3rem; }
.subtitle { margin: 0; color: #64748b; }
.block { margin-bottom: 1rem; padding: 1rem 1.1rem; overflow: hidden; }
.block h2 { margin: 0 0 .6rem; font-size: 1.05rem; }
.section-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: .75rem; }
.section-head h2 { margin: 0; }
.count-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 2rem; padding: .2rem .5rem; border-radius: 999px; background: #e2e8f0; color: #334155; font-size: .78rem; font-weight: 700; }
.selector-row { display: flex; flex-wrap: wrap; gap: .5rem; }
.selector-row select { flex: 1 1 0; min-width: 0; }
.table-wrap { overflow-x: auto; }
.usuarios-table { width: 100%; border-collapse: collapse; font-size: .92rem; }
.usuarios-table th { text-align: left; padding: .55rem .75rem; border-bottom: 2px solid #e2e8f0; color: #475569; font-weight: 600; white-space: nowrap; }
.usuarios-table td { padding: .55rem .75rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
.usuarios-table tbody tr:last-child td { border-bottom: none; }
.usuarios-table tbody tr:hover { background: #f8fafc; }
.row-inactivo td { opacity: .55; }
.td-nombre { font-weight: 500; }
.td-username { color: #64748b; font-family: monospace; font-size: .88rem; }
.td-email { color: #64748b; }
.td-roles { display: flex; flex-wrap: wrap; gap: .35rem; align-items: center; padding-top: .45rem; padding-bottom: .45rem; }
.role-badge { display: inline-flex; align-items: center; padding: .2rem .65rem; border-radius: 999px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; font-size: .82rem; font-weight: 500; white-space: nowrap; }
.badge-activo { display: inline-flex; align-items: center; padding: .2rem .65rem; border-radius: 999px; background: #dcfce7; color: #166534; font-size: .82rem; font-weight: 500; }
.badge-inactivo { display: inline-flex; align-items: center; padding: .2rem .65rem; border-radius: 999px; background: #f1f5f9; color: #64748b; font-size: .82rem; font-weight: 500; }
.muted { color: #94a3b8; }
@media (max-width: 700px) {
    .usuarios-table th, .usuarios-table td { padding: .45rem .5rem; }
    .td-email { display: none; }
}
</style>
@endpush
