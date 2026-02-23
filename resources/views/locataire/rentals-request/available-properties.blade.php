{{-- resources/views/locataire/rental-requests/available-properties.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Biens Disponibles')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Biens Disponibles</h1>
        <p class="text-gray-600">Trouvez votre prochain logement</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow p-4">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                <input type="text" name="city" value="{{ request('city') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                       placeholder="Rechercher une ville...">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type de bien</label>
                <select name="property_type_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Tous les types</option>
                    @foreach($propertyTypes as $type)
                    <option value="{{ $type->id }}" {{ request('property_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Surface min (m²)</label>
                <input type="number" name="min_surface" value="{{ request('min_surface') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    <i class="fas fa-search mr-2"></i>Rechercher
                </button>
            </div>
        </form>
    </div>

    {{-- Properties Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($properties as $property)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow">
            <div class="h-48 bg-indigo-100 flex items-center justify-center">
                <i class="fas fa-building text-indigo-300 text-6xl"></i>
            </div>
            <div class="p-4">
                <div class="flex justify-between items-start">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $property->name }}</h3>
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Disponible</span>
                </div>
                <p class="text-gray-600 text-sm mt-1">{{ $property->propertyType->name ?? 'Type non défini' }}</p>
                <p class="text-gray-500 text-sm mt-2">
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    {{ $property->city ?? 'Localisation non définie' }}
                </p>
                
                <div class="mt-4 flex items-center justify-between text-sm text-gray-600">
                    @if($property->surface)
                    <span><i class="fas fa-ruler-combined mr-1"></i>{{ $property->surface }} m²</span>
                    @endif
                    @if($property->rooms)
                    <span><i class="fas fa-door-open mr-1"></i>{{ $property->rooms }} pièces</span>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t flex justify-between items-center">
                    <p class="text-sm text-gray-500">Bailleur: {{ $property->owner->name }}</p>
                    <a href="{{ route('locataire.rental-requests.create', $property) }}" 
                       class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                        Demander
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-800">Aucun bien disponible</h3>
            <p class="text-gray-600 mt-2">Aucun bien ne correspond à vos critères de recherche.</p>
        </div>
        @endforelse
    </div>

    {{ $properties->links() }}
</div>
@endsection