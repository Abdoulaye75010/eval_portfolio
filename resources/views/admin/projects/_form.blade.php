{{--
    Formulaire partagé : création et édition d'un projet
    Variables disponibles : $project (null pour création, objet pour édition)
--}}

{{-- ============================================================
     Traductions : français + anglais côte à côte
     ============================================================ --}}

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    {{-- Bloc Français --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
            <span class="text-lg">🇫🇷</span> {{ __('admin.form_lang_fr') }}
        </h2>

        {{-- Titre FR --}}
        <div class="mb-4">
            <label for="title_fr" class="form-label">{{ __('admin.form_title') }} *</label>
            <input type="text"
                   id="title_fr"
                   name="translations[fr][title]"
                   value="{{ old('translations.fr.title', $project?->translation('fr')?->title) }}"
                   required
                   class="form-input @error('translations.fr.title') border-red-400 @enderror"
                   placeholder="Mon super projet">
            @error('translations.fr.title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Courte description FR --}}
        <div class="mb-4">
            <label for="short_desc_fr" class="form-label">{{ __('admin.form_short_desc') }} *</label>
            <input type="text"
                   id="short_desc_fr"
                   name="translations[fr][short_description]"
                   value="{{ old('translations.fr.short_description', $project?->translation('fr')?->short_description) }}"
                   maxlength="160"
                   required
                   class="form-input @error('translations.fr.short_description') border-red-400 @enderror"
                   placeholder="Brève présentation du projet…">
            @error('translations.fr.short_description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description complète FR --}}
        <div>
            <label for="description_fr" class="form-label">{{ __('admin.form_description') }} *</label>
            <textarea id="description_fr"
                      name="translations[fr][description]"
                      rows="6"
                      required
                      class="form-input @error('translations.fr.description') border-red-400 @enderror"
                      placeholder="Description détaillée du projet…">{{ old('translations.fr.description', $project?->translation('fr')?->description) }}</textarea>
            @error('translations.fr.description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Bloc Anglais --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
            <span class="text-lg">🇬🇧</span> {{ __('admin.form_lang_en') }}
        </h2>

        {{-- Titre EN --}}
        <div class="mb-4">
            <label for="title_en" class="form-label">{{ __('admin.form_title') }} *</label>
            <input type="text"
                   id="title_en"
                   name="translations[en][title]"
                   value="{{ old('translations.en.title', $project?->translation('en')?->title) }}"
                   required
                   class="form-input @error('translations.en.title') border-red-400 @enderror"
                   placeholder="My awesome project">
            @error('translations.en.title')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Courte description EN --}}
        <div class="mb-4">
            <label for="short_desc_en" class="form-label">{{ __('admin.form_short_desc') }} *</label>
            <input type="text"
                   id="short_desc_en"
                   name="translations[en][short_description]"
                   value="{{ old('translations.en.short_description', $project?->translation('en')?->short_description) }}"
                   maxlength="160"
                   required
                   class="form-input @error('translations.en.short_description') border-red-400 @enderror"
                   placeholder="Brief project overview…">
            @error('translations.en.short_description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description complète EN --}}
        <div>
            <label for="description_en" class="form-label">{{ __('admin.form_description') }} *</label>
            <textarea id="description_en"
                      name="translations[en][description]"
                      rows="6"
                      required
                      class="form-input @error('translations.en.description') border-red-400 @enderror"
                      placeholder="Full project description…">{{ old('translations.en.description', $project?->translation('en')?->description) }}</textarea>
            @error('translations.en.description')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

</div>

{{-- ============================================================
     Informations communes
     ============================================================ --}}

<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <h2 class="text-base font-semibold text-slate-800 mb-4">Informations générales</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Image --}}
        <div class="md:col-span-2">
            <label for="image" class="form-label">{{ __('admin.form_image') }}</label>
            @if ($project?->image)
                <div class="mb-2 flex items-center gap-3">
                    <img src="{{ asset('storage/' . $project->image) }}"
                         alt="Image actuelle"
                         class="w-20 h-20 object-cover rounded-lg border border-slate-200">
                    <p class="text-xs text-slate-500">{{ __('admin.form_current_image') }}</p>
                </div>
            @endif
            <input type="file"
                   id="image"
                   name="image"
                   accept="image/*"
                   class="form-input @error('image') border-red-400 @enderror">
            @error('image')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- GitHub URL --}}
        <div>
            <label for="github_url" class="form-label">{{ __('admin.form_github') }}</label>
            <input type="url"
                   id="github_url"
                   name="github_url"
                   value="{{ old('github_url', $project?->github_url) }}"
                   class="form-input @error('github_url') border-red-400 @enderror"
                   placeholder="https://github.com/...">
            @error('github_url')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Demo URL --}}
        <div>
            <label for="demo_url" class="form-label">{{ __('admin.form_demo') }}</label>
            <input type="url"
                   id="demo_url"
                   name="demo_url"
                   value="{{ old('demo_url', $project?->demo_url) }}"
                   class="form-input @error('demo_url') border-red-400 @enderror"
                   placeholder="https://exemple.com">
            @error('demo_url')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Technologies --}}
        <div class="md:col-span-2">
            <label for="technologies" class="form-label">{{ __('admin.form_technologies') }}</label>
            <input type="text"
                   id="technologies"
                   name="technologies"
                   value="{{ old('technologies', $project ? implode(', ', $project->technologies ?? []) : '') }}"
                   class="form-input @error('technologies') border-red-400 @enderror"
                   placeholder="{{ __('admin.form_technologies_ph') }}">
            <p class="mt-1 text-xs text-slate-400">Séparez les technologies par des virgules.</p>
            @error('technologies')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Ordre d'affichage --}}
        <div>
            <label for="order" class="form-label">{{ __('admin.form_order') }}</label>
            <input type="number"
                   id="order"
                   name="order"
                   value="{{ old('order', $project?->order ?? 0) }}"
                   min="0"
                   class="form-input @error('order') border-red-400 @enderror">
            @error('order')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>

</div>

{{-- ============================================================
     Options de visibilité
     ============================================================ --}}

<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <h2 class="text-base font-semibold text-slate-800 mb-4">Visibilité</h2>

    <div class="space-y-3">

        {{-- Publié --}}
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox"
                   name="is_published"
                   value="1"
                   {{ old('is_published', $project?->is_published ?? true) ? 'checked' : '' }}
                   class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
            <div>
                <p class="text-sm font-medium text-slate-800">{{ __('admin.form_published') }}</p>
                <p class="text-xs text-slate-500">Le projet sera visible sur le site public.</p>
            </div>
        </label>

        {{-- En avant --}}
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox"
                   name="is_featured"
                   value="1"
                   {{ old('is_featured', $project?->is_featured ?? false) ? 'checked' : '' }}
                   class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
            <div>
                <p class="text-sm font-medium text-slate-800">{{ __('admin.form_featured') }}</p>
                <p class="text-xs text-slate-500">Le projet apparaîtra dans la sélection de la page d'accueil.</p>
            </div>
        </label>

    </div>
</div>
