@extends('layouts.admin')

@section('title', __('admin.projects'))

@section('content')

    {{-- En-tête avec bouton d'ajout --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.projects') }}</h1>
            <p class="text-slate-500 text-sm mt-1">{{ $projects->count() }} projet(s) au total</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn-primary">
            + {{ __('admin.new_project') }}
        </a>
    </div>

    {{-- Tableau des projets --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">

        @if ($projects->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <p>{{ __('admin.no_projects') }}</p>
                <a href="{{ route('admin.projects.create') }}" class="btn-primary mt-4 inline-flex">
                    {{ __('admin.new_project') }}
                </a>
            </div>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50">
                        <th class="text-left px-5 py-3 font-semibold text-slate-600">
                            {{ __('admin.th_title') }}
                        </th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden sm:table-cell">
                            {{ __('admin.th_status') }}
                        </th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">
                            {{ __('admin.th_featured') }}
                        </th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">
                            {{ __('admin.th_order') }}
                        </th>
                        <th class="text-right px-5 py-3 font-semibold text-slate-600">
                            {{ __('admin.th_actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($projects as $project)
                        <tr class="hover:bg-slate-50 transition-colors">

                            {{-- Titre + miniature --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($project->image)
                                        <img src="{{ asset('storage/' . $project->image) }}"
                                             alt="{{ $project->title() }}"
                                             class="w-10 h-10 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-slate-200 shrink-0"></div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $project->title() }}</p>
                                        <p class="text-slate-400 text-xs font-mono">/projects/{{ $project->slug }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Statut publié --}}
                            <td class="px-5 py-4 hidden sm:table-cell">
                                @if ($project->is_published)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        {{ __('admin.status_published') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        {{ __('admin.status_draft') }}
                                    </span>
                                @endif
                            </td>

                            {{-- En avant --}}
                            <td class="px-5 py-4 hidden md:table-cell">
                                @if ($project->is_featured)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-100">
                                        ★ {{ __('admin.status_featured') }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Ordre --}}
                            <td class="px-5 py-4 hidden md:table-cell">
                                <span class="text-slate-500">{{ $project->order }}</span>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Voir --}}
                                    <a href="{{ route('projects.show', $project->slug) }}"
                                       target="_blank"
                                       class="p-2 text-slate-400 hover:text-blue-600 transition-colors"
                                       title="Voir le projet">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Modifier --}}
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                       class="p-2 text-slate-400 hover:text-blue-600 transition-colors"
                                       title="Modifier">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Supprimer --}}
                                    <form method="POST"
                                          action="{{ route('admin.projects.destroy', $project) }}"
                                          onsubmit="return confirm('{{ __('admin.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 text-slate-400 hover:text-red-500 transition-colors"
                                                title="{{ __('admin.delete_project') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>

@endsection
