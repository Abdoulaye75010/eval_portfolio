<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                  ->constrained()
                  ->cascadeOnDelete(); // Supprime les traductions si le projet est supprimé
            $table->string('locale', 5);             // 'fr' ou 'en'
            $table->string('title');                 // Titre traduit
            $table->string('short_description');     // Courte description (pour les cards)
            $table->text('description');             // Description longue (page détail)
            $table->timestamps();

            // Un projet ne peut avoir qu'une seule traduction par langue
            $table->unique(['project_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_translations');
    }
};
