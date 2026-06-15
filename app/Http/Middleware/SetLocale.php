<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique la locale (fr/en) enregistrée en session sur chaque requête.
 * Par défaut, la langue de l'application (config/app.php > locale) est utilisée.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Langues supportées par l'application
        $supportedLocales = ['fr', 'en'];

        // On récupère la locale depuis la session, sinon on prend celle par défaut
        $locale = session('locale', config('app.locale'));

        // Sécurité : on s'assure que la locale est bien supportée
        if (! in_array($locale, $supportedLocales)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
