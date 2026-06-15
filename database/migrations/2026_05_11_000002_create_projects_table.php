<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();            // URL unique du projet
            $table->string('image')->nullable();         // Chemin vers l'image
            $table->string('github_url')->nullable();    // Lien GitHub
            $table->string('demo_url')->nullable();      // Lien démo
            $table->json('technologies')->nullable();    // Tableau de technologies ex: ["Laravel","Vue.js"]
            $table->boolean('is_featured')->default(false); // Affiché sur la page d'accueil
            $table->boolean('is_published')->default(true); // Visible publiquement
            $table->unsignedSmallInteger('order')->default(0); // Ordre d'affichage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
