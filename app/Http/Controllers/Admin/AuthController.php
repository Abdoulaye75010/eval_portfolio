<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        // Si déjà connecté en admin, on redirige vers le tableau de bord
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.projects.index');
        }

        return view('admin.login');
    }

    /**
     * Traite la soumission du formulaire de connexion.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Vérifie que l'utilisateur est bien un administrateur
            if (! Auth::user()->is_admin) {
                Auth::logout();
                return back()->withErrors([
                    'email' => __('admin.not_admin'),
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('admin.projects.index');
        }

        return back()->withErrors([
            'email' => __('admin.invalid_credentials'),
        ])->onlyInput('email');
    }

    /**
     * Déconnecte l'administrateur.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
