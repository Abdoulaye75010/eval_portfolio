<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Change la langue de l'interface et redirige vers la page précédente.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $supportedLocales = ['fr', 'en'];

        if (in_array($locale, $supportedLocales)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
