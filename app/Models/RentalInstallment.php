<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class RentalInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'due_date',
        'amount_due',
        'status',
        'payment_id',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount_due' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Location liée
     */
    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    /**
     * Paiement réel associé
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Échéances en retard
     */
    public function scopeLate(Builder $query)
    {
        return $query->where('status', 'pending')
                     ->where('due_date', '<', now());
    }

    /**
     * Échéances payées
     */
    public function scopePaid(Builder $query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Échéances à venir (X jours)
     */
    public function scopeUpcoming(Builder $query, int $days = 7)
    {
        return $query->where('status', 'pending')
                     ->whereBetween('due_date', [
                         now(),
                         now()->addDays($days)
                     ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si l’échéance est en retard dynamiquement
     */
    public function getIsLateAttribute(): bool
    {
        return $this->status === 'pending'
            && $this->due_date->isPast();
    }

    /**
     * Nombre de jours de retard
     */
    public function getDaysLateAttribute(): int
    {
        if ($this->is_late) {
            return $this->due_date->diffInDays(now());
        }

        return 0;
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Marquer comme payé
     */
    public function markAsPaid(Payment $payment): void
    {
        $this->update([
            'status' => 'paid',
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Mettre à jour automatiquement les statuts
     * (à utiliser dans un cron si tu veux)
     */
    public static function updateLateStatuses(): void
    {
        static::where('status', 'pending')
            ->where('due_date', '<', now())
            ->update(['status' => 'late']);
    }
}
