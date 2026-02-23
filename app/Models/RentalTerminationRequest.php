<?php
// app/Models/RentalTerminationRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalTerminationRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'requested_by',
        'requested_end_date',
        'reason',
        'status',
        'response_message',
        'responded_at',
    ];

    protected $casts = [
        'requested_end_date' => 'date',
        'responded_at' => 'datetime',
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}