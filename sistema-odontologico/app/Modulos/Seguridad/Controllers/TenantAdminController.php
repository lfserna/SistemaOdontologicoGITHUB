<?php

namespace App\Modulos\Seguridad\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Seguridad\Models\Rol;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TenantAdminController extends Controller
{
    public function index(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();
        $panelActivo = in_array($request->query('panel'), ['clientes', 'sucursales', 'usuarios'], true)
            ? $request->query('panel')
            : null;
        $canAssignUserClient = $user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'seguridad.usuarios.asignar_cliente']);
        $usuarioFiltroClienteId = $isSuperAdmin ? (int) $request->integer('usuarios_cliente_id') : $tenantClienteId;
        $usuarioFiltroRolId = (int) $request->integer('usuarios_rol_id');
        $usuarioFiltroNombre = trim((string) $request->input('usuarios_nombre', ''));
        $mostrarUsuariosPanel = $panelActivo === 'usuarios'
            || $request->boolean('usuarios_panel')
            || ($isSuperAdmin && $usuarioFiltroClienteId > 0)
            || $usuarioFiltroRolId > 0
            || $usuarioFiltroNombre !== '';

        $timezoneConfig = DB::table('configuraciones_cliente')
            ->where('cliente_id', $tenantClienteId)
            ->value('zona_horaria');

        $sucursalesClienteActual = Sucursal::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->where('estado', 'activa')
            ->orderBy('cliente_id')
            ->orderBy('nombre')
            ->get(['id', 'cliente_id', 'codigo', 'nombre']);

        $clientesGestion = Cliente::query()
            ->orderBy('nombre_comercial')
            ->get();

        $sucursalesGestion = Sucursal::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->with('cliente:id,nombre_comercial')
            ->orderBy('cliente_id')
            ->orderBy('nombre')
            ->get();

        $sucursalesParaAsignacion = Sucursal::query()
            ->when(! $canAssignUserClient, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->where('estado', 'activa')
            ->orderBy('cliente_id')
            ->orderBy('nombre')
            ->get(['id', 'cliente_id', 'codigo', 'nombre']);

        $usuariosParaAsignacion = Usuario::query()
            ->when(! $canAssignUserClient, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->with('cliente:id,nombre_comercial')
            ->orderBy('nombres')
            ->orderBy('apellidos')
            ->get(['id', 'cliente_id', 'nombres', 'apellidos', 'username', 'activo']);

        $rolesFiltroUsuarios = Rol::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->where('activo', 1)
            ->orderBy('nombre')
            ->get(['id', 'cliente_id', 'nombre']);

        return view('seguridad.gestion', [
            'clienteActual' => Cliente::query()->find($tenantClienteId),
            'todosLosClientes' => $clientesGestion,
            'clientesGestion' => $clientesGestion,
            'sucursalesGestion' => $sucursalesGestion,
            'sucursales' => $sucursalesClienteActual,
            'usuarios' => Usuario::query()
                ->when(! $isSuperAdmin, fn ($q) => $q->where('cliente_id', $tenantClienteId))
                ->when($isSuperAdmin && $usuarioFiltroClienteId > 0, fn ($q) => $q->where('cliente_id', $usuarioFiltroClienteId))
                ->when($usuarioFiltroRolId > 0, fn ($q) => $q->whereHas('roles', fn ($roleQuery) => $roleQuery->where('roles.id', $usuarioFiltroRolId)))
                ->when($usuarioFiltroNombre !== '', function ($q) use ($usuarioFiltroNombre) {
                    $q->where(function ($nameQuery) use ($usuarioFiltroNombre) {
                        $nameQuery
                            ->where('nombres', 'like', '%'.$usuarioFiltroNombre.'%')
                            ->orWhere('apellidos', 'like', '%'.$usuarioFiltroNombre.'%');
                    });
                })
                ->with(['sucursales', 'roles', 'cliente:id,nombre_comercial'])
                ->orderBy('nombres')
                ->orderBy('apellidos')
                ->get(),
            'rolesFiltroUsuarios' => $rolesFiltroUsuarios,
            'usuarioFiltroClienteId' => $usuarioFiltroClienteId > 0 ? $usuarioFiltroClienteId : null,
            'usuarioFiltroRolId' => $usuarioFiltroRolId > 0 ? $usuarioFiltroRolId : null,
            'usuarioFiltroNombre' => $usuarioFiltroNombre,
            'mostrarUsuariosPanel' => $mostrarUsuariosPanel,
            'usuariosParaAsignacion' => $usuariosParaAsignacion,
            'sucursalesParaAsignacion' => $sucursalesParaAsignacion,
            'timezoneActual' => $timezoneConfig ?? config('app.timezone'),
            'isSuperAdmin' => $isSuperAdmin,
            'canAssignUserClient' => $canAssignUserClient,
            'panelActivo' => $panelActivo,
        ]);
    }

    public function storeCliente(Request $request)
    {
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30', 'unique:clientes,codigo'],
            'nombre_comercial' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:150'],
            'nit' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp,svg'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos/clientes', 'public');
        }

        Cliente::query()->create([
            'codigo' => $data['codigo'],
            'nombre_comercial' => $data['nombre_comercial'],
            'razon_social' => $data['razon_social'] ?? null,
            'nit' => $data['nit'] ?? null,
            'email' => $data['email'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'pais' => $data['pais'] ?? null,
            'logo_path' => $logoPath,
            'estado' => 'activo',
        ]);

        return back()->with('success', 'Cliente creado correctamente.');
    }

    public function updateCliente(Request $request, int $cliente)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $clienteModel = Cliente::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('id', $tenantClienteId))
            ->findOrFail($cliente);

        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('clientes', 'codigo')->ignore($clienteModel->id)],
            'nombre_comercial' => ['required', 'string', 'max:150'],
            'razon_social' => ['nullable', 'string', 'max:150'],
            'nit' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp,svg'],
        ]);

        if ($request->hasFile('logo')) {
            $newPath = $request->file('logo')->store('logos/clientes', 'public');

            if ($clienteModel->logo_path) {
                Storage::disk('public')->delete($clienteModel->logo_path);
            }

            $clienteModel->logo_path = $newPath;
        }

        $clienteModel->fill([
            'codigo' => $data['codigo'],
            'nombre_comercial' => $data['nombre_comercial'],
            'razon_social' => $data['razon_social'] ?? null,
            'nit' => $data['nit'] ?? null,
            'email' => $data['email'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'pais' => $data['pais'] ?? null,
        ]);
        $clienteModel->save();

        return back()->with('success', 'Cliente actualizado correctamente.');
    }

    public function toggleClienteEstado(int $cliente)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $clienteModel = Cliente::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('id', $tenantClienteId))
            ->findOrFail($cliente);

        $clienteModel->estado = $clienteModel->estado === 'activo' ? 'inactivo' : 'activo';
        $clienteModel->save();

        return back()->with('success', 'Estado del cliente actualizado correctamente.');
    }

    public function storeSucursal(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $data = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'codigo' => ['required', 'string', 'max:30'],
            'nombre' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'responsable' => ['nullable', 'string', 'max:150'],
            'hora_apertura' => ['nullable', 'date_format:H:i'],
            'hora_cierre' => ['nullable', 'date_format:H:i'],
        ]);

        $clienteId = (int) $data['cliente_id'];

        if (! $isSuperAdmin && $clienteId !== $tenantClienteId) {
            return back()->withErrors([
                'cliente_id' => 'No tienes permisos para crear sucursales en otro cliente.',
            ])->withInput();
        }

        $exists = Sucursal::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', $data['codigo'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'codigo' => 'Ya existe una sucursal con ese codigo para el cliente actual.',
            ]);
        }

        Sucursal::query()->create([
            'cliente_id' => $clienteId,
            'codigo' => $data['codigo'],
            'nombre' => $data['nombre'],
            'email' => $data['email'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'responsable' => $data['responsable'] ?? null,
            'hora_apertura' => $data['hora_apertura'] ?? null,
            'hora_cierre' => $data['hora_cierre'] ?? null,
            'estado' => 'activa',
        ]);

        return back()->with('success', 'Sucursal creada correctamente.');
    }

    public function updateSucursal(Request $request, int $sucursal)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $sucursalModel = Sucursal::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($sucursal);

        $data = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'codigo' => ['required', 'string', 'max:30'],
            'nombre' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'responsable' => ['nullable', 'string', 'max:150'],
            'hora_apertura' => ['nullable', 'date_format:H:i'],
            'hora_cierre' => ['nullable', 'date_format:H:i'],
        ]);

        $clienteId = (int) $data['cliente_id'];
        if (! $isSuperAdmin && $clienteId !== $tenantClienteId) {
            return back()->withErrors([
                'cliente_id' => 'No tienes permisos para mover sucursales a otro cliente.',
            ])->withInput();
        }

        $codigoExiste = Sucursal::query()
            ->where('cliente_id', $clienteId)
            ->where('codigo', $data['codigo'])
            ->where('id', '!=', $sucursalModel->id)
            ->exists();

        if ($codigoExiste) {
            return back()->withErrors([
                'codigo' => 'Ya existe otra sucursal con ese codigo para el cliente seleccionado.',
            ])->withInput();
        }

        $sucursalModel->update([
            'cliente_id' => $clienteId,
            'codigo' => $data['codigo'],
            'nombre' => $data['nombre'],
            'email' => $data['email'] ?? null,
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'ciudad' => $data['ciudad'] ?? null,
            'responsable' => $data['responsable'] ?? null,
            'hora_apertura' => $data['hora_apertura'] ?? null,
            'hora_cierre' => $data['hora_cierre'] ?? null,
        ]);

        return back()->with('success', 'Sucursal actualizada correctamente.');
    }

    public function toggleSucursalEstado(int $sucursal)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $sucursalModel = Sucursal::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($sucursal);

        $sucursalModel->estado = $sucursalModel->estado === 'activa' ? 'inactiva' : 'activa';
        $sucursalModel->save();

        return back()->with('success', 'Estado de la sucursal actualizado correctamente.');
    }

    public function storeUsuario(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'sucursal_id' => ['required', 'integer'],
        ]);

        $clienteId = $isSuperAdmin
            ? (int) ($data['cliente_id'] ?? 0)
            : $tenantClienteId;

        if (! $clienteId) {
            return back()->withErrors([
                'cliente_id' => 'Debes seleccionar un cliente para crear el usuario.',
            ])->withInput();
        }

        $branch = Sucursal::query()
            ->where('cliente_id', $clienteId)
            ->where('id', $data['sucursal_id'])
            ->first();

        if (! $branch) {
            return back()->withErrors([
                'sucursal_id' => 'Sucursal invalida para el cliente seleccionado.',
            ])->withInput();
        }

        $duplicateUsername = Usuario::query()
            ->where('cliente_id', $clienteId)
            ->where('username', $data['username'])
            ->exists();

        if ($duplicateUsername) {
            return back()->withErrors([
                'username' => 'Ese username ya existe para el cliente seleccionado.',
            ])->withInput();
        }

        DB::transaction(function () use ($data, $clienteId): void {
            $usuario = Usuario::query()->create([
                'cliente_id' => $clienteId,
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'password' => Hash::make($data['password']),
                'activo' => 1,
            ]);

            DB::table('usuario_sucursales')->insert([
                'usuario_id' => $usuario->id,
                'sucursal_id' => $data['sucursal_id'],
            ]);
        });

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function updateUsuario(Request $request, int $usuario)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $isSuperAdmin = $user instanceof Usuario && $user->isSuperAdmin();

        $usuarioModel = Usuario::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($usuario);

        $data = $request->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:120'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'cliente_id' => ['nullable', 'integer', 'exists:clientes,id'],
            'sucursal_id' => ['required', 'integer', 'exists:sucursales,id'],
        ]);

        $clienteId = $isSuperAdmin
            ? (int) ($data['cliente_id'] ?? $usuarioModel->cliente_id)
            : $tenantClienteId;

        $branch = Sucursal::query()
            ->where('id', (int) $data['sucursal_id'])
            ->where('cliente_id', $clienteId)
            ->first();

        if (! $branch) {
            return back()->withErrors([
                'sucursal_id' => 'Sucursal invalida para el cliente seleccionado.',
            ])->withInput();
        }

        $duplicateUsername = Usuario::query()
            ->where('cliente_id', $clienteId)
            ->where('username', $data['username'])
            ->where('id', '!=', $usuarioModel->id)
            ->exists();

        if ($duplicateUsername) {
            return back()->withErrors([
                'username' => 'Ese username ya existe para el cliente seleccionado.',
            ])->withInput();
        }

        DB::transaction(function () use ($data, $clienteId, $usuarioModel, $branch): void {
            $payload = [
                'cliente_id' => $clienteId,
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'telefono' => $data['telefono'] ?? null,
            ];

            if (! empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
            }

            $usuarioModel->update($payload);

            DB::table('usuario_sucursales')
                ->where('usuario_id', $usuarioModel->id)
                ->delete();

            DB::table('usuario_sucursales')->insert([
                'usuario_id' => $usuarioModel->id,
                'sucursal_id' => $branch->id,
            ]);
        });

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleUsuarioActivo(int $usuario)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $authUser = Auth::user();
        $isSuperAdmin = $authUser instanceof Usuario && $authUser->isSuperAdmin();

        $usuarioModel = Usuario::query()
            ->when(! $isSuperAdmin, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail($usuario);

        if ($authUser instanceof Usuario && $usuarioModel->id === $authUser->id && $usuarioModel->activo) {
            return back()->withErrors([
                'usuario' => 'No puedes desactivar tu propio usuario.',
            ]);
        }

        $usuarioModel->activo = ! $usuarioModel->activo;
        $usuarioModel->save();

        return back()->with('success', 'Estado del usuario actualizado correctamente.');
    }

    public function assignUsuarioCliente(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');
        $user = Auth::user();
        $canAssignUserClient = $user instanceof Usuario && $user->hasAnyPermission(['seguridad.administrar', 'seguridad.usuarios.asignar_cliente']);

        $data = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'sucursal_id' => ['required', 'integer', 'exists:sucursales,id'],
        ]);

        $usuario = Usuario::query()
            ->when(! $canAssignUserClient, fn ($query) => $query->where('cliente_id', $tenantClienteId))
            ->findOrFail((int) $data['usuario_id']);

        $clienteDestinoId = (int) $data['cliente_id'];

        if (! $canAssignUserClient && $clienteDestinoId !== $tenantClienteId) {
            return back()->withErrors([
                'cliente_id' => 'No tienes permisos para asignar usuarios a otro cliente.',
            ])->withInput();
        }

        $sucursalDestino = Sucursal::query()
            ->where('id', (int) $data['sucursal_id'])
            ->where('cliente_id', $clienteDestinoId)
            ->where('estado', 'activa')
            ->first();

        if (! $sucursalDestino) {
            return back()->withErrors([
                'sucursal_id' => 'La sucursal destino no pertenece al cliente seleccionado.',
            ])->withInput();
        }

        $usernameOcupado = Usuario::query()
            ->where('cliente_id', $clienteDestinoId)
            ->where('username', $usuario->username)
            ->where('id', '!=', $usuario->id)
            ->exists();

        if ($usernameOcupado) {
            return back()->withErrors([
                'usuario_id' => 'No se puede mover el usuario porque su username ya existe en el cliente destino.',
            ])->withInput();
        }

        DB::transaction(function () use ($usuario, $clienteDestinoId, $sucursalDestino): void {
            $usuario->update(['cliente_id' => $clienteDestinoId]);

            DB::table('usuario_sucursales')
                ->where('usuario_id', $usuario->id)
                ->delete();

            DB::table('usuario_sucursales')->insert([
                'usuario_id' => $usuario->id,
                'sucursal_id' => $sucursalDestino->id,
            ]);
        });

        return back()->with('success', 'Usuario reasignado al cliente y sucursal correctamente.');
    }

    public function storeConfiguracion(Request $request)
    {
        $tenantClienteId = (int) session('tenant.cliente_id');

        $data = $request->validate([
            'zona_horaria' => ['required', 'string', 'timezone'],
        ]);

        ConfiguracionCliente::query()->updateOrCreate(
            ['cliente_id' => $tenantClienteId],
            ['zona_horaria' => $data['zona_horaria']]
        );

        config(['app.timezone' => $data['zona_horaria']]);
        date_default_timezone_set($data['zona_horaria']);

        return back()->with('success', 'Zona horaria actualizada a '.$data['zona_horaria'].' correctamente.');
    }
}
