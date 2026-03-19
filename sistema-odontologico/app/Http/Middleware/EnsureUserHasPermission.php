<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if (empty($permissions)) {
            return $next($request);
        }

        foreach ($permissions as $slug) {
            if ($user->hasPermission($slug)) {
                return $next($request);
            }
        }

        abort(403, 'No tienes permisos para acceder a esta funcionalidad.');
    }
}
