<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;

class PickupItem extends Model
{

    // add fillable
    protected $fillable = [
        'pickup_id',
        'name',
        'qty',
        'description',
        'properties',
        'user_id',
        'selected_properties',
        'sort',
    ];

    // add guaded
    protected $guarded = ['id'];
    protected $casts = [
        'selected_properties' => 'array',
        'sort' => 'integer',
    ];
    
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];

    public function pickup()
    {
        return $this->belongsTo(Pickup::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   
}
