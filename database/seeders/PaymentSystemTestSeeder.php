<?php
// database/seeders/PaymentSystemTestSeeder.php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Rental;
use App\Models\RentalPaymentPeriod;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PaymentSystemTestSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Démarrage du seeding du système de paiements...');

        // Création des utilisateurs de test
        $bailleur = $this->createBailleur();
        $this->command->info("Bailleur créé : {$bailleur->email} / password");

        // Création des types de propriétés
        $propertyTypes = $this->createPropertyTypes();

        // Création des biens
        $properties = $this->createProperties($bailleur, $propertyTypes);

        // Création des locataires
        $tenants = $this->createTenants($bailleur);

        // Création des locations avec différents scénarios de paiement
        $this->createRentalsWithPaymentScenarios($properties, $tenants, $bailleur);

        $this->command->info('Seeding terminé avec succès !');
        $this->command->info('Scénarios créés :');
        $this->command->info('- 1 location à jour (tous paiements effectués)');
        $this->command->info('- 1 location avec retard de 15 jours');
        $this->command->info('- 1 location avec retard de 45 jours (2 mois)');
        $this->command->info('- 1 location échéance dans 3 jours');
        $this->command->info('- 1 location échéance dans 10 jours');
        $this->command->info('- 1 location partiellement payée');
        $this->command->info('- 1 location sans aucun paiement (3 mois de retard)');
    }

    private function createBailleur(): User
    {
        return User::firstOrCreate(
            ['email' => 'bailleur@test.com'],
            [
                'name' => 'Jean Dupont',
                'password' => bcrypt('password'),
                'role' => 'bailleur',
                'phone' => '06 12 34 56 78',
                'is_active' => true,
            ]
        );
    }

    private function createPropertyTypes(): array
    {
        $types = [
            ['name' => 'Appartement', 'slug' => 'appartement', 'requires_address' => true],
            ['name' => 'Maison', 'slug' => 'maison', 'requires_address' => true],
            ['name' => 'Studio', 'slug' => 'studio', 'requires_address' => true],
            ['name' => 'Local commercial', 'slug' => 'local-commercial', 'requires_address' => true],
        ];

        $result = [];
        foreach ($types as $type) {
            $result[$type['slug']] = PropertyType::firstOrCreate(
                ['slug' => $type['slug']],
                $type
            );
        }

        return $result;
    }

    private function createProperties(User $bailleur, array $types): array
    {
        $properties = [
            [
                'name' => 'Bel Appartement Paris Centre',
                'type' => 'appartement',
                'city' => 'Paris',
                'rent' => 1200,
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Maison Familiale Lyon',
                'type' => 'maison',
                'city' => 'Lyon',
                'rent' => 1500,
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Studio Étudiant Bordeaux',
                'type' => 'studio',
                'city' => 'Bordeaux',
                'rent' => 600,
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Bureau Centre Ville',
                'type' => 'local-commercial',
                'city' => 'Lille',
                'rent' => 2000,
                'frequency' => 'quarterly',
            ],
            [
                'name' => 'Loft Moderne Marseille',
                'type' => 'appartement',
                'city' => 'Marseille',
                'rent' => 1100,
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Villa avec Piscine Nice',
                'type' => 'maison',
                'city' => 'Nice',
                'rent' => 2500,
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Petit Studio Nantes',
                'type' => 'studio',
                'city' => 'Nantes',
                'rent' => 450,
                'frequency' => 'monthly',
            ],
        ];

        $created = [];
        foreach ($properties as $index => $prop) {
            $created[] = Property::create([
                'name' => $prop['name'],
                'property_type_id' => $types[$prop['type']]->id,
                'user_id' => $bailleur->id,
                'address' => ($index + 1) . ' Rue de la Paix',
                'city' => $prop['city'],
                'postal_code' => '7500' . ($index + 1),
                'country' => 'France',
                'status' => 'rented',
                'is_for_rent' => false,
                'surface' => rand(20, 150),
                'rooms' => rand(1, 5),
            ]);
        }

        return $created;
    }

    private function createTenants(User $bailleur): array
    {
        $tenantsData = [
            ['first_name' => 'Marie', 'last_name' => 'Martin', 'phone' => '06 11 22 33 44'],
            ['first_name' => 'Pierre', 'last_name' => 'Bernard', 'phone' => '06 22 33 44 55'],
            ['first_name' => 'Sophie', 'last_name' => 'Petit', 'phone' => '06 33 44 55 66'],
            ['first_name' => 'Lucas', 'last_name' => 'Robert', 'phone' => '06 44 55 66 77'],
            ['first_name' => 'Emma', 'last_name' => 'Richard', 'phone' => '06 55 66 77 88'],
            ['first_name' => 'Thomas', 'last_name' => 'Durand', 'phone' => '06 66 77 88 99'],
            ['first_name' => 'Julie', 'last_name' => 'Moreau', 'phone' => '06 77 88 99 00'],
        ];

        $created = [];
        foreach ($tenantsData as $data) {
            $created[] = Tenant::create([
                'created_by' => $bailleur->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => strtolower($data['first_name']) . '.' . strtolower($data['last_name']) . '@email.com',
                'phone' => $data['phone'],
                'address' => '10 Rue des Lilas',
                'city' => 'Paris',
                'postal_code' => '75000',
            ]);
        }

        return $created;
    }

    private function createRentalsWithPaymentScenarios(array $properties, array $tenants, User $bailleur): void
    {
        $now = Carbon::now();

        // Scénario 1: Location à jour (tous paiements effectués)
        $this->createScenarioUpToDate($properties[0], $tenants[0], $bailleur, $now);

        // Scénario 2: Retard de 15 jours
        $this->createScenarioLate15Days($properties[1], $tenants[1], $bailleur, $now);

        // Scénario 3: Retard de 45 jours (2 mois impayés)
        $this->createScenarioLate45Days($properties[2], $tenants[2], $bailleur, $now);

        // Scénario 4: Échéance dans 3 jours
        $this->createScenarioDueIn3Days($properties[3], $tenants[3], $bailleur, $now);

        // Scénario 5: Échéance dans 10 jours
        $this->createScenarioDueIn10Days($properties[4], $tenants[4], $bailleur, $now);

        // Scénario 6: Paiement partiel (mois en cours)
        $this->createScenarioPartialPayment($properties[5], $tenants[5], $bailleur, $now);

        // Scénario 7: Aucun paiement depuis 3 mois (retard critique)
        $this->createScenarioNoPayment3Months($properties[6], $tenants[6], $bailleur, $now);
    }

    // Scénario 1: Tout est payé à jour
    private function createScenarioUpToDate(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $rental = $this->createRental($property, $tenant, $now->copy()->subMonths(6), $now->copy()->addMonths(6), 'monthly', $property->surface * 8);

        // Générer les périodes
        $rental->generatePaymentPeriods();

        // Payer toutes les périodes jusqu'à maintenant
        $periods = RentalPaymentPeriod::where('rental_id', $rental->id)
            ->where('due_date', '<=', $now->format('Y-m-d'))
            ->get();

        foreach ($periods as $period) {
            $payment = Payment::create([
                'rental_id' => $rental->id,
                'user_id' => $bailleur->id,
                'payer_name' => $tenant->full_name,
                'payer_phone' => $tenant->phone,
                'amount' => $period->expected_amount,
                'payment_date' => $period->due_date,
                'payment_method' => 'Virement',
                'reference' => 'VIR-' . rand(1000, 9999),
                'status' => 'confirmed',
            ]);

            $period->update([
                'payment_id' => $payment->id,
                'paid_amount' => $period->expected_amount,
                'status' => 'paid',
            ]);
        }
    }

    // Scénario 2: Retard de 15 jours
    private function createScenarioLate15Days(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $rental = $this->createRental($property, $tenant, $now->copy()->subMonths(4), $now->copy()->addMonths(8), 'monthly', $property->surface * 10);

        $rental->generatePaymentPeriods();

        // Payer tous les mois sauf le dernier (il y a 15 jours)
        $periods = RentalPaymentPeriod::where('rental_id', $rental->id)
            ->where('due_date', '<', $now->copy()->subDays(15)->format('Y-m-d'))
            ->get();

        foreach ($periods as $period) {
            $payment = Payment::create([
                'rental_id' => $rental->id,
                'user_id' => $bailleur->id,
                'payer_name' => $tenant->full_name,
                'amount' => $period->expected_amount,
                'payment_date' => $period->due_date,
                'payment_method' => 'Espèces',
                'status' => 'confirmed',
            ]);

            $period->update([
                'payment_id' => $payment->id,
                'paid_amount' => $period->expected_amount,
                'status' => 'paid',
            ]);
        }
        // Le mois actuel (il y a 15 jours) reste en pending
    }

    // Scénario 3: Retard de 45 jours (2 mois impayés)
    private function createScenarioLate45Days(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $rental = $this->createRental($property, $tenant, $now->copy()->subMonths(8), $now->copy()->addMonths(4), 'monthly', $property->surface * 12);

        $rental->generatePaymentPeriods();

        // Payer seulement jusqu'à il y a 3 mois
        $periods = RentalPaymentPeriod::where('rental_id', $rental->id)
            ->where('due_date', '<', $now->copy()->subDays(75)->format('Y-m-d'))
            ->get();

        foreach ($periods as $period) {
            $payment = Payment::create([
                'rental_id' => $rental->id,
                'user_id' => $bailleur->id,
                'payer_name' => $tenant->full_name,
                'amount' => $period->expected_amount,
                'payment_date' => $period->due_date,
                'payment_method' => 'Chèque',
                'reference' => 'CHQ-' . rand(1000, 9999),
                'status' => 'confirmed',
            ]);

            $period->update([
                'payment_id' => $payment->id,
                'paid_amount' => $period->expected_amount,
                'status' => 'paid',
            ]);
        }
        // Les 2 derniers mois restent impayés (retard de 45 jours et 15 jours)
    }

    // Scénario 4: Échéance dans 3 jours
    private function createScenarioDueIn3Days(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        // Location commençant dans 3 jours
        $startDate = $now->copy()->subDays(27); // Commencé il y a 27 jours, donc échéance dans 3 jours
        
        $rental = $this->createRental($property, $tenant, $startDate, $now->copy()->addYear(), 'quarterly', 2000);

        $rental->generatePaymentPeriods();
        // Premier paiement prévu dans 3 jours, aucun paiement encore
    }

    // Scénario 5: Échéance dans 10 jours
    private function createScenarioDueIn10Days(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $startDate = $now->copy()->subDays(20); // Commencé il y a 20 jours
        
        $rental = $this->createRental($property, $tenant, $startDate, $now->copy()->addYear(), 'monthly', 1100);

        $rental->generatePaymentPeriods();
        // Premier paiement prévu dans 10 jours
    }

    // Scénario 6: Paiement partiel
    private function createScenarioPartialPayment(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $rental = $this->createRental($property, $tenant, $now->copy()->subMonths(2), $now->copy()->addMonths(10), 'monthly', 2500);

        $rental->generatePaymentPeriods();

        // Payer le premier mois complet
        $firstPeriod = RentalPaymentPeriod::where('rental_id', $rental->id)
            ->orderBy('due_date', 'asc')
            ->first();

        $payment1 = Payment::create([
            'rental_id' => $rental->id,
            'user_id' => $bailleur->id,
            'payer_name' => $tenant->full_name,
            'amount' => $firstPeriod->expected_amount,
            'payment_date' => $firstPeriod->due_date,
            'payment_method' => 'Virement',
            'status' => 'confirmed',
        ]);

        $firstPeriod->update([
            'payment_id' => $payment1->id,
            'paid_amount' => $firstPeriod->expected_amount,
            'status' => 'paid',
        ]);

        // Deuxième mois: paiement partiel (seulement 1000 sur 2500)
        $secondPeriod = RentalPaymentPeriod::where('rental_id', $rental->id)
            ->orderBy('due_date', 'asc')
            ->skip(1)
            ->first();

        $payment2 = Payment::create([
            'rental_id' => $rental->id,
            'user_id' => $bailleur->id,
            'payer_name' => $tenant->full_name,
            'amount' => 1000,
            'payment_date' => $secondPeriod->due_date,
            'payment_method' => 'Espèces',
            'status' => 'confirmed',
        ]);

        $secondPeriod->update([
            'payment_id' => $payment2->id,
            'paid_amount' => 1000,
            'status' => 'partial',
        ]);
    }

    // Scénario 7: Aucun paiement depuis 3 mois (crise)
    private function createScenarioNoPayment3Months(Property $property, Tenant $tenant, User $bailleur, Carbon $now): void
    {
        $rental = $this->createRental($property, $tenant, $now->copy()->subMonths(4), $now->copy()->addMonths(8), 'monthly', 450);

        $rental->generatePaymentPeriods();
        // Aucun paiement créé, donc tous les 4 mois sont en pending (3 mois de retard)
    }

    private function createRental(Property $property, Tenant $tenant, Carbon $startDate, Carbon $endDate, string $frequency, float $rentAmount): Rental
    {
        return Rental::create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'rent_amount' => $rentAmount,
            'deposit_amount' => $rentAmount * 2,
            'payment_frequency' => $frequency,
            'status' => 'active',
        ]);
    }
}