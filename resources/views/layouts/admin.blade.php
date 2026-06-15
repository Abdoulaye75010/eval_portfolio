<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('admin.dashboard')) — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    {{-- ===== Barre de navigation admin ===== --}}
    <header class="bg-slate-900 shadow-md">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.projects.index') }}"
                       class="text-white font-bold text-lg hover:text-blue-400 transition-colors">
                        ⚙ Admin
                    </a>

                    {{-- Liens de navigation admin --}}
                    <a href="{{ route('admin.projects.index') }}"
                       class="text-slate-300 hover:text-white text-sm font-medium transition-colors
                              {{ request()->routeIs('admin.projects.*') ? 'text-white' : '' }}">
                        {{ __('admin.projects') }}
                    </a>
                </div>

                {{-- Droite : nom utilisateur + déconnexion --}}
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.profile.edit') }}"
                       class="text-slate-300 hover:text-white text-sm transition-colors
                              {{ request()->routeIs('admin.profile.*') ? 'text-white' : '' }}"
                       title="{{ __('admin.profile_title') }}">
                        {{ auth()->user()->name }}
                    </a>

                    {{-- Lien vers le site public --}}
                    <a href="{{ route('home') }}"
                       target="_blank"
                       class="text-slate-400 hover:text-slate-200 text-sm transition-colors">
                        ↗ {{ __('app.nav_home') }}
                    </a>

                    {{-- Formulaire de déconnexion --}}
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm text-slate-400 hover:text-red-400 transition-colors">
                            {{ __('admin.logout') }}
                        </button>
                    </form>
                </div>

            </div>
        </nav>
    </header>

    {{-- ===== Contenu principal ===== --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Message de succès --}}
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Erreurs de validation --}}
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                <div class="flex items-center gap-2 mb-2 font-semibold">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ __('admin.validation_errors_title') }}
                </div>
                <ul class="list-disc list-inside space-y-1 text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
