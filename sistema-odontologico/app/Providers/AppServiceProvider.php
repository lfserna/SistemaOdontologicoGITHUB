<?php

namespace App\Providers;

use App\Modulos\Seguridad\Models\Usuario;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::if('permiso', function (string $slug): bool {
            $user = Auth::user();
            return $user instanceof Usuario && $user->hasPermission($slug);
        });

        Blade::if('algunoPermiso', function (array $slugs): bool {
            $user = Auth::user();
            return $user instanceof Usuario && $user->hasAnyPermission($slugs);
        });
    }
}
