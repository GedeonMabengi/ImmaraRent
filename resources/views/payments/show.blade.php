{{-- resources/views/payments/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Paiement ' . $payment->reference)

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-4 lg:px-6">
    <!-- En-tête -->
    <div class="mb-6 pt-4">
        <!-- Bouton retour -->
        <a href="{{ route('payments.index') }}" 
           class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            <span class="text-sm sm:text-base">Retour aux paiements</span>
        </a>
        
        <!-- Titre et boutons d'action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex-1 min-w-0">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 truncate">
                    <i class="fas fa-receipt mr-2 text-green-600"></i>
                    Paiement {{ $payment->reference }}
                </h1>
            </div>
            
            <!-- Boutons d'action -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('payments.print', $payment) }}" target="_blank" 
                   class="inline-flex items-center justify-center flex-1 sm:flex-none px-3 sm:px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm sm:text-base font-medium rounded-lg transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 shadow-sm hover:shadow-md min-w-[140px]">
                    <i class="fas fa-print mr-2"></i>
                    <span class="truncate">Imprimer</span>
                </a>
                
                <a href="{{ route('payments.receipt', $payment) }}" 
                   class="inline-flex items-center justify-center flex-1 sm:flex-none px-3 sm:px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm sm:text-base font-medium rounded-lg transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 shadow-sm hover:shadow-md min-w-[140px]">
                    <i class="fas fa-file-pdf mr-2"></i>
                    <span class="truncate">PDF</span>
                </a>
                
                <a href="{{ route('payments.edit', $payment) }}" 
                   class="inline-flex items-center justify-center flex-1 sm:flex-none px-3 sm:px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm sm:text-base font-medium rounded-lg transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 shadow-sm hover:shadow-md min-w-[140px]">
                    <i class="fas fa-edit mr-2"></i>
                    <span class="truncate">Modifier</span>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl sm:rounded-lg shadow-lg overflow-hidden mb-8">
        <!-- Statut -->
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200 flex flex-col xs:flex-row justify-between items-start xs:items-center gap-2">
            <span class="text-sm text-gray-500">Statut du paiement</span>
            @switch($payment->status)
                @case('confirmed')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-2"></i> Confirmé
                    </span>
                    @break
                @case('pending')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-yellow-100 text-yellow-800">
                        <i class="fas fa-clock mr-2"></i> En attente
                    </span>
                    @break
                @case('cancelled')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium bg-red-100 text-red-800">
                        <i class="fas fa-times-circle mr-2"></i> Annulé
                    </span>
                    @break
            @endswitch
        </div>

        <!-- Montant principal -->
        <div class="px-4 sm:px-6 py-6 sm:py-8 bg-gradient-to-r from-green-500 to-green-600 text-white text-center">
            <p class="text-sm opacity-90">Montant payé</p>
            <p class="text-3xl sm:text-4xl font-bold mt-1 break-words">{{ $payment->formatted_amount }}</p>
            <p class="text-xs sm:text-sm opacity-90 mt-3">
                <i class="fas fa-calendar-alt mr-1"></i>
                {{ $payment->payment_date->format('d F Y') }}
            </p>
        </div>

        <!-- Informations détaillées -->
        <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
            <!-- Bailleur -->
            <div class="bg-gray-50 rounded-lg p-3 sm:p-4">
                <h3 class="text-xs sm:text-sm font-medium text-gray-500 mb-2">
                    <i class="fas fa-user-tie mr-2"></i>Bailleur
                </h3>
                <p class="text-base sm:text-lg font-semibold text-gray-900 truncate">{{ $payment->user->name }}</p>
                <p class="text-xs sm:text-sm text-gray-600 truncate">{{ $payment->user->email }}</p>
            </div>

            <!-- Bien et Locataire -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">
                <div class="bg-blue-50 rounded-lg p-3 sm:p-4">
                    <h3 class="text-xs sm:text-sm font-medium text-blue-600 mb-2">
                        <i class="fas fa-home mr-2"></i>Bien concerné
                    </h3>
                    <p class="text-base sm:text-lg font-semibold text-gray-900 truncate">{{ $payment->rental->property->name }}</p>
                    <p class="text-xs sm:text-sm text-gray-600 break-words">
                        {{ $payment->rental->property->address }}<br>
                        {{ $payment->rental->property->postal_code }} {{ $payment->rental->property->city }}
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-tag mr-1"></i>{{ $payment->rental->property->propertyType->name ?? 'N/A' }}
                    </p>
                </div>

                <div class="bg-purple-50 rounded-lg p-3 sm:p-4">
                    <h3 class="text-xs sm:text-sm font-medium text-purple-600 mb-2">
                        <i class="fas fa-user mr-2"></i>Locataire
                    </h3>
                    <p class="text-base sm:text-lg font-semibold text-gray-900 truncate">
                        {{ $payment->rental->tenant->first_name }} {{ $payment->rental->tenant->last_name }}
                    </p>
                    <p class="text-xs sm:text-sm text-gray-600">
                        @if($payment->rental->tenant->phone)
                            <div class="truncate">
                                <i class="fas fa-phone mr-1"></i>{{ $payment->rental->tenant->phone }}
                            </div>
                        @endif
                        @if($payment->rental->tenant->email)
                            <div class="truncate">
                                <i class="fas fa-envelope mr-1"></i>{{ $payment->rental->tenant->email }}
                            </div>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Payeur -->
            <div class="bg-orange-50 rounded-lg p-3 sm:p-4">
                <h3 class="text-xs sm:text-sm font-medium text-orange-600 mb-2">
                    <i class="fas fa-hand-holding-usd mr-2"></i>Payeur
                </h3>
                <p class="text-base sm:text-lg font-semibold text-gray-900 truncate">{{ $payment->payer_name }}</p>
                <div class="text-xs sm:text-sm text-gray-600 mt-1 space-y-1">
                    @if($payment->payer_phone)
                        <p class="truncate"><i class="fas fa-phone mr-1"></i>{{ $payment->payer_phone }}</p>
                    @endif
                    @if($payment->payer_email)
                        <p class="truncate"><i class="fas fa-envelope mr-1"></i>{{ $payment->payer_email }}</p>
                    @endif
                </div>
                @if($payment->payer_name !== ($payment->rental->tenant->first_name . ' ' . $payment->rental->tenant->last_name))
                    <p class="text-xs text-orange-600 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Le payeur est différent du locataire
                    </p>
                @endif
            </div>

            <!-- Détails du paiement -->
            <div class="border-t border-gray-200 pt-4 sm:pt-6">
                <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-3 sm:mb-4">Détails du paiement</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div class="break-words">
                        <dt class="text-xs sm:text-sm font-medium text-gray-500">Référence</dt>
                        <dd class="mt-1 text-xs sm:text-sm text-gray-900 font-mono">{{ $payment->reference }}</dd>
                    </div>
                    <div class="break-words">
                        <dt class="text-xs sm:text-sm font-medium text-gray-500">Date de paiement</dt>
                        <dd class="mt-1 text-xs sm:text-sm text-gray-900">{{ $payment->payment_date->format('d/m/Y') }}</dd>
                    </div>
                    <div class="break-words">
                        <dt class="text-xs sm:text-sm font-medium text-gray-500">Méthode de paiement</dt>
                        <dd class="mt-1 text-xs sm:text-sm text-gray-900">
                            @php
                                $methods = [
                                    'cash' => 'Espèces',
                                    'bank_transfer' => 'Virement bancaire',
                                    'check' => 'Chèque',
                                    'card' => 'Carte bancaire',
                                    'mobile_money' => 'Mobile Money',
                                    'other' => 'Autre',
                                ];
                            @endphp
                            {{ $methods[$payment->payment_method] ?? $payment->payment_method ?? 'Non spécifié' }}
                        </dd>
                    </div>
                    <div class="break-words">
                        <dt class="text-xs sm:text-sm font-medium text-gray-500">Enregistré le</dt>
                        <dd class="mt-1 text-xs sm:text-sm text-gray-900">{{ $payment->created_at->format('d/m/Y à H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Notes -->
            @if($payment->notes)
                <div class="border-t border-gray-200 pt-4 sm:pt-6">
                    <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-2">Notes</h3>
                    <p class="text-xs sm:text-sm text-gray-600 bg-gray-50 rounded-lg p-3 sm:p-4 break-words">{{ $payment->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Actions en bas -->
        <div class="px-4 sm:px-6 py-3 sm:py-4 bg-gray-50 border-t border-gray-200 flex flex-col xs:flex-row justify-between items-stretch xs:items-center gap-3">
            <form action="{{ route('payments.destroy', $payment) }}" method="POST" 
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')"
                  class="w-full xs:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="w-full xs:w-auto inline-flex items-center justify-center px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-800 text-sm font-medium rounded-lg transition-all duration-200 border border-red-200 hover:border-red-300">
                    <i class="fas fa-trash mr-2"></i>
                    <span>Supprimer</span>
                </button>
            </form>
            <a href="{{ route('payments.edit', $payment) }}" 
               class="w-full xs:w-auto inline-flex items-center justify-center px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 hover:text-blue-800 text-sm font-medium rounded-lg transition-all duration-200 border border-blue-200 hover:border-blue-300">
                <i class="fas fa-edit mr-2"></i>
                <span>Modifier</span>
            </a>
        </div>
    </div>
</div>
@endsection