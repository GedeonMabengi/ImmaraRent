{{-- resources/views/locataire/payments/pay.blade.php --}}
@extends('layouts.locataire')

@section('title', 'Payer le loyer')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('locataire.rentals.show', $rental) }}" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>Retour à la location
        </a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Payer le loyer</h1>
    </div>

    {{-- Rental Summary --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Résumé</h2>
        <div class="flex items-start space-x-4">
            <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-building text-indigo-600 text-2xl"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-gray-800">{{ $rental->property->name }}</h3>
                <p class="text-sm text-gray-500">Bailleur: {{ $rental->property->owner->name }}</p>
                <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Loyer mensuel:</span>
                        <span class="font-medium">{{ number_format($rental->rent_amount, 2) }} €</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Solde à payer:</span>
                        <span class="font-medium {{ $balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ number_format($balance, 2) }} €
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Form --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Détails du paiement</h2>
        
        <form id="paymentForm" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Montant à payer *</label>
                <div class="relative">
                    <input type="number" name="amount" id="amount" required
                           value="{{ $balance > 0 ? $balance : $rental->rent_amount }}"
                           step="0.01" min="1"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 pr-8">
                    <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">€</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">Montant minimum: 1 €</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-3">Méthode de paiement *</label>
                <div class="space-y-2">
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition payment-method-option">
                        <input type="radio" name="payment_method" value="card" class="text-indigo-600" checked>
                        <div class="ml-3 flex items-center">
                            <i class="fas fa-credit-card text-blue-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Carte bancaire</p>
                                <p class="text-sm text-gray-500">Visa, Mastercard, etc.</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition payment-method-option">
                        <input type="radio" name="payment_method" value="mobile_money" class="text-indigo-600">
                        <div class="ml-3 flex items-center">
                            <i class="fas fa-mobile-alt text-orange-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Mobile Money</p>
                                <p class="text-sm text-gray-500">Orange Money, MTN, etc.</p>
                            </div>
                        </div>
                    </label>
                    
                    <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition payment-method-option">
                        <input type="radio" name="payment_method" value="bank_transfer" class="text-indigo-600">
                        <div class="ml-3 flex items-center">
                            <i class="fas fa-university text-green-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Virement bancaire</p>
                                <p class="text-sm text-gray-500">Transfert depuis votre banque</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div id="cardElement" class="hidden p-4 border rounded-lg">
                {{-- Stripe Card Element sera inséré ici --}}
                <div id="card-element" class="p-3 border rounded"></div>
                <p id="card-errors" class="text-red-500 text-sm mt-2"></p>
            </div>

            <div class="pt-4">
                <button type="submit" id="submitBtn"
                        class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                    <i class="fas fa-lock mr-2"></i>
                    <span id="submitBtnText">Payer maintenant</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Security Info --}}
    <div class="bg-gray-50 rounded-lg p-4">
        <div class="flex items-center text-sm text-gray-600">
            <i class="fas fa-shield-alt text-green-600 mr-2"></i>
            Vos informations de paiement sont sécurisées et cryptées.
        </div>
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    const cardElementContainer = document.getElementById('cardElement');
    const amountInput = document.getElementById('amount');

    // Stripe initialization (si vous utilisez Stripe)
    @if(config('services.stripe.key'))
    const stripe = Stripe('{{ config("services.stripe.key") }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#424770',
            }
        }
    });
    cardElement.mount('#card-element');

    cardElement.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });
    @endif

    // Toggle card element visibility
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            if (this.value === 'card') {
                cardElementContainer.classList.remove('hidden');
            } else {
                cardElementContainer.classList.add('hidden');
            }
        });
    });

    // Initial state
    if (document.querySelector('input[name="payment_method"]:checked').value === 'card') {
        cardElementContainer.classList.remove('hidden');
    }

    // Form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        submitBtn.disabled = true;
        submitBtnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Traitement en cours...';

        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const amount = amountInput.value;

        try {
            // First, initiate the payment on the server
            const response = await fetch('{{ route("locataire.payments.initiate", $rental) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    amount: amount,
                    payment_method: paymentMethod
                })
            });

            const data = await response.json();

            if (!data.success) {
                throw new Error(data.message || 'Erreur lors de l\'initialisation du paiement');
            }

            // Handle different payment methods
            if (paymentMethod === 'card' && data.client_secret) {
                @if(config('services.stripe.key'))
                // Confirm with Stripe
                const { error, paymentIntent } = await stripe.confirmCardPayment(data.client_secret, {
                    payment_method: {
                        card: cardElement,
                    }
                });

                if (error) {
                    throw new Error(error.message);
                }

                if (paymentIntent.status === 'succeeded') {
                    window.location.href = '{{ route("locataire.payments.confirm", "") }}/' + data.payment_id;
                }
                @endif
            } else if (data.redirect_url) {
                // Redirect to external payment page
                window.location.href = data.redirect_url;
            } else if (paymentMethod === 'bank_transfer') {
                // Show bank transfer instructions
                alert('Instructions de virement:\n' + JSON.stringify(data.bank_details, null, 2));
                window.location.href = '{{ route("locataire.rentals.show", $rental) }}';
            }
        } catch (error) {
            alert('Erreur: ' + error.message);
            submitBtn.disabled = false;
            submitBtnText.innerHTML = '<i class="fas fa-lock mr-2"></i>Payer maintenant';
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.payment-method-option input[type="radio"]:checked + div {
    color: #4f46e5;
}
.payment-method-option:has(input[type="radio"]:checked) {
    border-color: #4f46e5;
    background-color: #eef2ff;
}
</style>
@endpush
@endsection