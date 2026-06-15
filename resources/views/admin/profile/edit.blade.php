@extends('layouts.admin')

@section('title', __('admin.profile_title'))

@section('content')

    <div class="max-w-2xl">

        {{-- En-tête --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.profile_title') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ __('admin.profile_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" novalidate>
            @csrf
            @method('PUT')

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm divide-y divide-slate-100">

                {{-- ===== Informations générales ===== --}}
                <div class="p-6 space-y-5">
                    <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">
                        {{ __('admin.profile_section_info') }}
                    </h2>

                    {{-- Nom --}}
                    <div>
                        <label for="name" class="form-label">
                            {{ __('admin.profile_name') }}
                            <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            required
                            autocomplete="name"
                            class="form-input @error('name') border-red-400 @enderror"
                        >
                        @error('name')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="form-label">
                            {{ __('admin.profile_email') }}
                            <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            required
                            autocomplete="email"
                            class="form-input @error('email') border-red-400 @enderror"
                        >
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- ===== Nouveau mot de passe (optionnel) ===== --}}
                <div class="p-6 space-y-5">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">
                            {{ __('admin.profile_section_password') }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">{{ __('admin.profile_password_hint') }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ __('admin.profile_password_requirements') }}</p>
                    </div>

                    {{-- Nouveau mot de passe --}}
                    <div>
                        <label for="password" class="form-label">
                            {{ __('admin.profile_password') }}
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="new-password"
                            class="form-input @error('password') border-red-400 @enderror"
                        >
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirmation --}}
                    <div>
                        <label for="password_confirmation" class="form-label">
                            {{ __('admin.profile_password_confirm') }}
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            autocomplete="new-password"
                            class="form-input"
                        >
                    </div>
                </div>

                {{-- ===== Confirmation de l'identité ===== --}}
                <div class="p-6 space-y-5">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">
                            {{ __('admin.profile_section_confirm') }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">{{ __('admin.profile_confirm_hint') }}</p>
                    </div>

                    <div>
                        <label for="current_password" class="form-label">
                            {{ __('admin.profile_current_password') }}
                            <span class="text-red-500 ml-0.5">*</span>
                        </label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            autocomplete="current-password"
                            required
                            class="form-input @error('current_password') border-red-400 @enderror"
                        >
                        @error('current_password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- ===== Actions ===== --}}
                <div class="px-6 py-4 bg-slate-50 rounded-b-xl flex items-center gap-3">
                    <button type="submit" class="btn-primary">
                        {{ __('admin.form_save') }}
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn-secondary">
                        {{ __('admin.form_cancel') }}
                    </a>
                </div>

            </div>
        </form>

    </div>

@endsection
