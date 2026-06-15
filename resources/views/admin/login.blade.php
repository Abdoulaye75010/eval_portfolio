<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('admin.login_title') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">

        {{-- Logo / Titre --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-slate-900 text-white text-2xl mb-4">
                ⚙
            </div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ __('admin.login_title') }}
            </h1>
        </div>

        {{-- Carte formulaire --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">

            {{-- Erreurs de validation --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
                    <ul class="text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="mb-5">
                    <label for="email" class="form-label">
                        {{ __('admin.login_email') }}
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           autocomplete="email"
                           autofocus
                           class="form-input @error('email') border-red-400 focus:ring-red-400 @enderror"
                           placeholder="admin@exemple.com">
                </div>

                {{-- Mot de passe --}}
                <div class="mb-5">
                    <label for="password" class="form-label">
                        {{ __('admin.login_password') }}
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="current-password"
                           class="form-input @error('password') border-red-400 focus:ring-red-400 @enderror">
                </div>

                {{-- Se souvenir de moi --}}
                <div class="flex items-center mb-6">
                    <input type="checkbox"
                           id="remember"
                           name="remember"
                           class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                    <label for="remember" class="ml-2 text-sm text-slate-600">
                        {{ __('admin.login_remember') }}
                    </label>
                </div>

                {{-- Bouton --}}
                <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                    {{ __('admin.login_submit') }}
                </button>

            </form>
        </div>

        {{-- Lien retour site --}}
        <div class="text-center mt-6">
            <a href="{{ route('home') }}"
               class="text-sm text-slate-500 hover:text-slate-700 transition-colors">
                ← Retour au site
            </a>
        </div>

    </div>

</body>
</html>
