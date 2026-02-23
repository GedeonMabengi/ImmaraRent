@extends('layouts.app')

@section('title', $property->name)

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 py-4 md:py-6 space-y-6 md:space-y-8">

    {{-- En-tête avec actions --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $property->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                    {{ $property->propertyType->name ?? 'Non défini' }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                       ($property->status === 'rented' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                    {{ $property->status === 'available' ? 'Disponible' : 
                       ($property->status === 'rented' ? 'Loué' : 'Indisponible') }}
                </span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            <a href="{{ route('bailleur.properties.edit', $property) }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white border border-yellow-500 text-yellow-600 hover:bg-yellow-50 px-4 py-2 rounded-lg transition-colors duration-200 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>

            <form action="{{ route('bailleur.properties.destroy', $property) }}"
                  method="POST"
                  class="w-full sm:w-auto"
                  onsubmit="return confirm('Supprimer ce bien ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white border border-red-500 text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg transition-colors duration-200 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Supprimer
                </button>
            </form>
        </div>
    </div>

    {{-- Infos principales --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Caractéristiques --}}
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-6">
                <div class="p-2 bg-blue-50 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800">Caractéristiques</h2>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 font-medium mb-1">Surface</p>
                        <p class="text-gray-900 font-medium">
                            {{ $property->surface ? $property->surface . ' m²' : 'Non renseignée' }}
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500 font-medium mb-1">Nombre de pièces</p>
                        <p class="text-gray-900 font-medium">
                            {{ $property->rooms ?? 'Non renseigné' }}
                        </p>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium mb-1">Disponible à la location</p>
                    <div class="flex items-center gap-2">
                        @if($property->is_for_rent)
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="text-green-700 font-medium">Oui</span>
                        @else
                            <div class="w-3 h-3 rounded-full bg-gray-400"></div>
                            <span class="text-gray-600">Non</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Adresse --}}
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-6">
                <div class="p-2 bg-blue-50 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800">Localisation</h2>
            </div>

            @if($property->address || $property->city || $property->postal_code)
                <div class="space-y-3">
                    @if($property->address)
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <p class="text-gray-700">{{ $property->address }}</p>
                        </div>
                    @endif
                    
                    @if($property->city || $property->postal_code)
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <p class="text-gray-700">
                                @if($property->postal_code && $property->city)
                                    {{ $property->postal_code }} {{ $property->city }}
                                @elseif($property->city)
                                    {{ $property->city }}
                                @elseif($property->postal_code)
                                    {{ $property->postal_code }}
                                @endif
                            </p>
                        </div>
                    @endif
                    
                    @if($property->country)
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-gray-700">{{ $property->country }}</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <p>Adresse non renseignée</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Description --}}
    @if($property->description)
        <div class="bg-white shadow-lg rounded-2xl p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="p-2 bg-blue-50 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-800">Description</h2>
            </div>
            <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed">{{ $property->description }}</p>
            </div>
        </div>
    @endif

    {{-- Location active --}}
    @if($property->activeRental && $property->activeRental->tenant)
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Location en cours</h2>
                </div>
                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                    Active
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium mb-1">Locataire</p>
                    <p class="text-gray-900 font-medium">
                        {{ $property->activeRental->tenant->first_name ?? 'Inconnu' }}
                        {{ $property->activeRental->tenant->last_name ?? '' }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium mb-1">Date de début</p>
                    <p class="text-gray-900 font-medium">
                        {{ $property->activeRental->start_date ? \Carbon\Carbon::parse($property->activeRental->start_date)->format('d/m/Y') : 'Non définie' }}
                    </p>
                </div>
                <div class="bg-white p-4 rounded-lg">
                    <p class="text-sm text-gray-500 font-medium mb-1">Loyer mensuel</p>
                    <p class="text-2xl font-bold text-blue-600">
                        @if($property->activeRental->rent_amount)
                            {{ number_format($property->activeRental->rent_amount, 0, ',', ' ') }} €
                        @else
                            Non défini
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Historique des locations --}}
    @if($property->rentals->count())
        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b">
                <div class="flex items-center gap-2">
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Historique des locations</h2>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Locataire</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Période</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loyer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($property->rentals as $rental)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">
                                        @if($rental->tenant)
                                            {{ $rental->tenant->first_name ?? 'Inconnu' }}
                                            {{ $rental->tenant->last_name ?? '' }}
                                        @else
                                            <span class="text-gray-400">Locataire supprimé</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        @if($rental->start_date)
                                            {{ \Carbon\Carbon::parse($rental->start_date)->format('d/m/Y') }}
                                        @else
                                            <span class="text-gray-400">Non définie</span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        → 
                                        @if($rental->end_date)
                                            {{ \Carbon\Carbon::parse($rental->end_date)->format('d/m/Y') }}
                                        @else
                                            En cours
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-medium text-gray-900">
                                        @if($rental->rent_amount)
                                            {{ number_format($rental->rent_amount, 0, ',', ' ') }} €
                                        @else
                                            <span class="text-gray-400">Non défini</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($rental->end_date && \Carbon\Carbon::parse($rental->end_date)->isPast())
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                            Terminée
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection