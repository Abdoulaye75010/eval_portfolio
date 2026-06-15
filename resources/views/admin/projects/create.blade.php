@extends('layouts.admin')

@section('title', __('admin.new_project'))

@section('content')

    {{-- En-tête --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.projects.index') }}"
           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.new_project') }}</h1>
    </div>

    {{-- Formulaire --}}
    <form method="POST"
          action="{{ route('admin.projects.store') }}"
          enctype="multipart/form-data">
        @csrf

        @include('admin.projects._form', ['project' => null])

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
