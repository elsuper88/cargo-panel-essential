<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;


class SenderAddress extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'address',
        'address_no',
        'country',
        'state',
        'city',
        'department',
        'zipcode',
        'address_notes',
        'full_address', 
        'sender_id',
        'user_id',
        'is_primary'
    ];

    protected static function booted()
    {
        static::creating(function ($address) {
            if ($address->is_primary && $address->sender_id) {
                $address->sender->addresses()
                    ->where('is_primary', 1)
                    ->update(['is_primary' => 0]);
            }
        });

        static::updating(function ($address) {
            if ($address->is_primary && $address->sender_id) {
                $address->sender->addresses()
                    ->where('is_primary', 1)
                    ->where('id', '!=', $address->id)
                    ->update(['is_primary' => 0]);
            }
        });
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Sender::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logExcept(['created_at', 'updated_at','user_id','id','full_address'])
            ->logOnlyDirty(true);
    }

    public function getFullAddressAttribute(): string
    {
        $parts = [];

        if ($this->address_no) {
            $parts[] = $this->address_no;
        }

        if ($this->address) {
            $parts[] = $this->address;
        }

        if ($this->department) {
            $parts[] = $this->department;
        }

        if ($this->city) {
            $parts[] = $this->city;
        }

        if ($this->state) {
            $parts[] = $this->state;
        }

        if ($this->zipcode) {
            $parts[] = $this->zipcode;
        }

        if ($this->country) {
            $parts[] = $this->country;
        }

        return implode(', ', array_filter($parts));
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        $address = $this->full_address;
        $addressWithoutCommas = str_replace(',', '', $address);

        $query = urlencode($addressWithoutCommas);
        return "https://www.google.com/maps/search/?api=1&query={$query}";
    }
}
