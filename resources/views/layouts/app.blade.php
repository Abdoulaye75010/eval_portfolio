<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', __('app.hero_description'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.hero_name') . ' — Développeur Web')</title>

    {{-- Google Fonts : Inter (texte) + Fira Code (mono) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    {{-- CSS du portfolio (styles de l'ancien site) --}}
    @vite(['resources/css/portfolio.css', 'resources/js/app.js'])

    {{-- Script inline : applique le thème AVANT le rendu pour éviter le flash --}}
    <script>
        (function () {
            var saved = localStorage.getItem('theme');
            var preferred = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', saved || preferred);
        })();
    </script>
</head>
<body>

    {{-- ===== HEADER / NAVIGATION ===== --}}
    <header class="header" id="header">
        <nav class="nav container">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="nav__logo">
                {{ __('app.hero_initials') }}<span class="accent">.</span>
            </a>

            {{-- Liens de navigation --}}
            <ul class="nav__list" id="nav-list">
                <li><a href="{{ route('home') }}#about"   class="nav__link">{{ __('app.nav_about') }}</a></li>
                <li><a href="{{ route('home') }}#skills"  class="nav__link">{{ __('app.nav_skills') }}</a></li>
                <li><a href="{{ route('projects.index') }}" class="nav__link">{{ __('app.nav_projects') }}</a></li>
                <li><a href="{{ route('home') }}#contact" class="nav__link">{{ __('app.nav_contact') }}</a></li>
            </ul>

            {{-- Contrôles à droite (sélecteur de langue + thème + hamburger) --}}
            <div style="display:flex;align-items:center;gap:0.75rem;">

                {{-- Sélecteur de langue FR | EN --}}
                <div class="nav__lang" aria-label="Changer de langue">
                    <a href="{{ route('lang.switch', 'fr') }}"
                       class="nav__lang-btn {{ app()->getLocale() === 'fr' ? 'nav__lang-btn--active' : '' }}"
                       aria-label="Français">{{ __('app.lang_fr') }}</a>
                    <span class="nav__lang-sep">|</span>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="nav__lang-btn {{ app()->getLocale() === 'en' ? 'nav__lang-btn--active' : '' }}"
                       aria-label="English">{{ __('app.lang_en') }}</a>
                </div>

                {{-- Bouton thème clair / sombre --}}
                <button class="nav__theme-toggle" id="theme-toggle" aria-label="{{ __('app.theme_light') }}">
                    {{-- Icône soleil (visible en thème sombre) --}}
                    <svg class="theme-toggle__icon theme-toggle__sun" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         width="18" height="18" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1" x2="12" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1" y1="12" x2="3" y2="12"/>
                        <line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                    {{-- Icône lune (visible en thème clair) --}}
                    <svg class="theme-toggle__icon theme-toggle__moon" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         width="18" height="18" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                </button>

                {{-- Bouton hamburger (mobile) --}}
                <button class="nav__hamburger" id="hamburger"
                        aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-list">
                    <span class="hamburger__bar"></span>
                    <span class="hamburger__bar"></span>
                    <span class="hamburger__bar"></span>
                </button>

            </div>
        </nav>
    </header>

    {{-- ===== CONTENU PRINCIPAL ===== --}}
    <main>
        @yield('content')
    </main>

    {{-- ===== PIED DE PAGE ===== --}}
    <footer class="footer">
        <div class="container">
            <p class="footer__text">
                {!! __('app.footer_made_by') !!} &mdash; &copy; {{ date('Y') }}
            </p>
            <p class="footer__sub">{{ __('app.footer_built') }}</p>
        </div>
    </footer>

    {{-- Variables PHP injectées pour le JavaScript --}}
    <script>
        window.i18n = {
            typedPhrases        : @json(__('app.hero_typed_phrases')),
            themeLight          : '{{ __('app.theme_light') }}',
            themeDark           : '{{ __('app.theme_dark') }}',
            validateNameRequired : '{{ __('app.validate_name_required') }}',
            validateNameMin      : '{{ __('app.validate_name_min') }}',
            validateEmailRequired: '{{ __('app.validate_email_required') }}',
            validateEmailInvalid : '{{ __('app.validate_email_invalid') }}',
            validateMsgRequired  : '{{ __('app.validate_msg_required') }}',
            validateMsgMin       : '{{ __('app.validate_msg_min') }}',
            contactSuccess       : '{{ __('app.contact_success') }}',
            contactError         : '{{ __('app.contact_error') }}',
        };
    </script>

</body>
</html>
