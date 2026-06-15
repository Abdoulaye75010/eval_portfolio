{{--
    Composant : carte projet (style de l'ancien site)
    Utilisation : <x-project-card :project="$project" />

    Comportement :
    - Avec image  → bannière photo pleine largeur en haut (zoom au survol)
    - Sans image  → icône générique dans l'en-tête (style original)
--}}
@props(['project'])

<article class="project-card reveal">

    {{-- ===== Bannière image (si une image est disponible) ===== --}}
    @if ($project->image)
        <a href="{{ route('projects.show', $project->slug) }}"
           class="project-card__image"
           tabindex="-1"
           aria-hidden="true">
            <img src="{{ asset('storage/' . $project->image) }}"
                 alt="{{ $project->title() }}">
        </a>
    @endif

    {{-- ===== En-tête : icône (si pas d'image) + liens ===== --}}
    <div class="project-card__header">

        @if (! $project->image)
            {{-- Icône générique uniquement quand il n'y a pas d'image --}}
            <span class="project-card__icon" aria-hidden="true">💻</span>
        @else
            {{-- Espace vide pour conserver l'alignement des liens à droite --}}
            <span></span>
        @endif

        <div class="project-card__links">
            @if ($project->github_url)
                <a href="{{ $project->github_url }}"
                   class="project-card__link"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ __('app.project_github') }} — {{ $project->title() }}"
                   title="GitHub">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                    </svg>
                </a>
            @endif

            @if ($project->demo_url)
                <a href="{{ $project->demo_url }}"
                   class="project-card__link"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ __('app.project_demo') }} — {{ $project->title() }}"
                   title="Démo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                </a>
            @endif

            {{-- Lien vers la page détail --}}
            <a href="{{ route('projects.show', $project->slug) }}"
               class="project-card__link"
               aria-label="Voir les détails de {{ $project->title() }}"
               title="Détails">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- ===== Titre ===== --}}
    <h3 class="project-card__title">
        <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title() }}</a>
    </h3>

    {{-- ===== Description courte ===== --}}
    <p class="project-card__description">{{ $project->shortDescription() }}</p>

    {{-- ===== Tags technologies ===== --}}
    @if ($project->technologies)
        <ul class="project-card__tags" aria-label="{{ __('app.project_tech') }}">
            @foreach ($project->technologies as $tech)
                <li class="tag">{{ $tech }}</li>
            @endforeach
        </ul>
    @endif

</article>
