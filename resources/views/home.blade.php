@extends('layouts.app')

@section('title', __('app.hero_name') . ' — ' . __('app.hero_title_prefix'))

@section('content')

    {{-- ================================================================
         SECTION HERO
         ================================================================ --}}
    <section class="hero" id="hero">
        <div class="hero__bg-grid" aria-hidden="true"></div>
        <div class="hero__content container">
            <p class="hero__greeting fade-up">{{ __('app.hero_greeting') }}</p>
            <h1 class="hero__name fade-up">
                {{ explode(' ', __('app.hero_name'))[0] }}
                <span class="accent">{{ explode(' ', __('app.hero_name'))[1] ?? '' }}</span>
            </h1>
            <h2 class="hero__title fade-up">
                {{ __('app.hero_title_prefix') }}
                <span class="typed-text" id="typed-text"></span><span class="cursor" aria-hidden="true">|</span>
            </h2>
            <p class="hero__description fade-up">{{ __('app.hero_description') }}</p>
            <div class="hero__actions fade-up">
                <a href="#projects" class="btn btn--primary">{{ __('app.hero_cta_projects') }}</a>
                <a href="#contact"  class="btn btn--outline">{{ __('app.hero_cta_contact') }}</a>
            </div>
            <div class="hero__scroll-hint fade-up" aria-hidden="true"><span></span></div>
        </div>
    </section>

    {{-- ================================================================
         SECTION À PROPOS
         ================================================================ --}}
    <section class="about section" id="about">
        <div class="container">
            <h2 class="section__title reveal">{{ __('app.about_title') }}</h2>
            <div class="about__grid">

                {{-- Avatar avec blob animé --}}
                <div class="about__image-wrapper reveal">
                    <div class="about__image-placeholder" aria-hidden="true">
                        <span class="about__initials">{{ __('app.hero_initials') }}</span>
                    </div>
                    <div class="about__blob" aria-hidden="true"></div>
                </div>

                {{-- Texte et badges --}}
                <div class="about__content reveal">
                    <p class="about__text">{!! __('app.about_text_1') !!}</p>
                    <p class="about__text">{{ __('app.about_text_2') }}</p>
                    <p class="about__text">{{ __('app.about_text_3') }}</p>

                    <div class="about__badges">
                        <span class="badge">{{ __('app.about_badge_location') }}</span>
                        <span class="badge">{{ __('app.about_badge_available') }}</span>
                        <span class="badge">{{ __('app.about_badge_experience') }}</span>
                    </div>

                    <a href="#contact" class="btn btn--primary">{{ __('app.about_cta') }}</a>
                </div>

            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION COMPÉTENCES
         ================================================================ --}}
    <section class="skills section" id="skills">
        <div class="container">
            <h2 class="section__title reveal">{{ __('app.skills_title') }}</h2>
            <p class="section__subtitle reveal">{{ __('app.skills_subtitle') }}</p>

            <div class="skills__categories">

                {{-- Front-End --}}
                <div class="skills__category reveal">
                    <h3 class="skills__category-title">{{ __('app.skills_frontend') }}</h3>
                    <div class="skills__grid">
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">⚡</span>
                            <span class="skill-card__name">JavaScript</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="92"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">⌨</span>
                            <span class="skill-card__name">TypeScript</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="85"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🔄</span>
                            <span class="skill-card__name">React</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="90"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🌸</span>
                            <span class="skill-card__name">Vue.js</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="78"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🎨</span>
                            <span class="skill-card__name">CSS / Sass</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="88"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🔧</span>
                            <span class="skill-card__name">HTML5</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="95"></div></div>
                        </div>
                    </div>
                </div>

                {{-- Back-End --}}
                <div class="skills__category reveal">
                    <h3 class="skills__category-title">{{ __('app.skills_backend') }}</h3>
                    <div class="skills__grid">
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🌿</span>
                            <span class="skill-card__name">Node.js</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="88"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🐍</span>
                            <span class="skill-card__name">Python</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="80"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🚀</span>
                            <span class="skill-card__name">Express</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="85"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🐘</span>
                            <span class="skill-card__name">PostgreSQL</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="82"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🍃</span>
                            <span class="skill-card__name">MongoDB</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="75"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">💫</span>
                            <span class="skill-card__name">GraphQL</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="70"></div></div>
                        </div>
                    </div>
                </div>

                {{-- Outils & DevOps --}}
                <div class="skills__category reveal">
                    <h3 class="skills__category-title">{{ __('app.skills_tools') }}</h3>
                    <div class="skills__grid">
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🐳</span>
                            <span class="skill-card__name">Docker</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="78"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🌐</span>
                            <span class="skill-card__name">Git / GitHub</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="93"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">☁</span>
                            <span class="skill-card__name">AWS</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="68"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">⚙</span>
                            <span class="skill-card__name">CI/CD</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="74"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">🔨</span>
                            <span class="skill-card__name">Vite / Webpack</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="82"></div></div>
                        </div>
                        <div class="skill-card">
                            <span class="skill-card__icon" aria-hidden="true">📊</span>
                            <span class="skill-card__name">Tests (Jest)</span>
                            <div class="skill-card__bar"><div class="skill-card__fill" data-level="77"></div></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================================================================
         SECTION PROJETS (projets mis en avant depuis la BDD)
         ================================================================ --}}
    <section class="projects section" id="projects">
        <div class="container">
            <h2 class="section__title reveal">{{ __('app.projects_title') }}</h2>
            <p class="section__subtitle reveal">{{ __('app.projects_subtitle') }}</p>

            @if ($projects->isEmpty())
                <p style="color:var(--clr-text-muted);text-align:center;padding-block:var(--sp-12);">
                    {{ __('app.projects_empty') }}
                </p>
            @else
                <div class="projects__grid">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>

                <div style="text-align:center;margin-top:var(--sp-12);">
                    <a href="{{ route('projects.index') }}" class="btn btn--outline">
                        {{ __('app.projects_view_all') }}
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- ================================================================
         SECTION CONTACT
         ================================================================ --}}
    <section class="contact section" id="contact">
        <div class="container">
            <h2 class="section__title reveal">{{ __('app.contact_title') }}</h2>
            <p class="section__subtitle reveal">{{ __('app.contact_subtitle') }}</p>

            <div class="contact__grid">

                {{-- Informations de contact --}}
                <div class="contact__info reveal">
                    <p class="contact__text">{{ __('app.contact_text') }}</p>

                    <ul class="contact__details">
                        <li class="contact__detail">
                            <span class="contact__detail-icon" aria-hidden="true">📧</span>
                            <a href="mailto:{{ __('app.contact_email') }}">{{ __('app.contact_email') }}</a>
                        </li>
                        <li class="contact__detail">
                            <span class="contact__detail-icon" aria-hidden="true">📍</span>
                            <span>{{ __('app.contact_location') }}</span>
                        </li>
                        <li class="contact__detail">
                            <span class="contact__detail-icon" aria-hidden="true">📞</span>
                            <a href="tel:{{ str_replace(' ', '', __('app.contact_phone')) }}">{{ __('app.contact_phone') }}</a>
                        </li>
                    </ul>

                    <div class="contact__socials">
                        {{-- GitHub --}}
                        <a href="{{ __('app.contact_github') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22" aria-hidden="true">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                        </a>
                        {{-- LinkedIn --}}
                        <a href="{{ __('app.contact_linkedin') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22" aria-hidden="true">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        {{-- Twitter / X --}}
                        <a href="{{ __('app.contact_twitter') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22" aria-hidden="true">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Formulaire de contact --}}
                <form class="contact__form reveal"
                      id="contact-form"
                      action="{{ route('contact.store') }}"
                      method="POST"
                      novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="contact-name" class="form-label">
                            {{ __('app.form_name') }}
                            <span class="required" aria-hidden="true">{{ __('app.form_required') }}</span>
                        </label>
                        <input type="text"
                               id="contact-name"
                               name="name"
                               class="form-input"
                               placeholder="{{ __('app.form_name_placeholder') }}"
                               required
                               autocomplete="name">
                        <span class="form-error" id="name-error" role="alert"></span>
                    </div>

                    <div class="form-group">
                        <label for="contact-email" class="form-label">
                            {{ __('app.form_email') }}
                            <span class="required" aria-hidden="true">{{ __('app.form_required') }}</span>
                        </label>
                        <input type="email"
                               id="contact-email"
                               name="email"
                               class="form-input"
                               placeholder="{{ __('app.form_email_placeholder') }}"
                               required
                               autocomplete="email">
                        <span class="form-error" id="email-error" role="alert"></span>
                    </div>

                    <div class="form-group">
                        <label for="contact-subject" class="form-label">{{ __('app.form_subject') }}</label>
                        <input type="text"
                               id="contact-subject"
                               name="subject"
                               class="form-input"
                               placeholder="{{ __('app.form_subject_placeholder') }}"
                               autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="contact-message" class="form-label">
                            {{ __('app.form_message') }}
                            <span class="required" aria-hidden="true">{{ __('app.form_required') }}</span>
                        </label>
                        <textarea id="contact-message"
                                  name="message"
                                  class="form-input form-textarea"
                                  placeholder="{{ __('app.form_message_placeholder') }}"
                                  rows="5"
                                  required></textarea>
                        <span class="form-error" id="message-error" role="alert"></span>
                    </div>

                    <button type="submit" class="btn btn--primary btn--full" id="submit-btn">
                        <span class="btn__text">{{ __('app.form_submit') }}</span>
                        <span class="btn__spinner" aria-hidden="true"></span>
                    </button>

                    <div class="form-success" id="form-success" role="status" aria-live="polite"></div>

                </form>

            </div>
        </div>
    </section>

@endsection
