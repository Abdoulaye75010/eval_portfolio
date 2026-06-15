@extends('layouts.app')

@section('title', __('app.all_projects_title') . ' — ' . __('app.hero_name'))

@section('content')

    <div class="projects-page section">
        <div class="container">

            {{-- En-tête --}}
            <div class="projects-page__header reveal">
                <h1 class="section__title">{{ __('app.all_projects_title') }}</h1>
                <p class="projects-page__count">
                    {{ $projects->count() }}
                    {{ $projects->count() > 1 ? 'projets' : 'projet' }}
                </p>
            </div>

            @if ($projects->isEmpty())
                <div class="projects-page__empty">
                    <div class="projects-page__empty-icon" aria-hidden="true">📂</div>
                    <p>{{ __('app.all_projects_empty') }}</p>
                </div>
            @else
                <div class="projects__grid">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            @endif

        </div>
    </div>

@endsection
