<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SenderPhone extends Model
{
    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['number', 'sender_id', 'is_primary', 'comment', 'type', 'user_id'];

    protected static function booted()
    {
        static::creating(function ($phone) {
            if ($phone->is_primary && $phone->sender_id) {
                $phone->sender->phones()
                    ->where('is_primary', 1)
                    ->update(['is_primary' => 0]);
            }
        });

        static::updating(function ($phone) {
            if ($phone->is_primary && $phone->sender_id) {
                $phone->sender->phones()
                    ->where('is_primary', 1)
                    ->where('id', '!=', $phone->id)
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

    public function getNumberUrlAttribute(): string
    {
        // Elimina todos los caracteres que no sean dígitos
        $number = preg_replace('/\D+/', '', $this->number);

        // Asegura que el número comience con '+'
        return 'tel:+' . $number;
    }
}
