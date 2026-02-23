@extends('layouts.app')

@section('title', 'Mes bailleurs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- En-tête --}}
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Mes bailleurs</h1>
        <p class="mt-2 text-sm text-gray-600">Liste de tous vos bailleurs actifs</p>
    </div>

    {{-- Liste des bailleurs --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($bailleurs as $bailleur)
            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow duration-200">
                {{-- En-tête de la carte --}}
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $bailleur->name }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $bailleur->email }}</p>
                        </div>
                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Actif
                        </span>
                    </div>
                </div>

                {{-- Statistiques --}}
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $bailleur->properties_count ?? 0 }}</div>
                            <div class="text-xs text-gray-500 mt-1">Biens</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $bailleur->avocats_count ?? 0 }}</div>
                            <div class="text-xs text-gray-500 mt-1">Avocats</div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="px-6 py-4 bg-white border-t border-gray-200">
                    <a href="{{ route('avocat.bailleurs.show', $bailleur) }}"
                       class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                        Voir les détails
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun bailleur</h3>
                    <p class="mt-1 text-sm text-gray-500">Vous n'êtes associé à aucun bailleur pour le moment.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection