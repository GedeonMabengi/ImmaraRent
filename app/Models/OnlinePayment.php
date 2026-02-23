<?php
// app/Models/OnlinePayment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OnlinePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'tenant_id',
        'payment_id',
        'amount',
        'transaction_id',
        'payment_provider',
        'payment_method_type',
        'status',
        'provider_response',
        'completed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'provider_response' => 'array',
        'completed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->transaction_id)) {
                $model->transaction_id = 'TXN-' . strtoupper(Str::random(16));
            }
        });
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }


    /**
     * Génère un ID de transaction unique
     */
    public static function generateTransactionId(): string
    {
        return 'TXN-' . strtoupper(Str::random(16));
    }

}