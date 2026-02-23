<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalPaymentSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'due_date',
        'amount_due',
        'status',
        'payment_id',
        'paid_date',
        'amount_paid',
        'notes'
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2'
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                     ->orWhere(function ($q) {
                         $q->where('status', 'pending')
                           ->where('due_date', '<', now());
                     });
    }
}