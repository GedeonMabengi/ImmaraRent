<?php
// database/seeders/CompleteDatabaseSeeder.php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\BailleurAvocat;
use App\Models\Document;
use App\Models\Notification;
use App\Models\OnlinePayment;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\Rental;
use App\Models\RentalPaymentPeriod;
use App\Models\RentalRequest;
use App\Models\RentalTerminationRequest;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CompleteDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Création de 2 enregistrements par table...');

        $now = Carbon::now();

        // 1. USERS (2 bailleurs, 2 avocats, 2 locataires, 2 admins)
        $this->command->info('Création des utilisateurs...');
        
        $admin1 = User::create([
            'name' => 'Admin Principal',
            'email' => 'admin1@gestion.com',
            'password' => Hash::make('password'),
            'phone' => '06 00 00 00 01',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $admin2 = User::create([
            'name' => 'Admin Secondaire',
            'email' => 'admin2@gestion.com',
            'password' => Hash::make('password'),
            'phone' => '06 00 00 00 02',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $bailleur1 = User::create([
            'name' => 'Jean Dupont',
            'email' => 'bailleur1@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 11 11 11 11',
            'role' => 'bailleur',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $bailleur2 = User::create([
            'name' => 'Marie Martin',
            'email' => 'bailleur2@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 22 22 22 22',
            'role' => 'bailleur',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $avocat1 = User::create([
            'name' => 'Maître Pierre Bernard',
            'email' => 'avocat1@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 33 33 33 33',
            'role' => 'avocat',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $avocat2 = User::create([
            'name' => 'Maître Sophie Petit',
            'email' => 'avocat2@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 44 44 44 44',
            'role' => 'avocat',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $locataireUser1 = User::create([
            'name' => 'Lucas Robert',
            'email' => 'locataire1@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 55 55 55 55',
            'role' => 'locataire',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        $locataireUser2 = User::create([
            'name' => 'Emma Richard',
            'email' => 'locataire2@email.com',
            'password' => Hash::make('password'),
            'phone' => '06 66 66 66 66',
            'role' => 'locataire',
            'is_active' => true,
            'email_verified_at' => $now,
        ]);

        // 2. PROPERTY_TYPES (2 types)
        $this->command->info('Création des types de propriétés...');
        
        $typeAppart = PropertyType::create([
            'name' => 'Appartement',
            'slug' => 'appartement',
            'description' => 'Logement en immeuble collectif',
            'requires_address' => true,
            'is_active' => true,
        ]);

        $typeMaison = PropertyType::create([
            'name' => 'Maison',
            'slug' => 'maison',
            'description' => 'Logement individuel',
            'requires_address' => true,
            'is_active' => true,
        ]);

        // 3. PROPERTIES (2 biens - 1 par bailleur)
        $this->command->info('Création des biens...');
        
        $property1 = Property::create([
            'name' => 'Bel Appartement Paris Centre',
            'description' => 'Superbe T3 de 65m² avec balcon',
            'property_type_id' => $typeAppart->id,
            'user_id' => $bailleur1->id,
            'address' => '15 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75002',
            'country' => 'France',
            'is_for_rent' => true,
            'status' => 'rented',
            'surface' => 65.50,
            'rooms' => 3,
        ]);

        $property2 = Property::create([
            'name' => 'Maison Familiale Lyon',
            'description' => 'Maison 5 pièces avec jardin',
            'property_type_id' => $typeMaison->id,
            'user_id' => $bailleur2->id,
            'address' => '8 Avenue des Lys',
            'city' => 'Lyon',
            'postal_code' => '69003',
            'country' => 'France',
            'is_for_rent' => true,
            'status' => 'rented',
            'surface' => 120.00,
            'rooms' => 5,
        ]);

        // 4. BAILLEUR_AVOCAT (2 relations)
        $this->command->info('Création des relations bailleur-avocat...');
        
        BailleurAvocat::create([
            'bailleur_id' => $bailleur1->id,
            'avocat_id' => $avocat1->id,
            'is_active' => true,
        ]);

        BailleurAvocat::create([
            'bailleur_id' => $bailleur2->id,
            'avocat_id' => $avocat2->id,
            'is_active' => true,
        ]);

        // 5. TENANTS (2 locataires)
        $this->command->info('Création des locataires...');
        
        $tenant1 = Tenant::create([
            'created_by' => $bailleur1->id,
            'user_id' => $locataireUser1->id,
            'first_name' => 'Lucas',
            'last_name' => 'Robert',
            'email' => 'locataire1@email.com',
            'phone' => '06 55 55 55 55',
            'address' => '10 Rue des Lilas',
            'city' => 'Paris',
            'postal_code' => '75010',
            'id_card_number' => 'ID123456789',
            'notes' => 'Locataire sérieux, recommandé',
        ]);

        $tenant2 = Tenant::create([
            'created_by' => $bailleur2->id,
            'user_id' => $locataireUser2->id,
            'first_name' => 'Emma',
            'last_name' => 'Richard',
            'email' => 'locataire2@email.com',
            'phone' => '06 66 66 66 66',
            'address' => '25 Boulevard Voltaire',
            'city' => 'Lyon',
            'postal_code' => '69011',
            'id_card_number' => 'ID987654321',
            'notes' => 'Première location',
        ]);

        // 6. RENTALS (2 locations actives)
        $this->command->info('Création des locations...');
        
        $rental1 = Rental::create([
            'property_id' => $property1->id,
            'tenant_id' => $tenant1->id,
            'start_date' => $now->copy()->subMonths(3),
            'end_date' => $now->copy()->addYear(),
            'rent_amount' => 1200.00,
            'deposit_amount' => 2400.00,
            'payment_frequency' => 'monthly',
            'status' => 'active',
            'notes' => 'Location meublée',
        ]);

        $rental2 = Rental::create([
            'property_id' => $property2->id,
            'tenant_id' => $tenant2->id,
            'start_date' => $now->copy()->subMonths(2),
            'end_date' => $now->copy()->addMonths(10),
            'rent_amount' => 1500.00,
            'deposit_amount' => 3000.00,
            'payment_frequency' => 'monthly',
            'status' => 'active',
            'notes' => 'Location vide',
        ]);

        // 7. RENTAL_PAYMENT_PERIODS (2 périodes par location = 4 total)
        $this->command->info('Création des périodes de paiement...');
        
        // Pour rental1 : 3 mois de location = 3 périodes, mais on en crée 2 pour l'exemple
        $period1 = RentalPaymentPeriod::create([
            'rental_id' => $rental1->id,
            'due_date' => $now->copy()->subMonths(2),
            'expected_amount' => 1200.00,
            'status' => 'paid',
            'paid_amount' => 1200.00,
        ]);

        $period2 = RentalPaymentPeriod::create([
            'rental_id' => $rental1->id,
            'due_date' => $now->copy()->subMonth(),
            'expected_amount' => 1200.00,
            'status' => 'paid',
            'paid_amount' => 1200.00,
        ]);

        // Pour rental2 : 2 mois, 1 payé, 1 en retard
        $period3 = RentalPaymentPeriod::create([
            'rental_id' => $rental2->id,
            'due_date' => $now->copy()->subMonth(),
            'expected_amount' => 1500.00,
            'status' => 'paid',
            'paid_amount' => 1500.00,
        ]);

        $period4 = RentalPaymentPeriod::create([
            'rental_id' => $rental2->id,
            'due_date' => $now->copy()->subDays(5), // Retard de 5 jours
            'expected_amount' => 1500.00,
            'status' => 'pending',
            'paid_amount' => 0,
        ]);

        // 8. PAYMENTS (2 paiements)
        $this->command->info('Création des paiements...');
        
        $payment1 = Payment::create([
            'rental_id' => $rental1->id,
            'user_id' => $bailleur1->id,
            'payer_name' => 'Lucas Robert',
            'payer_phone' => '06 55 55 55 55',
            'payer_email' => 'locataire1@email.com',
            'amount' => 1200.00,
            'payment_date' => $now->copy()->subMonths(2),
            'payment_method' => 'Virement bancaire',
            'reference' => 'VIR-2024-001',
            'notes' => 'Paiement du premier mois',
            'status' => 'confirmed',
        ]);

        $payment2 = Payment::create([
            'rental_id' => $rental1->id,
            'user_id' => $bailleur1->id,
            'payer_name' => 'Lucas Robert',
            'payer_phone' => '06 55 55 55 55',
            'payer_email' => 'locataire1@email.com',
            'amount' => 1200.00,
            'payment_date' => $now->copy()->subMonth(),
            'payment_method' => 'Virement bancaire',
            'reference' => 'VIR-2024-002',
            'notes' => 'Paiement du deuxième mois',
            'status' => 'confirmed',
        ]);

        // Mettre à jour les périodes avec les paiements
        $period1->update(['payment_id' => $payment1->id]);
        $period2->update(['payment_id' => $payment2->id]);

        // 9. DOCUMENTS (2 documents)
        $this->command->info('Création des documents...');
        
        Document::create([
            'rental_id' => $rental1->id,
            'name' => 'Contrat de location signé',
            'original_name' => 'contrat_location.pdf',
            'file_path' => 'documents/rental_1/contrat.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 1024576,
            'document_type' => 'lease_contract',
            'uploaded_by' => $bailleur1->id,
        ]);

        Document::create([
            'rental_id' => $rental2->id,
            'name' => 'État des lieux entrée',
            'original_name' => 'etat_lieux.pdf',
            'file_path' => 'documents/rental_2/etat_lieux.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 2048576,
            'document_type' => 'inventory',
            'uploaded_by' => $bailleur2->id,
        ]);

        // 10. RENTAL_REQUESTS (2 demandes)
        $this->command->info('Création des demandes de location...');
        
        RentalRequest::create([
            'property_id' => $property1->id,
            'tenant_id' => $tenant2->id, // Emma veut l'appartement de Paris
            'message' => 'Je suis très intéressée par ce bien, puis-je le visiter?',
            'proposed_rent' => 1150.00,
            'desired_start_date' => $now->copy()->addMonth(),
            'status' => 'pending',
        ]);

        RentalRequest::create([
            'property_id' => $property2->id,
            'tenant_id' => $tenant1->id, // Lucas veut la maison de Lyon
            'message' => 'Cette maison correspond parfaitement à mes besoins',
            'proposed_rent' => 1500.00,
            'desired_start_date' => $now->copy()->addWeeks(2),
            'status' => 'approved',
            'response_message' => 'Votre dossier est accepté',
            'responded_at' => $now->copy()->subDays(2),
        ]);

        // 11. RENTAL_TERMINATION_REQUESTS (2 demandes de résiliation)
        $this->command->info('Création des demandes de résiliation...');
        
        // Créons d'abord une location terminée pour la résiliation
        $oldRental = Rental::create([
            'property_id' => $property1->id,
            'tenant_id' => $tenant2->id,
            'start_date' => $now->copy()->subYear(),
            'end_date' => $now->copy()->addMonth(),
            'rent_amount' => 1000.00,
            'deposit_amount' => 2000.00,
            'payment_frequency' => 'monthly',
            'status' => 'active',
        ]);

        RentalTerminationRequest::create([
            'rental_id' => $oldRental->id,
            'requested_by' => $tenant2->user_id,
            'requested_end_date' => $now->copy()->addWeeks(2),
            'reason' => 'Déménagement pour raison professionnelle',
            'status' => 'pending',
        ]);

        RentalTerminationRequest::create([
            'rental_id' => $rental1->id,
            'requested_by' => $bailleur1->id,
            'requested_end_date' => $now->copy()->addMonths(3),
            'reason' => 'Vente du bien',
            'status' => 'rejected',
            'response_message' => 'Le bail est encore valide pour 6 mois',
            'responded_at' => $now->copy()->subDays(5),
        ]);

        // 12. ONLINE_PAYMENTS (2 paiements en ligne)
        $this->command->info('Création des paiements en ligne...');
        
        OnlinePayment::create([
            'rental_id' => $rental1->id,
            'tenant_id' => $tenant1->id,
            'payment_id' => $payment1->id,
            'amount' => 1200.00,
            'transaction_id' => 'TXN-' . Str::random(10),
            'payment_provider' => 'stripe',
            'payment_method_type' => 'card',
            'status' => 'completed',
            'provider_response' => json_encode(['id' => 'pi_123456']),
            'completed_at' => $now->copy()->subMonths(2),
        ]);

        OnlinePayment::create([
            'rental_id' => $rental2->id,
            'tenant_id' => $tenant2->id,
            'payment_id' => null,
            'amount' => 1500.00,
            'transaction_id' => 'TXN-' . Str::random(10),
            'payment_provider' => 'paypal',
            'payment_method_type' => 'paypal_balance',
            'status' => 'pending',
            'provider_response' => null,
            'completed_at' => null,
        ]);

        // 13. ACTIVITY_LOGS (2 logs)
        $this->command->info('Création des logs d\'activité...');
        
        ActivityLog::create([
            'user_id' => $bailleur1->id,
            'action' => 'rental_started',
            'model_type' => 'App\Models\Rental',
            'model_id' => $rental1->id,
            'old_values' => null,
            'new_values' => json_encode(['start_date' => $rental1->start_date, 'tenant' => $tenant1->full_name]),
            'ip_address' => '127.0.0.1',
        ]);

        ActivityLog::create([
            'user_id' => $bailleur2->id,
            'action' => 'payment_received',
            'model_type' => 'App\Models\Payment',
            'model_id' => $payment1->id,
            'old_values' => json_encode(['status' => 'pending']),
            'new_values' => json_encode(['status' => 'confirmed', 'amount' => 1200.00]),
            'ip_address' => '192.168.1.1',
        ]);

        // 14. NOTIFICATIONS (2 notifications)
        $this->command->info('Création des notifications...');
        
        Notification::create([
            'id' => Str::uuid(),
            'type' => 'App\Notifications\NewRentalRequest',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $bailleur1->id,
            'data' => json_encode(['rental_request_id' => 1, 'message' => 'Nouvelle demande de location']),
            'read_at' => null,
            'emailed_at' => $now,
        ]);

        Notification::create([
            'id' => Str::uuid(),
            'type' => 'App\Notifications\PaymentReceived',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $bailleur1->id,
            'data' => json_encode(['payment_id' => $payment1->id, 'amount' => 1200.00]),
            'read_at' => $now->copy()->subDays(5),
            'emailed_at' => $now->copy()->subDays(5),
        ]);

        $this->command->info('✅ Seeding terminé avec succès!');
        $this->command->info('');
        $this->command->info('📊 Récapitulatif:');
        $this->command->info('- Utilisateurs: 8 (2 admin, 2 bailleur, 2 avocat, 2 locataire)');
        $this->command->info('- PropertyTypes: 2');
        $this->command->info('- Properties: 2');
        $this->command->info('- BailleurAvocat: 2');
        $this->command->info('- Tenants: 2');
        $this->command->info('- Rentals: 3 (2 actives + 1 ancienne pour résiliation)');
        $this->command->info('- RentalPaymentPeriods: 4');
        $this->command->info('- Payments: 2');
        $this->command->info('- Documents: 2');
        $this->command->info('- RentalRequests: 2');
        $this->command->info('- RentalTerminationRequests: 2');
        $this->command->info('- OnlinePayments: 2');
        $this->command->info('- ActivityLogs: 2');
        $this->command->info('- Notifications: 2');
        $this->command->info('');
        $this->command->info('🔑 Identifiants de test:');
        $this->command->info('Bailleur 1: bailleur1@email.com / password');
        $this->command->info('Bailleur 2: bailleur2@email.com / password');
        $this->command->info('Admin: admin1@gestion.com / password');
    }
}