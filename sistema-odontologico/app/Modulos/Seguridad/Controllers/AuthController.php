<?php

namespace App\Modulos\Seguridad\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }

        return view('seguridad.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'activo' => 1,
        ], (bool) $request->boolean('remember'))) {
            return back()->withErrors([
                'username' => 'Credenciales invalidas.',
            ])->withInput($request->except('password'));
        }

        /** @var Usuario $usuario */
        $usuario = Auth::user();

        $cliente = Cliente::query()
            ->where('id', $usuario->cliente_id)
            ->where('estado', 'activo')
            ->first();

        if (! $cliente) {
            Auth::logout();
            return back()->withErrors([
                'username' => 'El cliente del usuario no se encuentra activo.',
            ])->withInput($request->except('password'));
        }

        $sucursal = $usuario->sucursales()
            ->where('cliente_id', $cliente->id)
            ->where('estado', 'activa')
            ->orderBy('nombre')
            ->first();

        if (! $sucursal) {
            Auth::logout();
            return back()->withErrors([
                'username' => 'El usuario no tiene sucursales activas asignadas.',
            ])->withInput($request->except('password'));
        }

        $request->session()->regenerate();

        $request->session()->put('tenant', [
            'cliente_id' => $cliente->id,
            'cliente_codigo' => $cliente->codigo,
            'cliente_nombre' => $cliente->nombre_comercial,
            'sucursal_id' => $sucursal->id,
            'sucursal_codigo' => $sucursal->codigo,
            'sucursal_nombre' => $sucursal->nombre,
        ]);

        $usuario->forceFill([
            'ultimo_login_at' => now(),
        ])->save();

        return redirect()->route('dashboard.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('seguridad.login.form');
    }
}
