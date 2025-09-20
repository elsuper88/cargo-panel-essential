<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemMeasure extends Model
{
    //

    // add fillable
    protected $fillable = ['item_id', 'size_unit', 'length', 'width', 'height','depth','weight_unit','weight'];
    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];
}
