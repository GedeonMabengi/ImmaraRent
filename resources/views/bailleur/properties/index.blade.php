{{-- resources/views/bailleur/properties/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mes biens')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 py-4 md:py-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
            <i class="fas fa-building text-indigo-600 mr-2"></i>Mes biens
        </h1>
        <a href="{{ route('bailleur.properties.create') }}" 
           class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 text-center">
            <i class="fas fa-plus mr-2"></i>Ajouter un bien
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg shadow p-4 md:p-6 mb-6">
        <form action="{{ route('bailleur.properties.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:flex-wrap md:gap-4 md:items-end">
            {{-- Recherche --}}
            <div class="flex-1">
                <label class="block text-sm text-gray-600 mb-1">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors duration-200">
            </div>
            
            {{-- Type de bien --}}
            <div class="w-full md:w-48">
                <label class="block text-sm text-gray-600 mb-1">Type de bien</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Tous les types</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            {{-- Statut --}}
            <div class="w-full md:w-48">
                <label class="block text-sm text-gray-600 mb-1">Statut</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Tous les statuts</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Disponible</option>
                    <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Loué</option>
                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Indisponible</option>
                </select>
            </div>
            
            {{-- Bouton --}}
            <button type="submit" class="w-full md:w-auto bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-search mr-2"></i>Filtrer
            </button>
        </form>
    </div>

    {{-- Liste des biens --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($properties->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-building text-4xl mb-4"></i>
                <p class="mb-2">Aucun bien trouvé</p>
                <a href="{{ route('bailleur.properties.create') }}" class="text-indigo-600 hover:underline">
                    Ajouter votre premier bien
                </a>
            </div>
        @else
            {{-- Version desktop (table) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bien</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Localisation</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($properties as $property)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $property->name }}</div>
                                    @if($property->surface)
                                        <div class="text-sm text-gray-500">{{ $property->surface }} m²</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs bg-indigo-100 text-indigo-800 rounded-full">
                                        {{ $property->propertyType->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($property->full_address)
                                        <div class="text-sm text-gray-900">{{ $property->city }}</div>
                                        <div class="text-sm text-gray-500 truncate max-w-xs">{{ $property->address }}</div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-1 text-xs rounded-full 
                                        {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                                           ($property->status === 'rented' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ $property->status === 'available' ? 'Disponible' : 
                                           ($property->status === 'rented' ? 'Loué' : 'Indisponible') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($property->is_for_rent)
                                        <span class="inline-flex items-center text-green-600">
                                            <i class="fas fa-check mr-1 text-xs"></i> À louer
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center space-x-3">
                                        <a href="{{ route('bailleur.properties.show', $property) }}" 
                                           class="text-indigo-600 hover:text-indigo-900"
                                           title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('bailleur.properties.edit', $property) }}" 
                                           class="text-yellow-600 hover:text-yellow-900"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($property->isAvailable() && $property->is_for_rent)
                                            <a href="{{ route('bailleur.rentals.create', ['property_id' => $property->id]) }}" 
                                               class="text-green-600 hover:text-green-900"
                                               title="Attribuer un locataire">
                                                <i class="fas fa-user-plus"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Version mobile (cards) --}}
            <div class="md:hidden">
                @foreach($properties as $property)
                    <div class="border-b border-gray-200 last:border-b-0 p-4 hover:bg-gray-50">
                        <div class="space-y-4">
                            {{-- En-tête de la carte --}}
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $property->name }}</h3>
                                    @if($property->surface)
                                        <div class="text-sm text-gray-500 mt-1">{{ $property->surface }} m²</div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 text-xs bg-indigo-100 text-indigo-800 rounded-full">
                                        {{ $property->propertyType->name }}
                                    </span>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 
                                           ($property->status === 'rented' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ $property->status === 'available' ? 'Disponible' : 
                                           ($property->status === 'rented' ? 'Loué' : 'Indisponible') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Localisation --}}
                            @if($property->full_address)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt text-gray-400 mr-2 text-xs"></i>
                                    <div>
                                        <div class="font-medium">{{ $property->city }}</div>
                                        <div class="text-gray-500 truncate">{{ $property->address }}</div>
                                    </div>
                                </div>
                            @endif

                            {{-- Status location --}}
                            @if($property->is_for_rent)
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-check text-green-500 mr-2"></i>
                                    <span class="text-green-600">Disponible à la location</span>
                                </div>
                            @endif

                            {{-- Actions --}}
                            <div class="pt-2 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('bailleur.properties.show', $property) }}" 
                                       class="text-indigo-600 hover:text-indigo-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i> Voir
                                    </a>
                                    <a href="{{ route('bailleur.properties.edit', $property) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 text-sm">
                                        <i class="fas fa-edit mr-1"></i> Modifier
                                    </a>
                                </div>
                                @if($property->isAvailable() && $property->is_for_rent)
                                    <a href="{{ route('bailleur.rentals.create', ['property_id' => $property->id]) }}" 
                                       class="text-green-600 hover:text-green-800 text-sm">
                                        <i class="fas fa-user-plus mr-1"></i> Louer
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($properties->hasPages())
                <div class="px-4 md:px-6 py-4 border-t">
                    {{ $properties->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection