<?php
// database/seeders/RentalPaymentScheduleSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RentalPaymentSchedule;
use App\Models\Rental;
use Carbon\Carbon;

class RentalPaymentScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les données existantes (optionnel)
        RentalPaymentSchedule::truncate();

        // Récupérer deux locations actives pour tester
        $rentals = Rental::active()->take(2)->get();

        if ($rentals->isEmpty()) {
            $this->command->warn('Aucune location active trouvée. Veuillez créer des locations d\'abord.');
            return;
        }

        $this->command->info('Génération des paiements de test pour 2 locations...');

        foreach ($rentals as $index => $rental) {
            $this->createTestPayments($rental, $index + 1);
        }

        $this->command->info('✅ Paiements de test créés avec succès!');
    }

    private function createTestPayments($rental, $rentalNumber): void
    {
        $now = Carbon::now();
        
        // Données de test pour la première location
        if ($rentalNumber === 1) {
            // Paiement en retard (échéance il y a 15 jours)
            RentalPaymentSchedule::create([
                'rental_id' => $rental->id,
                'due_date' => $now->copy()->subDays(15),
                'amount_due' => $rental->rent_amount,
                'status' => 'overdue',
                'notes' => 'Paiement en retard - TEST',
            ]);

            // Paiement à venir (échéance dans 10 jours)
            RentalPaymentSchedule::create([
                'rental_id' => $rental->id,
                'due_date' => $now->copy()->addDays(10),
                'amount_due' => $rental->rent_amount,
                'status' => 'pending',
                'notes' => 'Paiement à venir - TEST',
            ]);

            // Paiement payé (il y a 30 jours)
            RentalPaymentSchedule::create([
                'rental_id' => $rental->id,
                'due_date' => $now->copy()->subDays(30),
                'amount_due' => $rental->rent_amount,
                'status' => 'paid',
                'paid_date' => $now->copy()->subDays(28),
                'amount_paid' => $rental->rent_amount,
                'notes' => 'Paiement effectué - TEST',
            ]);

            $this->command->info("📝 Location #1: {$rental->property->name}");
            $this->command->info("   - 1 paiement en retard (15 jours)");
            $this->command->info("   - 1 paiement à venir (dans 10 jours)");
            $this->command->info("   - 1 paiement payé (il y a 28 jours)");

        } else {
            // Données de test pour la deuxième location
            // Paiement en retard (échéance hier)
            RentalPaymentSchedule::create([
                'rental_id' => $rental->id,
                'due_date' => $now->copy()->subDay(),
                'amount_due' => $rental->rent_amount,
                'status' => 'pending', // Pas encore marqué comme overdue
                'notes' => 'Paiement dû hier - TEST',
            ]);

            // Paiement dans le futur (échéance dans 20 jours)
            RentalPaymentSchedule::create([
                'rental_id' => $rental->id,
                'due_date' => $now->copy()->addDays(20),
                'amount_due' => $rental->rent_amount,
                'status' => 'pending',
                'notes' => 'Prochain paiement - TEST',
            ]);

            $this->command->info("📝 Location #2: {$rental->property->name}");
            $this->command->info("   - 1 paiement dû hier");
            $this->command->info("   - 1 paiement à venir (dans 20 jours)");
        }
    }
}