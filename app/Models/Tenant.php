<?php
// app/Models/Tenant.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', // Bailleur propriétaire
        'account_user_id', // Compte locataire pour connexion
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'id_card_number',
        'notes',
    ];

    // Relations
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function activeRentals(): HasMany
    {
        return $this->hasMany(Rental::class)->where('status', 'active');
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->postal_code,
            $this->city,
        ]);

        return implode(', ', $parts);
    }

    // Scopes
    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Bailleur qui a créé ce locataire
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Compte utilisateur associé (pour connexion)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rentalRequests()
    {
        return $this->hasMany(RentalRequest::class);
    }

    public function onlinePayments()
    {
        return $this->hasMany(OnlinePayment::class);
    }

    //     'first_name',
    //     'last_name',
    //     'email',
    //     'phone',
    //     'address',
    //     'city',
    //     'postal_code',
    //     'id_card_number',
    //     'notes',
    // ];

    // Le bailleur (propriétaire du tenant)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Le compte utilisateur locataire (pour auth)
    public function account()
    {
        return $this->belongsTo(User::class, 'account_user_id');
    }

    // Pour votre méthode ownedBy existante
    // public function scopeOwnedBy($query, $userId)
    // {
    //     return $query->where('user_id', $userId);
    // }
}