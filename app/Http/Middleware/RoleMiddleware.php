<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Si l'utilisateur n'est pas connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Vérifie si l'utilisateur possède l'un des rôles autorisés
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Sinon, accès interdit
        abort(403, "Accès non autorisé. Vous n'avez pas le rôle requis.");
    }
}
