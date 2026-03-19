<?php

namespace App\Modulos\Seguridad\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Usuario;
use App\Modulos\Sucursales\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SetupInicialController extends Controller
{
    public function show()
    {
        if (Usuario::query()->exists()) {
            return redirect()->route('seguridad.login.form');
        }

        return view('seguridad.setup_inicial');
    }

    public function store(Request $request)
    {
        if (Usuario::query()->exists()) {
            return redirect()->route('seguridad.login.form');
        }

        $data = $request->validate([
            'cliente_codigo' => ['required', 'string', 'max:30', 'unique:clientes,codigo'],
            'cliente_nombre' => ['required', 'string', 'max:150'],
            'cliente_email' => ['nullable', 'email', 'max:120'],
            'sucursal_codigo' => ['required', 'string', 'max:30'],
            'sucursal_nombre' => ['required', 'string', 'max:150'],
            'usuario_nombres' => ['required', 'string', 'max:100'],
            'usuario_apellidos' => ['required', 'string', 'max:100'],
            'usuario_username' => ['required', 'string', 'max:60'],
            'usuario_email' => ['nullable', 'email', 'max:120'],
            'usuario_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        DB::transaction(function () use ($data): void {
            $cliente = Cliente::query()->create([
                'codigo' => $data['cliente_codigo'],
                'nombre_comercial' => $data['cliente_nombre'],
                'email' => $data['cliente_email'] ?? null,
                'estado' => 'activo',
            ]);

            $sucursal = Sucursal::query()->create([
                'cliente_id' => $cliente->id,
                'codigo' => $data['sucursal_codigo'],
                'nombre' => $data['sucursal_nombre'],
                'estado' => 'activa',
            ]);

            $usuario = Usuario::query()->create([
                'cliente_id' => $cliente->id,
                'nombres' => $data['usuario_nombres'],
                'apellidos' => $data['usuario_apellidos'],
                'username' => $data['usuario_username'],
                'email' => $data['usuario_email'] ?? null,
                'password' => Hash::make($data['usuario_password']),
                'activo' => 1,
            ]);

            DB::table('usuario_sucursales')->insert([
                'usuario_id' => $usuario->id,
                'sucursal_id' => $sucursal->id,
            ]);
        });

        return redirect()->route('seguridad.login.form')->with('success', 'Setup inicial completado. Ya puedes iniciar sesion.');
    }
}
