<?php

namespace App\Providers;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Configuracion\Models\ConfiguracionCliente;
use App\Modulos\Sucursales\Models\Sucursal;
use App\Support\TenantTheme;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $tenant = session('tenant');
            $clienteId = ! empty($tenant['cliente_id']) ? (int) $tenant['cliente_id'] : 0;
            $configuracion = $clienteId > 0
                ? ConfiguracionCliente::query()->where('cliente_id', $clienteId)->first()
                : null;

            $cliente = $clienteId > 0 ? Cliente::query()->find($clienteId) : null;
            $theme = TenantTheme::resolve($configuracion);
            $logoUrl = null;

            if ($cliente?->logo_path && Storage::disk('public')->exists($cliente->logo_path)) {
                $logoUrl = asset('storage/'.$cliente->logo_path);
            }

            $view->with('tenantContext', [
                'cliente' => $cliente,
                'sucursal' => ! empty($tenant['sucursal_id']) ? Sucursal::query()->find($tenant['sucursal_id']) : null,
                'logo_url' => $logoUrl,
            ]);

            $view->with('tenantTheme', $theme);
            $view->with('tenantSystemConfig', $configuracion);
        });
    }
}
