<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\DB;

class Pickup extends Model
{

    // add fillable
    protected $fillable = [
        'type',
        'sender_id',
        'status_id',
        'sender_address_id',
        'sender_phone_id',
        'receiver_id',
        'user_id',
        'beforeorafter',
        'time',
        'date',
        'comment',
        'zip_code',
    ];

    // add guaded
    protected $guarded = ['id'];

    // add hidden
    protected $hidden = ['created_at', 'updated_at'];

    public function sender()
    {
        return $this->belongsTo(Sender::class);
    }

    public function receiver()
    {
        return $this->belongsTo(Receiver::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id')
            ->where('module', 'pickup')
            ->where('field', 'status');
    }

    public function items()
    {
        return $this->hasMany(PickupItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function senderPhone()
    {
        return $this->belongsTo(SenderPhone::class, 'sender_phone_id');
    }

    public function senderAddress()
    {
        return $this->belongsTo(SenderAddress::class, 'sender_address_id');
    }

}
