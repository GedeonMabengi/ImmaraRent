<?php
// app/Models/RentalRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'tenant_id',
        'message',
        'proposed_rent',
        'desired_start_date',
        'status',
        'response_message',
        'responded_at',
    ];

    protected $casts = [
        'proposed_rent' => 'decimal:2',
        'desired_start_date' => 'date',
        'responded_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}