<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rental_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');

            $table->date('due_date'); // date d’échéance
            $table->decimal('amount_due', 10, 2);

            $table->enum('status', [
                'pending',     // en attente
                'paid',        // payé
                'late',        // en retard
                'cancelled'
            ])->default('pending');

            $table->foreignId('payment_id')->nullable()
                ->constrained()
                ->onDelete('set null');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_installments');
    }
};
