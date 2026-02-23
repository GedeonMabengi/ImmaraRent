<?php
// app/Http/Controllers/Locataire/RentalController.php

namespace App\Http\Controllers\Locataire;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\RentalTerminationRequest;
use App\Models\Property;
use App\Notifications\RentalTerminationRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        $query = Rental::whereIn('tenant_id', $tenantIds)
            ->with(['property.owner', 'property.propertyType', 'tenant', 'documents']);

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bailleur_id')) {
            $query->whereHas('property', function ($q) use ($request) {
                $q->where('user_id', $request->bailleur_id);
            });
        }

        $rentals = $query->orderBy('created_at', 'desc')->paginate(10);

        // Liste des bailleurs pour le filtre
        $bailleurs = Property::whereHas('rentals', function ($q) use ($tenantIds) {
            $q->whereIn('tenant_id', $tenantIds);
        })->with('owner')->get()->pluck('owner')->unique('id');

        return view('locataire.rentals.index', compact('rentals', 'bailleurs'));
    }

    public function show(Rental $rental)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        // Vérifier que cette location appartient au locataire connecté
        if (!$tenantIds->contains($rental->tenant_id)) {
            abort(403, 'Accès non autorisé à cette location.');
        }

        $rental->load([
            'property.owner',
            'property.propertyType',
            'tenant',
            'documents',
            'payments' => function ($q) {
                $q->orderBy('payment_date', 'desc');
            },
            'terminationRequests' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }
        ]);

        return view('locataire.rentals.show', compact('rental'));
    }

    public function requestTermination(Request $request, Rental $rental)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($rental->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($rental->status !== 'active') {
            return back()->with('error', 'Cette location n\'est pas active.');
        }

        // Vérifier s'il y a déjà une demande en attente
        if ($rental->pendingTerminationRequest) {
            return back()->with('error', 'Une demande de résiliation est déjà en attente.');
        }

        $validated = $request->validate([
            'requested_end_date' => 'required|date|after:today',
            'reason' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();
        try {
            $terminationRequest = RentalTerminationRequest::create([
                'rental_id' => $rental->id,
                'requested_by' => $user->id,
                'requested_end_date' => $validated['requested_end_date'],
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);

            // Notifier le bailleur
            $bailleur = $rental->property->owner;
            $bailleur->notify(new RentalTerminationRequestNotification($terminationRequest));

            DB::commit();

            return back()->with('success', 'Votre demande de résiliation a été envoyée au bailleur.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de l\'envoi de la demande.');
        }
    }

    public function cancelTerminationRequest(RentalTerminationRequest $request)
    {
        $user = Auth::user();

        if ($request->requested_by !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }

        if ($request->status !== 'pending') {
            return back()->with('error', 'Cette demande ne peut plus être annulée.');
        }

        $request->delete();

        return back()->with('success', 'La demande de résiliation a été annulée.');
    }
}