<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sender extends Model
{
    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'fname', 'lname', 'document_number', 'email', 'notes', 'newsletter', 'document_type',
    ];

    public function phones(): HasMany
    {
        return $this->hasMany(SenderPhone::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(SenderAddress::class);
    }

    public function discounts(): HasMany
    {
        return $this->hasMany(SenderDiscount::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->fname} {$this->lname}";
    }

    public function receivers(): HasMany
    {
        return $this->hasMany(Receiver::class);
    }

    public function pickups(): HasMany
    {
        return $this->hasMany(Pickup::class);
    }

    public function getPrimaryAddressAttribute(): string
    {
        // Eager-loaded collection de direcciones
        $addresses = $this->addresses;

        // Primero la primaria, si no la última por id
        $address = $addresses
            ->where('is_primary', true)
            ->first()
            ?? $addresses->sortByDesc('id')->first();

        return $address?->full_address ?? '-';
    }
}
