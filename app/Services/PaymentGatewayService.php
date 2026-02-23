<?php
// app/Services/PaymentGatewayService.php

namespace App\Services;

use Illuminate\Support\Str;

class PaymentGatewayService
{
    protected $stripeKey;
    protected $stripeSecret;

    public function __construct()
    {
        $this->stripeKey = config('services.stripe.key');
        $this->stripeSecret = config('services.stripe.secret');
    }

    public function createPaymentIntent(float $amount, string $method, array $metadata = []): array
    {
        // Pour Stripe (cartes bancaires)
        if ($method === 'card' && $this->stripeSecret) {
            return $this->createStripePaymentIntent($amount, $metadata);
        }

        // Pour Mobile Money ou autres (à adapter selon le provider local)
        if ($method === 'mobile_money') {
            return $this->createMobileMoneyPayment($amount, $metadata);
        }

        // Pour virement bancaire
        if ($method === 'bank_transfer') {
            return $this->createBankTransferIntent($amount, $metadata);
        }

        throw new \Exception('Méthode de paiement non supportée.');
    }

    protected function createStripePaymentIntent(float $amount, array $metadata): array
    {
        \Stripe\Stripe::setApiKey($this->stripeSecret);

        try {
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => (int) ($amount * 100), // Stripe utilise les centimes
                'currency' => 'eur',
                'metadata' => $metadata,
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Erreur Stripe: ' . $e->getMessage());
        }
    }

    protected function createMobileMoneyPayment(float $amount, array $metadata): array
    {
        // Simulation - À adapter selon votre provider (Orange Money, MTN, etc.)
        // Exemple avec un provider fictif
        
        $transactionRef = 'MM-' . strtoupper(Str::random(12));
        
        // Ici, vous intégreriez l'API de votre provider Mobile Money
        // Exemple:
        // $response = Http::post('https://api.mobilemoney-provider.com/payments', [
        //     'amount' => $amount,
        //     'reference' => $transactionRef,
        //     'callback_url' => route('locataire.payments.webhook'),
        // ]);

        return [
            'success' => true,
            'transaction_ref' => $transactionRef,
            'redirect_url' => route('locataire.payments.mobile-money-redirect', [
                'ref' => $transactionRef,
                'amount' => $amount,
            ]),
            'instructions' => 'Vous allez être redirigé vers la page de paiement Mobile Money.',
        ];
    }

    protected function createBankTransferIntent(float $amount, array $metadata): array
    {
        $reference = 'VIR-' . strtoupper(Str::random(10));

        return [
            'success' => true,
            'reference' => $reference,
            'bank_details' => [
                'bank_name' => config('app.bank_name', 'Banque Exemple'),
                'account_name' => config('app.bank_account_name', 'ImmoGestion SARL'),
                'iban' => config('app.bank_iban', 'FR76 XXXX XXXX XXXX XXXX XXXX XXX'),
                'bic' => config('app.bank_bic', 'BNPAFRPP'),
            ],
            'amount' => $amount,
            'instructions' => "Effectuez un virement de {$amount}€ avec la référence: {$reference}",
        ];
    }

    public function verifyPayment(string $transactionId, ?array $providerResponse): array
    {
        // Pour Stripe
        if (isset($providerResponse['payment_intent_id']) && $this->stripeSecret) {
            return $this->verifyStripePayment($providerResponse['payment_intent_id']);
        }

        // Pour Mobile Money - vérification via callback ou polling
        if (str_starts_with($transactionId, 'MM-')) {
            return $this->verifyMobileMoneyPayment($transactionId);
        }

        // Pour virement - généralement confirmé manuellement
        if (str_starts_with($transactionId, 'VIR-')) {
            return [
                'success' => false,
                'status' => 'pending_verification',
                'message' => 'Le virement sera vérifié sous 24-48h.',
            ];
        }

        return [
            'success' => false,
            'message' => 'Impossible de vérifier le paiement.',
        ];
    }

    protected function verifyStripePayment(string $paymentIntentId): array
    {
        \Stripe\Stripe::setApiKey($this->stripeSecret);

        try {
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status === 'succeeded') {
                return [
                    'success' => true,
                    'status' => 'completed',
                    'amount' => $paymentIntent->amount / 100,
                ];
            }

            return [
                'success' => false,
                'status' => $paymentIntent->status,
                'message' => 'Le paiement n\'a pas été complété.',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Erreur lors de la vérification: ' . $e->getMessage(),
            ];
        }
    }

    protected function verifyMobileMoneyPayment(string $transactionId): array
    {
        // Simulation - À adapter selon votre provider
        // Exemple:
        // $response = Http::get("https://api.mobilemoney-provider.com/payments/{$transactionId}");
        // return [
        //     'success' => $response->json('status') === 'SUCCESS',
        //     'status' => $response->json('status'),
        // ];

        // Pour la simulation, on retourne toujours succès
        return [
            'success' => true,
            'status' => 'completed',
        ];
    }
}