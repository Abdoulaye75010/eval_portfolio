<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valide les données du formulaire de création/édition d'un projet.
 * Utilisé à la fois pour store() et update() du Admin\ProjectController.
 */
class ProjectRequest extends FormRequest
{
    /**
     * Seuls les admins authentifiés peuvent soumettre ce formulaire.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            // Traductions françaises (obligatoires)
            'translations.fr.title'             => ['required', 'string', 'max:255'],
            'translations.fr.short_description' => ['required', 'string', 'max:160'],
            'translations.fr.description'       => ['required', 'string'],

            // Traductions anglaises (obligatoires)
            'translations.en.title'             => ['required', 'string', 'max:255'],
            'translations.en.short_description' => ['required', 'string', 'max:160'],
            'translations.en.description'       => ['required', 'string'],

            // Champs optionnels
            'image'        => ['nullable', 'image', 'max:2048'], // 2 Mo max
            'github_url'   => ['nullable', 'url', 'max:255'],
            'demo_url'     => ['nullable', 'url', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'order'        => ['nullable', 'integer', 'min:0', 'max:9999'],

            // Booléens (les checkboxes non cochées ne sont pas envoyées → nullable)
            'is_featured'  => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'translations.fr.title.required'             => 'Le titre en français est obligatoire.',
            'translations.fr.short_description.required' => 'La courte description en français est obligatoire.',
            'translations.fr.description.required'       => 'La description en français est obligatoire.',
            'translations.en.title.required'             => 'The English title is required.',
            'translations.en.short_description.required' => 'The English short description is required.',
            'translations.en.description.required'       => 'The English description is required.',
            'image.image'  => "Le fichier doit être une image (jpg, png, gif, webp…).",
            'image.max'    => "L'image ne doit pas dépasser 2 Mo.",
            'github_url.url' => "L'URL GitHub n'est pas valide.",
            'demo_url.url'   => "L'URL de démo n'est pas valide.",
        ];
    }
}
