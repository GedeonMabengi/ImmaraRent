<?php
// app/Http/Controllers/Locataire/RentalRequestController.php

namespace App\Http\Controllers\Locataire;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\RentalRequest;
use App\Models\Tenant;
use App\Notifications\NewRentalRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        $requests = RentalRequest::whereIn('tenant_id', $tenantIds)
            ->with(['property.owner', 'property.propertyType'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('locataire.rentals-request.index', compact('requests'));
    }

    public function availableProperties(Request $request)
    {
        $query = Property::where('is_for_rent', true)
            ->where('status', 'available')
            ->with(['propertyType', 'owner']);

        // Filtres
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->property_type_id);
        }

        if ($request->filled('min_surface')) {
            $query->where('surface', '>=', $request->min_surface);
        }

        if ($request->filled('max_surface')) {
            $query->where('surface', '<=', $request->max_surface);
        }

        $properties = $query->paginate(12);

        $propertyTypes = \App\Models\PropertyType::where('is_active', true)->get();

        return view('locataire.rentals-request.available-properties', compact('properties', 'propertyTypes'));
    }

    public function create(Property $property)
    {
        $user = Auth::user();

        if (!$property->isAvailable()) {
            return back()->with('error', 'Ce bien n\'est pas disponible à la location.');
        }

        $tenantProfiles = $user->tenantProfiles()->with('creator')->get();

        if ($tenantProfiles->isEmpty()) {
            return redirect()->route('locataire.profile')
                ->with('error', 'Vous devez avoir un profil locataire pour faire une demande de location.');
        }

        return view('locataire.rentals-request.create', compact('property', 'tenantProfiles'));
    }

    public function store(Request $request, Property $property)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$property->isAvailable()) {
            return back()->with('error', 'Ce bien n\'est plus disponible.');
        }

        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id|in:' . $tenantIds->implode(','),
            'message' => 'nullable|string|max:2000',
            'proposed_rent' => 'nullable|numeric|min:0',
            'desired_start_date' => 'nullable|date|after_or_equal:today',
        ]);

        // Vérifier s'il y a déjà une demande en attente pour ce bien
        $existingRequest = RentalRequest::where('property_id', $property->id)
            ->where('tenant_id', $validated['tenant_id'])
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return back()->with('error', 'Vous avez déjà une demande en attente pour ce bien.');
        }

        DB::beginTransaction();
        try {
            $rentalRequest = RentalRequest::create([
                'property_id' => $property->id,
                'tenant_id' => $validated['tenant_id'],
                'message' => $validated['message'],
                'proposed_rent' => $validated['proposed_rent'],
                'desired_start_date' => $validated['desired_start_date'],
                'status' => 'pending',
            ]);

            // Notifier le bailleur
            $property->owner->notify(new NewRentalRequestNotification($rentalRequest));

            DB::commit();

            return redirect()->route('locataire.rental-requests.index')
                ->with('success', 'Votre demande de location a été envoyée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de l\'envoi de la demande.');
        }
    }

    public function cancel(RentalRequest $rentalRequest)
    {
        $user = Auth::user();
        $tenantIds = $user->tenantProfiles()->pluck('id');

        if (!$tenantIds->contains($rentalRequest->tenant_id)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($rentalRequest->status !== 'pending') {
            return back()->with('error', 'Cette demande ne peut plus être annulée.');
        }

        $rentalRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'La demande de location a été annulée.');
    }
}
