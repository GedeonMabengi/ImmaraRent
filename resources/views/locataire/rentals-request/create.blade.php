{{-- resources/views/locataire/rental-requests/create.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Demande de location')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('locataire.available-properties') }}" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>Retour aux biens disponibles
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Demande de location</h1>
    </div>

    {{-- Property Info --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Bien demandé</h2>
        <div class="flex items-start space-x-4">
            <div class="w-24 h-24 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-building text-indigo-600 text-3xl"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-800">{{ $property->name }}</h3>
                <p class="text-gray-600">{{ $property->propertyType->name ?? 'Type non défini' }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $property->full_address }}
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    <i class="fas fa-user mr-1"></i>Bailleur: {{ $property->owner->name }}
                </p>
            </div>
        </div>
    </div>

    {{-- Request Form --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Votre demande</h2>
        
        <form action="{{ route('locataire.rental-requests.store', $property) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Profil locataire *</label>
                <select name="tenant_id" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('tenant_id') border-red-500 @enderror">
                    <option value="">Sélectionnez un profil</option>
                    @foreach($tenantProfiles as $profile)
                    <option value="{{ $profile->id }}">
                        {{ $profile->full_name }} (créé par {{ $profile->creator->name }})
                    </option>
                    @endforeach
                </select>
                @error('tenant_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début souhaitée</label>
                <input type="date" name="desired_start_date" value="{{ old('desired_start_date') }}"
                       min="{{ now()->format('Y-m-d') }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('desired_start_date') border-red-500 @enderror">
                @error('desired_start_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Loyer proposé (optionnel)</label>
                <div class="relative">
                    <input type="number" name="proposed_rent" value="{{ old('proposed_rent') }}" step="0.01" min="0"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 pr-8 @error('proposed_rent') border-red-500 @enderror"
                           placeholder="Ex: 800">
                    <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">€</span>
                </div>
                @error('proposed_rent')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message au bailleur</label>
                <textarea name="message" rows="4"
                          class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('message') border-red-500 @enderror"
                          placeholder="Présentez-vous et expliquez pourquoi ce bien vous intéresse...">{{ old('message') }}</textarea>
                @error('message')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('locataire.available-properties') }}" 
                   class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    <i class="fas fa-paper-plane mr-2"></i>Envoyer la demande
                </button>
            </div>
        </form>
    </div>
</div>
@endsection