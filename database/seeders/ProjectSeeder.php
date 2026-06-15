<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Insère des projets d'exemple pour tester le portfolio.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'slug'         => 'portfolio-laravel',
                'github_url'   => 'https://github.com',
                'demo_url'     => 'https://exemple.com',
                'technologies' => ['Laravel', 'Tailwind CSS', 'MySQL'],
                'is_featured'  => true,
                'is_published' => true,
                'order'        => 1,
                'translations' => [
                    'fr' => [
                        'title'             => 'Portfolio Laravel',
                        'short_description' => 'Un portfolio moderne développé avec Laravel 13 et Tailwind CSS.',
                        'description'       => "Ce projet est un portfolio professionnel pour développeur web.\n\nIl intègre :\n- Une gestion multilingue (FR/EN)\n- Une interface d'administration sécurisée\n- Un système de projets avec mise en avant\n\nDéveloppé avec Laravel 13 et Tailwind CSS v4.",
                    ],
                    'en' => [
                        'title'             => 'Laravel Portfolio',
                        'short_description' => 'A modern portfolio built with Laravel 13 and Tailwind CSS.',
                        'description'       => "This project is a professional portfolio for web developers.\n\nFeatures include:\n- Multilingual support (FR/EN)\n- Secure admin interface\n- Project showcase with featured selection\n\nBuilt with Laravel 13 and Tailwind CSS v4.",
                    ],
                ],
            ],
            [
                'slug'         => 'application-e-commerce',
                'github_url'   => 'https://github.com',
                'demo_url'     => null,
                'technologies' => ['PHP', 'MySQL', 'Bootstrap'],
                'is_featured'  => true,
                'is_published' => true,
                'order'        => 2,
                'translations' => [
                    'fr' => [
                        'title'             => 'Application E-commerce',
                        'short_description' => 'Boutique en ligne avec gestion des commandes et des paiements.',
                        'description'       => "Application e-commerce complète avec :\n- Catalogue produits\n- Panier d'achat\n- Gestion des commandes\n- Interface d'administration",
                    ],
                    'en' => [
                        'title'             => 'E-commerce Application',
                        'short_description' => 'Online shop with order and payment management.',
                        'description'       => "Full-featured e-commerce application including:\n- Product catalog\n- Shopping cart\n- Order management\n- Admin dashboard",
                    ],
                ],
            ],
            [
                'slug'         => 'api-rest-nodejs',
                'github_url'   => 'https://github.com',
                'demo_url'     => null,
                'technologies' => ['Node.js', 'Express', 'MongoDB'],
                'is_featured'  => false,
                'is_published' => true,
                'order'        => 3,
                'translations' => [
                    'fr' => [
                        'title'             => 'API REST Node.js',
                        'short_description' => 'API RESTful sécurisée avec authentification JWT.',
                        'description'       => "API REST développée avec Node.js et Express.\n\nFonctionnalités :\n- Authentification JWT\n- CRUD complet\n- Documentation Swagger\n- Tests unitaires",
                    ],
                    'en' => [
                        'title'             => 'Node.js REST API',
                        'short_description' => 'Secure RESTful API with JWT authentication.',
                        'description'       => "REST API built with Node.js and Express.\n\nFeatures:\n- JWT authentication\n- Full CRUD operations\n- Swagger documentation\n- Unit tests",
                    ],
                ],
            ],
        ];

        foreach ($projects as $data) {
            $translations = $data['translations'];
            unset($data['translations']);

            $project = Project::firstOrCreate(['slug' => $data['slug']], $data);

            foreach ($translations as $locale => $translation) {
                $project->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translation
                );
            }
        }

        $this->command->info('✓ ' . count($projects) . ' projets d\'exemple créés.');
    }
}
