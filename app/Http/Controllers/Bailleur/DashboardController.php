<?php

namespace App\Http\Controllers\Bailleur;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\RentalInstallment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES GÉNÉRALES
        |--------------------------------------------------------------------------
        */

        $totalProperties = Property::where('user_id', $user->id)->count();

        $availableProperties = Property::where('user_id', $user->id)
            ->where('status', 'available')
            ->count();

        $rentedProperties = Property::where('user_id', $user->id)
            ->where('status', 'rented')
            ->count();

        $totalTenants = Tenant::where('created_by', $user->id)->count();

        $activeRentalsCount = Rental::whereHas('property', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('status', 'active')->count();

        /*
        |--------------------------------------------------------------------------
        | PAIEMENTS EN ATTENTE & RETARD
        |--------------------------------------------------------------------------
        */

        $pendingInstallments = RentalInstallment::whereHas('rental.property', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->get();

        $overdueInstallments = RentalInstallment::whereHas('rental.property', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->with('rental.property', 'rental.tenant')
            ->get();

        $stats = [
            'total_properties'     => $totalProperties,
            'available_properties' => $availableProperties,
            'rented_properties'    => $rentedProperties,
            'total_tenants'        => $totalTenants,
            'active_rentals'       => $activeRentalsCount,

            'pending_payments'     => $pendingInstallments->count(),
            'pending_amount'       => $pendingInstallments->sum('amount_due'),

            'overdue_payments'     => $overdueInstallments->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | LISTES POUR LA VUE
        |--------------------------------------------------------------------------
        */

        $recentProperties = Property::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $activeRentals = Rental::whereHas('property', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'active')
            ->with('property', 'tenant')
            ->take(5)
            ->get();

        $overduePayments = $overdueInstallments;

        $avocats = collect(); // si tu n’as pas encore implémenté

        return view('bailleur.dashboard', compact(
            'stats',
            'recentProperties',
            'activeRentals',
            'overduePayments',
            'avocats'
        ));
    }
}
