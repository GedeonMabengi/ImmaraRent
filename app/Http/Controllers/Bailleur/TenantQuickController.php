<?php
// app/Http/Controllers/Bailleur/TenantQuickController.php

namespace App\Http\Controllers\Bailleur;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class TenantQuickController extends Controller
{
    public function create(Request $request)
    {
        $prefill = [
            'redirect_to' => $request->get('redirect_to'),
            'property_id' => $request->get('property_id'),
        ];
        
        return view('bailleur.tenants.quick-create', compact('prefill'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'id_card_number' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        // Génération du mot de passe si non fourni
        $plainPassword = $validated['password'] ?? Str::random(12);
        
        try {
            \DB::beginTransaction();

            // 1. Création de l'utilisateur locataire (même style que AuthController)
            $user = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($plainPassword),
                'role' => 'locataire', // ou 'tenant' selon votre convention
            ]);

            // 2. Création du profil locataire lié
            $tenant = Tenant::create([
                'user_id' => auth()->id(), // Le bailleur propriétaire (pour le scope ownedBy)
                'account_user_id' => $user->id, // L'utilisateur qui peut se connecter
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'id_card_number' => $validated['id_card_number'],
                'notes' => $validated['notes'],
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
            ]);

            \DB::commit();

            // Préparation des credentials pour affichage
            $credentials = [
                'email' => $user->email,
                'password' => $plainPassword,
            ];

            // Redirection avec flash des identifiants (affichage unique)
            $redirectUrl = $request->filled('redirect_to') 
                ? $request->redirect_to 
                : route('bailleur.tenants.show', $tenant);

            return redirect($redirectUrl)
                ->with('success', 'Locataire créé avec succès. Notez bien les identifiants ci-dessous !')
                ->with('tenant_credentials', $credentials);

        } catch (\Exception $e) {
            \DB::rollBack();
            
            return back()
                ->with('error', 'Erreur lors de la création du locataire : ' . $e->getMessage())
                ->withInput();
        }
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $tenants = Tenant::ownedBy(auth()->id())
            ->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            })
            ->with('account') // Relation vers le user
            ->limit(10)
            ->get();

        return response()->json($tenants);
    }
}