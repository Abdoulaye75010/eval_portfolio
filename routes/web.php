<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// =============================================================================
// Routes publiques
// =============================================================================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

// Formulaire de contact (POST JSON)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Changement de langue (fr/en)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// =============================================================================
// Routes d'administration  (/admin/...)
// =============================================================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Connexion / Déconnexion (accessibles sans être connecté)
    Route::get('/login', [Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [Admin\AuthController::class, 'logout'])
         ->name('logout')
         ->middleware('auth');

    // Routes protégées : il faut être connecté ET administrateur
    Route::middleware('admin')->group(function () {
        Route::resource('projects', Admin\ProjectController::class);

        // Profil de l'administrateur
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

});
