<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'slug',
        'image',
        'github_url',
        'demo_url',
        'technologies',
        'is_featured',
        'is_published',
        'order',
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_featured'  => 'boolean',
        'is_published' => 'boolean',
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    /**
     * Un projet possède plusieurs traductions (fr, en…).
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ProjectTranslation::class);
    }

    // -------------------------------------------------------------------------
    // Helpers de traduction
    // -------------------------------------------------------------------------

    /**
     * Retourne la traduction pour la locale courante.
     * Si elle n'existe pas, retourne la traduction par défaut (fr).
     */
    public function translation(?string $locale = null): ?ProjectTranslation
    {
        $locale ??= app()->getLocale();

        return $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', config('app.fallback_locale'));
    }

    /**
     * Raccourci pour obtenir le titre traduit.
     */
    public function title(?string $locale = null): string
    {
        return $this->translation($locale)?->title ?? '';
    }

    /**
     * Raccourci pour obtenir la courte description traduite.
     */
    public function shortDescription(?string $locale = null): string
    {
        return $this->translation($locale)?->short_description ?? '';
    }

    /**
     * Raccourci pour obtenir la description complète traduite.
     */
    public function description(?string $locale = null): string
    {
        return $this->translation($locale)?->description ?? '';
    }

    // -------------------------------------------------------------------------
    // Scopes (filtres réutilisables)
    // -------------------------------------------------------------------------

    /**
     * Filtre uniquement les projets publiés.
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Filtre uniquement les projets mis en avant.
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * Trie par ordre d'affichage, puis par date de création.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('order')->orderByDesc('created_at');
    }
}
