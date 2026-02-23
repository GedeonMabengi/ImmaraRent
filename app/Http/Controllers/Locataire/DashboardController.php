<?php
// app/Http/Controllers/Locataire/DashboardController.php

namespace App\Http\Controllers\Locataire;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\RentalRequest;
use App\Models\OnlinePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenantProfiles = $user->tenantProfiles()->with('creator')->get();
        $tenantIds = $tenantProfiles->pluck('id');

        // Statistiques
        $activeRentals = Rental::whereIn('tenant_id', $tenantIds)
            ->where('status', 'active')
            ->count();

        $totalRentals = Rental::whereIn('tenant_id', $tenantIds)->count();

        $pendingRequests = RentalRequest::whereIn('tenant_id', $tenantIds)
            ->where('status', 'pending')
            ->count();

        $totalPaid = Payment::whereHas('rental', function ($query) use ($tenantIds) {
            $query->whereIn('tenant_id', $tenantIds);
        })->where('status', 'confirmed')->sum('amount');

        // Locations actives avec détails
        $rentals = Rental::whereIn('tenant_id', $tenantIds)
            ->where('status', 'active')
            ->with(['property.owner', 'property.propertyType', 'payments'])
            ->get();

        // Calculer les paiements en attente
        $pendingPayments = [];
        foreach ($rentals as $rental) {
            $balance = $rental->balance;
            if ($balance > 0) {
                $pendingPayments[] = [
                    'rental' => $rental,
                    'amount' => $balance,
                ];
            }
        }

        // Derniers paiements
        $recentPayments = Payment::whereHas('rental', function ($query) use ($tenantIds) {
            $query->whereIn('tenant_id', $tenantIds);
        })
            ->where('status', 'confirmed')
            ->orderBy('payment_date', 'desc')
            ->limit(5)
            ->with('rental.property')
            ->get();

        // Demandes de location récentes
        $recentRequests = RentalRequest::whereIn('tenant_id', $tenantIds)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->with('property.owner')
            ->get();

        return view('locataire.dashboard', compact(
            'activeRentals',
            'totalRentals',
            'pendingRequests',
            'totalPaid',
            'rentals',
            'pendingPayments',
            'recentPayments',
            'recentRequests',
            'tenantProfiles'
        ));
    }
}