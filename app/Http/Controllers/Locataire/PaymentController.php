<?php
// app/Http/Controllers/Locataire/PaymentController.php

namespace App\Http\Controllers\Locataire;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\OnlinePayment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $paymentGateway;

    public function __construct(PaymentGatewayService $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function index()
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        $payments = Payment::whereHas('rental', function ($q) use ($tenantIds) {
            $q->whereIn('tenant_id', $tenantIds);
        })
            ->with(['rental.property'])
            ->orderBy('payment_date', 'desc')
            ->paginate(15);

        return view('locataire.payments.index', compact('payments'));
    }

    public function showPaymentForm(Rental $rental)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($rental->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($rental->status !== 'active') {
            return back()->with('error', 'Cette location n\'est pas active.');
        }

        $balance = $rental->balance;
        $rental->load('property.owner', 'tenant');

        return view('locataire.payments.pay', compact('rental', 'balance'));
    }

    public function initiatePayment(Request $request, Rental $rental)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($rental->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:card,mobile_money,bank_transfer',
        ]);

        DB::beginTransaction();
        try {
            // Créer l'enregistrement de paiement en ligne
            $onlinePayment = OnlinePayment::create([
                'rental_id' => $rental->id,
                'tenant_id' => $rental->tenant_id,
                'amount' => $validated['amount'],
                'payment_provider' => $validated['payment_method'] === 'card' ? 'stripe' : 'local_provider',
                'payment_method_type' => $validated['payment_method'],
                'status' => 'pending',
            ]);

            // Initier le paiement avec le provider
            $paymentIntent = $this->paymentGateway->createPaymentIntent(
                $validated['amount'],
                $validated['payment_method'],
                [
                    'rental_id' => $rental->id,
                    'tenant_id' => $rental->tenant_id,
                    'online_payment_id' => $onlinePayment->id,
                ]
            );

            $onlinePayment->update([
                'provider_response' => $paymentIntent,
                'status' => 'processing',
            ]);

            DB::commit();

            // Retourner les informations nécessaires pour le frontend
            return response()->json([
                'success' => true,
                'payment_id' => $onlinePayment->id,
                'client_secret' => $paymentIntent['client_secret'] ?? null,
                'redirect_url' => $paymentIntent['redirect_url'] ?? null,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'initialisation du paiement: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function confirmPayment(Request $request, OnlinePayment $onlinePayment)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($onlinePayment->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        DB::beginTransaction();
        try {
            // Vérifier le statut du paiement avec le provider
            $paymentStatus = $this->paymentGateway->verifyPayment(
                $onlinePayment->transaction_id,
                $onlinePayment->provider_response
            );

            if ($paymentStatus['success']) {
                // Créer l'enregistrement de paiement confirmé
                $payment = Payment::create([
                    'rental_id' => $onlinePayment->rental_id,
                    'user_id' => $onlinePayment->rental->property->user_id, // bailleur
                    'payer_name' => $onlinePayment->tenant->full_name,
                    'payer_phone' => $onlinePayment->tenant->phone,
                    'payer_email' => $onlinePayment->tenant->email,
                    'amount' => $onlinePayment->amount,
                    'payment_date' => now(),
                    'payment_method' => 'online_' . $onlinePayment->payment_method_type,
                    'reference' => $onlinePayment->transaction_id,
                    'notes' => 'Paiement en ligne',
                    'status' => 'confirmed',
                ]);

                $onlinePayment->update([
                    'payment_id' => $payment->id,
                    'status' => 'completed',
                    'completed_at' => now(),
                    'provider_response' => array_merge(
                        $onlinePayment->provider_response ?? [],
                        $paymentStatus
                    ),
                ]);

                DB::commit();

                return redirect()->route('locataire.payments.success', $onlinePayment)
                    ->with('success', 'Paiement effectué avec succès!');
            } else {
                $onlinePayment->update([
                    'status' => 'failed',
                    'provider_response' => array_merge(
                        $onlinePayment->provider_response ?? [],
                        $paymentStatus
                    ),
                ]);

                DB::commit();

                return redirect()->route('locataire.payments.failed', $onlinePayment)
                    ->with('error', 'Le paiement a échoué: ' . ($paymentStatus['message'] ?? 'Erreur inconnue'));
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la confirmation du paiement.');
        }
    }

    public function success(OnlinePayment $onlinePayment)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($onlinePayment->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        $onlinePayment->load('rental.property', 'payment');

        return view('locataire.payments.success', compact('onlinePayment'));
    }

    public function failed(OnlinePayment $onlinePayment)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($onlinePayment->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        $onlinePayment->load('rental.property');

        return view('locataire.payments.failed', compact('onlinePayment'));
    }

    public function history(Rental $rental)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($rental->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        $payments = $rental->payments()
            ->where('status', 'confirmed')
            ->orderBy('payment_date', 'desc')
            ->paginate(15);

        return view('locataire.payments.history', compact('rental', 'payments'));
    }
}