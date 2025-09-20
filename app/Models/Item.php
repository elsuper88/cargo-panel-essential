<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    //

    // add fillable
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'price',
        'status_id',
        'properties',
        'nestable',
        'user_id',
    ];

    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at','updated_at'];

    public function category()
    {
        return $this->belongsTo(ItemCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function measures()
    {
        return $this->hasOne(ItemMeasure::class);
    }
}
