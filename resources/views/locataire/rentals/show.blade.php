{{-- resources/views/locataire/rentals/show.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Détails de la location')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('locataire.rentals.index') }}" class="text-indigo-600 hover:text-indigo-800">
                <i class="fas fa-arrow-left mr-2"></i>Retour aux locations
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $rental->property->name }}</h1>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-medium
            @if($rental->status === 'active') bg-green-100 text-green-800
            @elseif($rental->status === 'ended') bg-gray-100 text-gray-800
            @else bg-red-100 text-red-800 @endif">
            @if($rental->status === 'active') Active
            @elseif($rental->status === 'ended') Terminée
            @else Annulée @endif
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Property Details --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Informations du bien</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Type de bien</p>
                        <p class="font-medium">{{ $rental->property->propertyType->name ?? 'Non défini' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Adresse</p>
                        <p class="font-medium">{{ $rental->property->full_address }}</p>
                    </div>
                    @if($rental->property->surface)
                    <div>
                        <p class="text-sm text-gray-500">Surface</p>
                        <p class="font-medium">{{ $rental->property->surface }} m²</p>
                    </div>
                    @endif
                    @if($rental->property->rooms)
                    <div>
                        <p class="text-sm text-gray-500">Pièces</p>
                        <p class="font-medium">{{ $rental->property->rooms }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Rental Details --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Détails du contrat</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Date de début</p>
                        <p class="font-medium">{{ $rental->start_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date de fin</p>
                        <p class="font-medium">{{ $rental->end_date ? $rental->end_date->format('d/m/Y') : 'Non définie' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Loyer mensuel</p>
                        <p class="font-medium text-indigo-600">{{ number_format($rental->rent_amount, 2) }} €</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Dépôt de garantie</p>
                        <p class="font-medium">{{ $rental->deposit_amount ? number_format($rental->deposit_amount, 2) . ' €' : 'Non défini' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Fréquence de paiement</p>
                        <p class="font-medium">
                            @if($rental->payment_frequency === 'monthly') Mensuel
                            @elseif($rental->payment_frequency === 'quarterly') Trimestriel
                            @else Annuel @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Documents</h2>
                @forelse($rental->documents as $document)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-pdf text-red-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium text-gray-800">{{ $document->name }}</p>
                            <p class="text-sm text-gray-500">{{ $document->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ Storage::url($document->file_path) }}" target="_blank"
                       class="text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                @empty
                <p class="text-gray-500">Aucun document disponible</p>
                @endforelse
            </div>

            {{-- Payment History --}}
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">Historique des paiements</h2>
                    <a href="{{ route('locataire.payments.history', $rental) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                        Voir tout
                    </a>
                </div>
                @forelse($rental->payments->take(5) as $payment)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div>
                        <p class="font-medium text-gray-800">{{ $payment->payment_date->format('d/m/Y') }}</p>
                        <p class="text-sm text-gray-500">{{ $payment->payment_method ?? 'Non spécifié' }}</p>
                    </div>
                    <span class="font-semibold text-green-600">{{ number_format($payment->amount, 2) }} €</span>
                </div>
                @empty
                <p class="text-gray-500">Aucun paiement enregistré</p>
                @endforelse
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Bailleur Info --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Bailleur</h2>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                        <span class="text-indigo-600 font-bold text-lg">
                            {{ strtoupper(substr($rental->property->owner->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-800">{{ $rental->property->owner->name }}</p>
                        <p class="text-sm text-gray-500">{{ $rental->property->owner->email }}</p>
                    </div>
                </div>
                @if($rental->property->owner->phone)
                <p class="mt-3 text-sm text-gray-600">
                    <i class="fas fa-phone mr-2"></i>{{ $rental->property->owner->phone }}
                </p>
                @endif
            </div>

            {{-- Financial Summary --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Résumé financier</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total attendu</span>
                        <span class="font-medium">{{ number_format($rental->expected_payments, 2) }} €</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total payé</span>
                        <span class="font-medium text-green-600">{{ number_format($rental->total_paid, 2) }} €</span>
                    </div>
                    <hr>
                    <div class="flex justify-between">
                        <span class="text-gray-800 font-medium">Solde</span>
                        <span class="font-bold {{ $rental->balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($rental->balance, 2) }} €
                        </span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            @if($rental->status === 'active')
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('locataire.payments.pay', $rental) }}" 
                       class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-credit-card mr-2"></i>Payer le loyer
                    </a>
                    @if(!$rental->pendingTerminationRequest)
                    <button onclick="openTerminationModal({{ $rental->id }})" 
                            class="block w-full text-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-times-circle mr-2"></i>Demander résiliation
                    </button>
                    @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-clock mr-2"></i>
                            Une demande de résiliation est en attente de réponse.
                        </p>
                        <p class="text-xs text-yellow-600 mt-2">
                            Date souhaitée: {{ $rental->pendingTerminationRequest->requested_end_date->format('d/m/Y') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Termination Requests History --}}
            @if($rental->terminationRequests->count() > 0)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Demandes de résiliation</h2>
                @foreach($rental->terminationRequests as $request)
                <div class="py-3 border-b last:border-0">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm text-gray-600">{{ $request->created_at->format('d/m/Y') }}</p>
                            <p class="text-sm">Fin souhaitée: {{ $request->requested_end_date->format('d/m/Y') }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($request->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($request->status === 'approved') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($request->status) }}
                        </span>
                    </div>
                    @if($request->response_message)
                    <p class="text-sm text-gray-500 mt-2">Réponse: {{ $request->response_message }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Termination Modal --}}
<div id="terminationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <form action="{{ route('locataire.rentals.request-termination', $rental) }}" method="POST">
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
function openTerminationModal() {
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