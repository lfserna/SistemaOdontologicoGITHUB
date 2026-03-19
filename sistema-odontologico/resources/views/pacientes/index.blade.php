@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<div class="card" style="margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;">
        <div>
            <h1 style="margin:0 0 4px;">Pacientes</h1>
            <p class="muted" style="margin:0;">Listado general con busqueda por nombre, apellidos, codigo o identificacion.</p>
        </div>
        @permiso('pacientes.crear')
        <a href="{{ route('pacientes.create') }}" class="btn">+ Nuevo paciente</a>
        @endpermiso
    </div>
</div>

<div class="card" style="margin-bottom:12px;">
    <form method="GET" action="{{ route('pacientes.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ $search }}" placeholder="Buscar por codigo, identificacion o nombre..." style="flex:1 1 260px;">
        <button class="btn" type="submit">Buscar</button>
        @if($search !== '')
            <a class="btn" href="{{ route('pacientes.index') }}" style="background:#64748b;">Limpiar</a>
        @endif
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-size:.93rem;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Codigo</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Nombre completo</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Identificacion</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Telefono</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Ciudad</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Estado</th>
                    <th style="text-align:left;padding:10px;border-bottom:2px solid #d7e1ee;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pacientes as $paciente)
                <tr>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;font-family:monospace;">{{ $paciente->codigo_paciente }}</td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">{{ $paciente->nombre_completo }}</td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">{{ $paciente->numero_identificacion }}</td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">{{ $paciente->telefono ?? '—' }}</td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">{{ $paciente->ciudad ?? '—' }}</td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">
                        @if($paciente->activo)
                            <span style="display:inline-flex;padding:.2rem .55rem;border-radius:999px;background:#dcfce7;color:#166534;font-size:.8rem;">Activo</span>
                        @else
                            <span style="display:inline-flex;padding:.2rem .55rem;border-radius:999px;background:#f1f5f9;color:#64748b;font-size:.8rem;">Inactivo</span>
                        @endif
                    </td>
                    <td style="padding:10px;border-bottom:1px solid #e5edf6;">
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            @permiso('pacientes.ver')
                            <a href="{{ route('pacientes.show', $paciente->id) }}" class="btn" style="padding:6px 10px;">Ver</a>
                            @endpermiso
                            @permiso('pacientes.editar')
                            <a href="{{ route('pacientes.edit', $paciente->id) }}" class="btn" style="padding:6px 10px;background:#0f766e;">Editar</a>
                            @endpermiso
                            @permiso('pacientes.eliminar')
                            <form method="POST" action="{{ route('pacientes.change_state', $paciente->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="activo" value="{{ $paciente->activo ? 0 : 1 }}">
                                <button class="btn" style="padding:6px 10px;background:#64748b;" type="submit">{{ $paciente->activo ? 'Inactivar' : 'Activar' }}</button>
                            </form>
                            @endpermiso
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:12px;text-align:center;color:#94a3b8;">No hay pacientes registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:14px;">{{ $pacientes->links() }}</div>
</div>
@endsection
