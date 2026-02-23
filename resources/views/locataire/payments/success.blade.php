{{-- resources/views/locataire/payments/success.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Paiement réussi')

@section('content')
<div class="max-w-lg mx-auto text-center py-12">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-check text-green-600 text-4xl"></i>
    </div>
    
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Paiement réussi!</h1>
    <p class="text-gray-600 mb-6">Votre paiement a été effectué avec succès.</p>
    
    <div class="bg-white rounded-lg shadow p-6 text-left mb-6">
        <h2 class="font-semibold text-gray-800 mb-4">Détails du paiement</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Montant</span>
                <span class="font-medium">{{ number_format($onlinePayment->amount, 2) }} €</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Référence</span>
                <span class="font-medium">{{ $onlinePayment->transaction_id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Bien</span>
                <span class="font-medium">{{ $onlinePayment->rental->property->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Date</span>
                <span class="font-medium">{{ $onlinePayment->completed_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>
    
    <div class="space-x-4">
        <a href="{{ route('locataire.rentals.show', $onlinePayment->rental) }}" 
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            <i class="fas fa-eye mr-2"></i>Voir la location
        </a>
        <a href="{{ route('locataire.dashboard') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
            <i class="fas fa-home mr-2"></i>Tableau de bord
        </a>
    </div>
</div>
@endsection