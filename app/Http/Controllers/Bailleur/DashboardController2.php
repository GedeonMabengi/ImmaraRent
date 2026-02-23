<?php

namespace App\Http\Controllers\Bailleur;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Rental;
use App\Models\Tenant;
use App\Models\RentalPaymentSchedule;
use Illuminate\Support\Carbon;

class DashboardController2 extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Calcul des paiements en attente
        $pendingPaymentsCount = RentalPaymentSchedule::whereHas('rental.property', fn($q) => $q->ownedBy($user->id))
            ->where('status', 'pending')
            ->where('due_date', '<=', now())
            ->count();
            
        // Paiements en retard
        $overduePaymentsCount = RentalPaymentSchedule::whereHas('rental.property', fn($q) => $q->ownedBy($user->id))
            ->where('status', 'overdue')
            ->count();
            
        // Total des paiements en attente (pending + overdue)
        $totalPendingPayments = $pendingPaymentsCount + $overduePaymentsCount;
        
        // Montant total des paiements en attente
        $totalPendingAmount = RentalPaymentSchedule::whereHas('rental.property', fn($q) => $q->ownedBy($user->id))
            ->whereIn('status', ['pending', 'overdue'])
            ->where('due_date', '<=', now())
            ->sum('amount_due');

        $stats = [
            'total_properties' => Property::ownedBy($user->id)->count(),
            'rented_properties' => Property::ownedBy($user->id)->rented()->count(),
            'available_properties' => Property::ownedBy($user->id)->available()->count(),
            'total_tenants' => Tenant::ownedBy($user->id)->count(),
            'active_rentals' => Rental::whereHas('property', fn($q) => $q->ownedBy($user->id))
                                      ->active()->count(),
            'pending_payments' => $totalPendingPayments,
            'overdue_payments' => $overduePaymentsCount,
            'pending_amount' => $totalPendingAmount,
        ];

        $recentProperties = Property::ownedBy($user->id)
            ->with('propertyType')
            ->latest()
            ->take(5)
            ->get();

        $activeRentals = Rental::whereHas('property', fn($q) => $q->ownedBy($user->id))
            ->active()
            ->with(['property', 'tenant'])
            ->latest()
            ->take(5)
            ->get();

        // Récupérer les paiements en retard récents
        $overduePayments = RentalPaymentSchedule::whereHas('rental.property', fn($q) => $q->ownedBy($user->id))
            ->where('status', 'overdue')
            ->with(['rental.property', 'rental.tenant'])
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $avocats = $user->getActiveAvocats();

        return view('bailleur.dashboard', compact(
            'stats', 
            'recentProperties', 
            'activeRentals', 
            'avocats',
            'overduePayments'
        ));
    }
}