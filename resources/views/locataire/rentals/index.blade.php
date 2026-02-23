{{-- resources/views/locataire/rentals/index.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Mes Locations')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Mes Locations</h1>
            <p class="text-gray-600">Gérez vos contrats de location</p>
        </div>
        <a href="{{ route('locataire.available-properties') }}" 
           class="mt-4 md:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            <i class="fas fa-search mr-2"></i>
            Chercher un bien
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow p-4">
        <form action="" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="status" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Tous les statuts</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="ended" {{ request('status') === 'ended' ? 'selected' : '' }}>Terminée</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bailleur</label>
                <select name="bailleur_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Tous les bailleurs</option>
                    @foreach($bailleurs as $bailleur)
                    <option value="{{ $bailleur->id }}" {{ request('bailleur_id') == $bailleur->id ? 'selected' : '' }}>
                        {{ $bailleur->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- Rentals List --}}
    <div class="space-y-4">
        @forelse($rentals as $rental)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 md:p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start space-x-4">
                        <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-building text-indigo-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $rental->property->name }}</h3>
                            <p class="text-gray-600">{{ $rental->property->full_address }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-user mr-1"></i> Bailleur: {{ $rental->property->owner->name }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-col items-end">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if($rental->status === 'active') bg-green-100 text-green-800
                            @elseif($rental->status === 'ended') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($rental->status === 'active') Active
                            @elseif($rental->status === 'ended') Terminée
                            @else Annulée @endif
                        </span>
                        <p class="text-xl font-bold text-indigo-600 mt-2">{{ number_format($rental->rent_amount, 2) }} €<span class="text-sm text-gray-500">/mois</span></p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Date de début</p>
                        <p class="font-medium">{{ $rental->start_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date de fin</p>
                        <p class="font-medium">{{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Non définie' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total payé</p>
                        <p class="font-medium text-green-600">{{ number_format($rental->total_paid, 2) }} €</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Solde restant</p>
                        <p class="font-medium {{ $rental->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($rental->balance, 2) }} €
                        </p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t flex flex-wrap gap-2">
                    <a href="{{ route('locataire.rentals.show', $rental) }}" 
                       class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                        <i class="fas fa-eye mr-1"></i> Voir détails
                    </a>
                    @if($rental->status === 'active')
                    <a href="{{ route('locataire.payments.pay', $rental) }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                        <i class="fas fa-credit-card mr-1"></i> Payer
                    </a>
                    @if(!$rental->pendingTerminationRequest)
                    <button onclick="openTerminationModal({{ $rental->id }})" 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                        <i class="fas fa-times-circle mr-1"></i> Demander résiliation
                    </button>
                    @else
                    <span class="px-4 py-2 bg-yellow-100 text-yellow-800 rounded-lg text-sm">
                        <i class="fas fa-clock mr-1"></i> Résiliation en attente
                    </span>
                    @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-home text-gray-400 text-5xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-800">Aucune location trouvée</h3>
            <p class="text-gray-600 mt-2">Vous n'avez pas encore de location.</p>
            <a href="{{ route('locataire.available-properties') }}" 
               class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-search mr-2"></i>
                Chercher un bien à louer
            </a>
        </div>
        @endforelse
    </div>

    {{ $rentals->links() }}
</div>

{{-- Termination Modal --}}
<div id="terminationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <form id="terminationForm" method="POST">
            @csrf
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Demander une résiliation</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin souhaitée *</label>
                        <input type="date" name="requested_end_date" required
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Raison *</label>
                        <textarea name="reason" rows="3" required
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Expliquez la raison de votre demande de résiliation..."></textarea>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end space-x-3">
                <button type="button" onclick="closeTerminationModal()" 
                        class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Annuler
                </button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Envoyer la demande
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openTerminationModal(rentalId) {
    document.getElementById('terminationForm').action = `/locataire/rentals/${rentalId}/termination`;
    document.getElementById('terminationModal').classList.remove('hidden');
    document.getElementById('terminationModal').classList.add('flex');
}

function closeTerminationModal() {
    document.getElementById('terminationModal').classList.add('hidden');
    document.getElementById('terminationModal').classList.remove('flex');
}
</script>
@endpush
@endsection