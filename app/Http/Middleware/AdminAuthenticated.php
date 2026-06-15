<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Vérifie que l'utilisateur connecté a bien le droit d'accéder à l'administration.
 * L'utilisateur doit être authentifié ET avoir le flag is_admin = true.
 */
class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pas connecté → redirection vers la page de connexion
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        // Connecté mais pas administrateur → retour à l'accueil
        if (! auth()->user()->is_admin) {
            abort(403, __('admin.forbidden'));
        }

        return $next($request);
    }
}
