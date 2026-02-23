@extends('layouts.app')

@section('title', 'Détails du locataire')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6">

    {{-- En-tête --}}
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                    {{ $tenant->first_name }} {{ $tenant->last_name }}
                </h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        Locataire
                    </span>
                    @if($tenant->rentals->count() > 0)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            En location
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('bailleur.tenants.edit', $tenant) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Modifier
                </a>
            </div>
        </div>
    </div>

    {{-- Informations principales --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Carte d'informations --}}
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-6">Informations personnelles</h2>
                
                <div class="space-y-6">
                    {{-- Nom et Prénom --}}
                    <div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Prénom</p>
                                <p class="text-gray-900 text-base">{{ $tenant->first_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-1">Nom</p>
                                <p class="text-gray-900 text-base">{{ $tenant->last_name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Email --}}
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500 font-medium mb-2">Adresse email</p>
                        @if($tenant->email)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:{{ $tenant->email }}" 
                                   class="text-blue-600 hover:text-blue-800 hover:underline text-base break-all">
                                    {{ $tenant->email }}
                                </a>
                            </div>
                        @else
                            <p class="text-gray-400 text-base">Non renseigné</p>
                        @endif
                    </div>
                    
                    {{-- Téléphone --}}
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500 font-medium mb-2">Numéro de téléphone</p>
                        @if($tenant->phone)
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <a href="tel:{{ $tenant->phone }}" 
                                   class="text-blue-600 hover:text-blue-800 hover:underline text-base">
                                    {{ $tenant->phone }}
                                </a>
                            </div>
                        @else
                            <p class="text-gray-400 text-base">Non renseigné</p>
                        @endif
                    </div>
                    
                    {{-- Date de création --}}
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500 font-medium mb-2">Date de création</p>
                        <p class="text-gray-900 text-base">{{ $tenant->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistiques --}}
        <div>
            <div class="bg-white shadow rounded-xl p-6 h-full">
                <h2 class="text-lg font-semibold text-gray-800 mb-6">Statistiques</h2>
                
                <div class="space-y-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="text-3xl font-bold text-blue-600">{{ $tenant->rentals->count() }}</div>
                        <div class="text-sm text-gray-600 mt-1">Locations actives</div>
                    </div>
                    
                    @if($tenant->rentals->count() > 0)
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <div class="text-3xl font-bold text-green-600">
                                {{ $tenant->rentals->where('end_date', '>', now())->count() }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1">Locations en cours</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Locations --}}
    @if($tenant->rentals->count() > 0)
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Historique des locations</h2>
            
            <div class="bg-white shadow rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Adresse
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Début
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fin
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Statut
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($tenant->rentals as $rental)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $rental->property->address ?? 'Non spécifiée' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $rental->property->propertyType->name ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $rental->start_date->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Indéterminée' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($rental->end_date && $rental->end_date->isPast())
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                                Terminée
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                En cours
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('bailleur.rentals.show', $rental) }}" 
                                           class="text-blue-600 hover:text-blue-900">
                                            Voir
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white shadow rounded-xl p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune location</h3>
            <p class="mt-1 text-sm text-gray-500">Ce locataire n'a pas encore de location.</p>
        </div>
    @endif

</div>
@endsection