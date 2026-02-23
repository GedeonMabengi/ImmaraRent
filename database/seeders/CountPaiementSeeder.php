<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PropertyType;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Rental;
use App\Models\Payment;
use App\Models\RentalInstallment;

class CountPaiementSeeder extends Seeder
{
    public function run(): void
    {
        // ===============================
        // 1️⃣ USERS
        // ===============================

        $bailleur = User::create([
            'name' => 'Bailleur Test',
            'email' => 'bailleur@test.com',
            'password' => Hash::make('password'),
            'role' => 'bailleur',
            'is_active' => true,
        ]);

        $tenantUser = User::create([
            'name' => 'Locataire Test',
            'email' => 'locataire@test.com',
            'password' => Hash::make('password'),
            'role' => 'locataire',
            'is_active' => true,
        ]);

        // ===============================
        // 2️⃣ PROPERTY TYPE
        // ===============================

        $type = PropertyType::create([
            'name' => 'Appartement',
            'slug' => 'appartement',
            'description' => 'Appartement résidentiel',
        ]);

        // ===============================
        // 3️⃣ PROPERTY
        // ===============================

        $property = Property::create([
            'name' => 'Appartement Centre Ville',
            'description' => 'Bel appartement meublé',
            'property_type_id' => $type->id,
            'user_id' => $bailleur->id,
            'address' => '123 Rue Principale',
            'city' => 'Paris',
            'postal_code' => '75000',
            'country' => 'France',
            'is_for_rent' => true,
            'status' => 'rented',
            'surface' => 75,
            'rooms' => 3,
        ]);

        // ===============================
        // 4️⃣ TENANT
        // ===============================

        $tenant = Tenant::create([
            'created_by' => $bailleur->id,
            'user_id' => $tenantUser->id,
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'locataire@test.com',
            'phone' => '0600000000',
            'city' => 'Paris',
        ]);

        // ===============================
        // 5️⃣ RENTAL
        // ===============================

        $rental = Rental::create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => Carbon::now()->subMonths(4),
            'rent_amount' => 800,
            'deposit_amount' => 800,
            'payment_frequency' => 'monthly',
            'status' => 'active',
        ]);

        // ===============================
        // 6️⃣ INSTALLMENTS (4 mois)
        // ===============================

        // Mois -3 → payé
        $installment1 = RentalInstallment::create([
            'rental_id' => $rental->id,
            'due_date' => Carbon::now()->subMonths(3)->endOfMonth(),
            'amount_due' => 800,
            'status' => 'paid',
        ]);

        // Mois -2 → EN RETARD
        RentalInstallment::create([
            'rental_id' => $rental->id,
            'due_date' => Carbon::now()->subMonths(2)->endOfMonth(),
            'amount_due' => 800,
            'status' => 'pending',
        ]);

        // Mois -1 → EN RETARD
        RentalInstallment::create([
            'rental_id' => $rental->id,
            'due_date' => Carbon::now()->subMonths(1)->endOfMonth(),
            'amount_due' => 800,
            'status' => 'pending',
        ]);

        // Mois actuel → à venir
        RentalInstallment::create([
            'rental_id' => $rental->id,
            'due_date' => Carbon::now()->endOfMonth(),
            'amount_due' => 800,
            'status' => 'pending',
        ]);

        // ===============================
        // 7️⃣ PAYMENT (pour le mois payé)
        // ===============================

        $payment = Payment::create([
            'rental_id' => $rental->id,
            'user_id' => $bailleur->id,
            'payer_name' => 'Jean Dupont',
            'amount' => 800,
            'payment_date' => Carbon::now()->subMonths(3)->endOfMonth(),
            'payment_method' => 'virement',
            'status' => 'confirmed',
        ]);

        $installment1->update([
            'payment_id' => $payment->id
        ]);
    }
}
