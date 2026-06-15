<?php

namespace App\Http\Controllers;

use App\Models\Project;

class HomeController extends Controller
{
    /**
     * Page d'accueil : affiche uniquement les projets mis en avant.
     */
    public function index()
    {
        $projects = Project::with('translations')
            ->published()
            ->featured()
            ->ordered()
            ->get();

        return view('home', compact('projects'));
    }
}
