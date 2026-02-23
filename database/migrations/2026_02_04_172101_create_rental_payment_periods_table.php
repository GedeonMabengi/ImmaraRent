<?php

// database/migrations/2024_01_01_000014_create_rental_payment_periods_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_payment_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');
            $table->date('due_date'); // Date d'échéance
            $table->decimal('expected_amount', 12, 2); // Montant attendu
            $table->enum('status', ['pending', 'paid', 'partial', 'late', 'cancelled'])->default('pending');
            $table->foreignId('payment_id')->nullable()->constrained()->onDelete('set null'); // Lien vers le paiement
            $table->decimal('paid_amount', 12, 2)->default(0); // Montant déjà payé pour cette période
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['rental_id', 'due_date']);
            $table->index(['status', 'due_date']); // Pour les requêtes de paiements en retard
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_payment_periods');
    }
};