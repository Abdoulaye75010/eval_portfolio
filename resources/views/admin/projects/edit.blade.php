@extends('layouts.admin')

@section('title', __('admin.edit_project') . ' : ' . $project->title())

@section('content')

    {{-- En-tête --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.projects.index') }}"
           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.edit_project') }}</h1>
            <p class="text-slate-500 text-sm font-mono">/projects/{{ $project->slug }}</p>
        </div>
    </div>

    {{-- Formulaire --}}
    <form method="POST"
          action="{{ route('admin.projects.update', $project) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.projects._form', ['project' => $project])

        {{-- Boutons d'action --}}
        <div class="flex items-center gap-3 justify-end">
            <a href="{{ route('admin.projects.index') }}" class="btn-secondary">
                {{ __('admin.form_cancel') }}
            </a>
            <button type="submit" class="btn-primary">
                {{ __('admin.form_save') }}
            </button>
        </div>

    </form>

@endsection
