<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'telefono',
        'correos',
        'user_id',
        'ciudad',
        'amigo_id',
    ];

    protected $casts = [
        'correos' => 'array',
    ];

    protected $connection = 'mysql';
    
    public $timestamps = true;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function amigo()
    {
        return $this->belongsTo(Contact::class, 'amigo_id');
    }

    public function amigos()
    {
        return $this->hasMany(Contact::class, 'amigo_id');
    }
}
