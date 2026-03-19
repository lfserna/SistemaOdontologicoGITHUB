<?php

namespace App\Modulos\Seguridad\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Permiso;
use App\Modulos\Seguridad\Models\Rol;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PermisosController extends Controller
{
    public function index(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $authUser = Auth::user();
        $isSuperAdmin = $authUser instanceof Usuario && $authUser->isSuperAdmin();

        $clientesDisponibles = collect();
        $clienteSeleccionadoId = $tenantClienteId;
        $clienteRolesSeleccionadoId = $tenantClienteId;

        if ($isSuperAdmin) {
            $clientesDisponibles = Cliente::query()
                ->where('estado', 'activo')
                ->orderBy('nombre_comercial')
                ->get(['id', 'nombre_comercial']);

            if ($request->filled('cliente_id')) {
                $candidateClienteId = $request->integer('cliente_id');
                if ($clientesDisponibles->contains('id', $candidateClienteId)) {
                    $clienteSeleccionadoId = $candidateClienteId;
                }
            }

            if ($request->filled('cliente_roles_id')) {
                $candidateClienteRolesId = $request->integer('cliente_roles_id');
                if ($clientesDisponibles->contains('id', $candidateClienteRolesId)) {
                    $clienteRolesSeleccionadoId = $candidateClienteRolesId;
                }
            }
        }

        $usuarios = Usuario::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $clienteSeleccionadoId))
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get();

        $rolesParaUsuario = Rol::query()
            ->where('cliente_id', $clienteSeleccionadoId)
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get();

        $roles = Rol::query()
            ->where('cliente_id', $clienteRolesSeleccionadoId)
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get();

        $rolesCatalogo = $isSuperAdmin
            ? Rol::query()
                ->where('activo', 1)
                ->orderBy('nombre')
                ->get(['id', 'cliente_id', 'nombre'])
            : $roles;

        $rolesPermisosMap = DB::table('rol_permiso')
            ->whereIn('rol_id', $rolesCatalogo->pluck('id')->all())
            ->get(['rol_id', 'permiso_id'])
            ->groupBy('rol_id')
            ->map(fn ($items) => $items->pluck('permiso_id')->map(fn ($id) => (int) $id)->values())
            ->toArray();

        $rolesTransferibles = collect();
        if ($isSuperAdmin) {
            $rolesTransferibles = Rol::query()
                ->with('cliente:id,nombre_comercial')
                ->where('activo', 1)
                ->orderBy('nombre')
                ->get();
        }

        $permisosAsignablesIds = $authUser instanceof Usuario
            ? $this->getAssignablePermissionIds($authUser)
            : [];

        $permisosPorModulo = Permiso::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->whereIn('id', $permisosAsignablesIds))
            ->orderBy('modulo')
            ->orderBy('nombre')
            ->get()
            ->groupBy('modulo');

        $rolSeleccionado = null;
        $permisosDelRol = collect();

        if ($request->filled('rol_id')) {
            $rolSeleccionado = Rol::query()
                ->where('cliente_id', $clienteRolesSeleccionadoId)
                ->find($request->integer('rol_id'));

            if ($rolSeleccionado) {
                $permisosDelRol = DB::table('rol_permiso')
                    ->where('rol_id', $rolSeleccionado->id)
                    ->pluck('permiso_id');
            }
        }

        $usuarioSeleccionado = null;
        $rolesDelUsuario = collect();

        if ($request->filled('usuario_id')) {
            $usuarioSeleccionado = Usuario::query()
                ->where('cliente_id', $clienteSeleccionadoId)
            ->find($request->integer('usuario_id'));
        }

        if ($usuarioSeleccionado) {
            $rolesDelUsuario = DB::table('usuario_rol')
                ->where('usuario_id', $usuarioSeleccionado->id)
                ->pluck('rol_id')
                ->map(fn ($id) => (int) $id);
        }

        return view('seguridad.permisos', compact(
            'usuarios',
            'roles',
            'permisosPorModulo',
            'rolSeleccionado',
            'permisosDelRol',
            'isSuperAdmin',
            'clientesDisponibles',
            'clienteSeleccionadoId',
            'clienteRolesSeleccionadoId',
            'rolesParaUsuario',
            'rolesCatalogo',
            'rolesPermisosMap',
            'rolesTransferibles',
            'usuarioSeleccionado',
            'rolesDelUsuario'
        ));
    }

    public function storeRol(Request $request)
    {
        $this->ensureCanCreateRoles();

        $tenantClienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:80',
                Rule::unique('roles', 'nombre')->where(fn ($q) => $q->where('cliente_id', $tenantClienteId)),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ]);

        $rol = Rol::query()->create([
            'cliente_id' => $tenantClienteId,
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? null,
            'activo' => 1,
        ]);

        return redirect()
            ->route('seguridad.permisos.index', ['rol_id' => $rol->id])
            ->with('success', 'Rol creado correctamente.');
    }

    public function syncRolePermisos(Request $request, int $rolId)
    {
        $this->ensureCanManageRoleDefinitions();

        $tenantClienteId = (int) session('tenant.cliente_id');
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);
        /** @var Usuario $actor */
        $isSuperAdmin = $actor->isSuperAdmin();

        $rol = Rol::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($rolId);

        $permisosAsignables = $this->getAssignablePermissionIds($actor);
        $seleccionados      = array_map('intval', (array) $request->input('permisos', []));
        $seleccionadosValidos = array_values(array_intersect($seleccionados, $permisosAsignables));

        $permisosActuales = DB::table('rol_permiso')
            ->where('rol_id', $rol->id)
            ->pluck('permiso_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Keep permissions the current user is not allowed to manage.
        $permisosNoGestionables = array_values(array_diff($permisosActuales, $permisosAsignables));
        $aSincronizar = array_values(array_unique(array_merge($permisosNoGestionables, $seleccionadosValidos)));

        DB::transaction(function () use ($rol, $aSincronizar) {
            DB::table('rol_permiso')->where('rol_id', $rol->id)->delete();

            if (! empty($aSincronizar)) {
                $filas = array_map(fn($pid) => [
                    'rol_id' => $rol->id,
                    'permiso_id' => $pid,
                ], $aSincronizar);

                DB::table('rol_permiso')->insert($filas);
            }
        });

        $redirectParams = ['rol_id' => $rol->id];
        if ($isSuperAdmin) {
            $redirectParams['cliente_roles_id'] = (int) $rol->cliente_id;
        }

        return redirect()
            ->route('seguridad.permisos.index', $redirectParams)
            ->with('success', 'Permisos del rol '.$rol->nombre.' actualizados correctamente.');
    }

    public function destroyRol(Request $request)
    {
        $this->ensureCanDeleteRoles();

        $tenantClienteId = (int) session('tenant.cliente_id');
        $actor = Auth::user();
        abort_unless($actor instanceof Usuario, 403);
        /** @var Usuario $actor */
        $isSuperAdmin = $actor->isSuperAdmin();

        $data = $request->validate([
            'rol_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $rol = Rol::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail((int) $data['rol_id']);

        $usuariosAsignados = DB::table('usuario_rol')
            ->where('rol_id', $rol->id)
            ->exists();

        if ($usuariosAsignados) {
            return back()->withErrors([
                'rol_id' => 'No se puede eliminar el rol porque tiene usuarios asignados.',
            ])->withInput();
        }

        DB::transaction(function () use ($rol): void {
            DB::table('rol_permiso')->where('rol_id', $rol->id)->delete();
            $rol->delete();
        });

        $redirectParams = [];
        if ($isSuperAdmin) {
            $redirectParams['cliente_roles_id'] = (int) $rol->cliente_id;
        }

        return redirect()
            ->route('seguridad.permisos.index', $redirectParams)
            ->with('success', 'Rol eliminado correctamente.');
    }

    public function syncUsuarioRoles(Request $request, int $usuarioId)
    {
        $this->ensureCanAssignRolesToUsers();

        $tenantClienteId = (int) session('tenant.cliente_id');
        $authUser = Auth::user();
        $isSuperAdmin = $authUser instanceof Usuario && $authUser->isSuperAdmin();

        $usuario = Usuario::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($usuarioId);

        $rolesValidos = Rol::query()
            ->where('cliente_id', (int) $usuario->cliente_id)
            ->where('activo', 1)
            ->pluck('id')
            ->all();

        $seleccionados = array_map('intval', (array) $request->input('roles', []));
        $aSincronizar  = array_values(array_intersect($seleccionados, $rolesValidos));

        DB::transaction(function () use ($usuario, $aSincronizar) {
            DB::table('usuario_rol')->where('usuario_id', $usuario->id)->delete();

            if (! empty($aSincronizar)) {
                $filas = array_map(fn($rolId) => [
                    'usuario_id' => $usuario->id,
                    'rol_id' => $rolId,
                ], $aSincronizar);

                DB::table('usuario_rol')->insert($filas);
            }
        });

        $redirectParams = ['usuario_id' => $usuario->id];
        if ($isSuperAdmin) {
            $redirectParams['cliente_id'] = (int) $usuario->cliente_id;
        }

        return redirect()
            ->route('seguridad.permisos.index', $redirectParams)
            ->with('success', 'Roles de '.$usuario->nombre_completo.' actualizados correctamente.');
    }

    public function transferRol(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'rol_origen_id' => ['required', 'integer', 'exists:roles,id'],
            'cliente_destino_id' => ['required', 'integer', 'exists:clientes,id'],
        ]);

        $rolOrigen = Rol::query()
            ->with('permisos:id')
            ->findOrFail((int) $data['rol_origen_id']);

        $clienteDestino = Cliente::query()
            ->where('estado', 'activo')
            ->findOrFail((int) $data['cliente_destino_id']);

        if ((int) $rolOrigen->cliente_id === (int) $clienteDestino->id) {
            return back()->withErrors([
                'cliente_destino_id' => 'El cliente destino debe ser diferente al cliente origen del rol.',
            ])->withInput();
        }

        $usuariosConRol = DB::table('usuario_rol')
            ->where('rol_id', $rolOrigen->id)
            ->exists();

        if ($usuariosConRol) {
            return back()->withErrors([
                'rol_origen_id' => 'No se puede transferir este rol porque tiene usuarios asignados. Primero quita esas asignaciones.',
            ])->withInput();
        }

        DB::transaction(function () use ($rolOrigen, $clienteDestino): void {
            $rolDestino = Rol::query()->firstOrCreate(
                [
                    'cliente_id' => (int) $clienteDestino->id,
                    'nombre' => $rolOrigen->nombre,
                ],
                [
                    'descripcion' => $rolOrigen->descripcion,
                    'activo' => 1,
                ]
            );

            $rolDestino->update([
                'descripcion' => $rolOrigen->descripcion,
                'activo' => 1,
            ]);

            $rolDestino->permisos()->sync($rolOrigen->permisos->pluck('id')->all());

            DB::table('rol_permiso')->where('rol_id', $rolOrigen->id)->delete();
            $rolOrigen->delete();
        });

        return back()->with('success', 'Rol transferido correctamente al cliente '.$clienteDestino->nombre_comercial.'.');
    }

    private function ensureCanManageRoleDefinitions(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'roles.asignar_permisos']), 403);
    }

    private function ensureCanCreateRoles(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'roles.crear']), 403);
    }

    private function ensureCanAssignRolesToUsers(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'usuarios.asignar_roles']), 403);
    }

    private function ensureCanDeleteRoles(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'roles.eliminar']), 403);
    }

    private function ensureSuperAdmin(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof Usuario && $user->isSuperAdmin(), 403);
    }

    private function getAssignablePermissionIds($user): array
    {
        if (! $user instanceof Usuario) {
            return [];
        }

        if ($user->isSuperAdmin()) {
            return Permiso::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        if ($user->hasAnyPermission(['seguridad.administrar', 'roles.asignar_permisos'])) {
            return Permiso::query()
                ->where('slug', '!=', 'super.admin')
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        $directos = DB::table('usuario_permiso')
            ->where('usuario_id', $user->id)
            ->pluck('permiso_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $porRol = DB::table('usuario_rol')
            ->join('rol_permiso', 'rol_permiso.rol_id', '=', 'usuario_rol.rol_id')
            ->where('usuario_rol.usuario_id', $user->id)
            ->pluck('rol_permiso.permiso_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return array_values(array_unique(array_merge($directos, $porRol)));
    }
}
