<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');
            $table->date('due_date'); // Date d'échéance du paiement
            $table->decimal('amount_due', 12, 2); // Montant attendu
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->foreignId('payment_id')->nullable()->constrained()->onDelete('set null'); // Lien vers le paiement effectué
            $table->date('paid_date')->nullable(); // Date du paiement effectif
            $table->decimal('amount_paid', 12, 2)->nullable(); // Montant payé (peut différer)
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['rental_id', 'due_date']);
            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_payment_schedules');
    }
};