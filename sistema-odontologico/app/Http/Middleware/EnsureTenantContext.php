<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('seguridad.login.form');
        }

        $tenantClienteId = (int) session('tenant.cliente_id');
        $tenantSucursalId = (int) session('tenant.sucursal_id');

        if (! $tenantClienteId || ! $tenantSucursalId) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('seguridad.login.form')->withErrors([
                'auth' => 'No se encontro el contexto de cliente/sucursal en la sesion.',
            ]);
        }

        if ((int) $user->cliente_id !== $tenantClienteId) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('seguridad.login.form')->withErrors([
                'auth' => 'El usuario no coincide con el cliente de la sesion.',
            ]);
        }

        $belongsToBranch = DB::table('usuario_sucursales')
            ->where('usuario_id', $user->id)
            ->where('sucursal_id', $tenantSucursalId)
            ->exists();

        if (! $belongsToBranch) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('seguridad.login.form')->withErrors([
                'auth' => 'El usuario no tiene acceso a la sucursal seleccionada.',
            ]);
        }

        // Aplicar zona horaria del tenant si esta configurada
        $zonaHoraria = DB::table('configuraciones_cliente')
            ->where('cliente_id', $tenantClienteId)
            ->value('zona_horaria');

        if ($zonaHoraria) {
            config(['app.timezone' => $zonaHoraria]);
            date_default_timezone_set($zonaHoraria);
        }

        return $next($request);
    }
}
