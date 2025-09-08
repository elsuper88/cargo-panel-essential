<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class SenderDiscount extends Model
{
    protected $fillable = [
        'description',
        'type',
        'amount',
        'applicable_mode',
        'days_of_validity',
        'reapplicable',
        'comments',
        'status',
        'sender_id',
        'user_id',
        'expires_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'reapplicable' => 'boolean',
        'expires_at' => 'datetime',
        'days_of_validity' => 'integer',
    ];

    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];

    // Relaciones
    public function sender(): BelongsTo
    {
        return $this->belongsTo(Sender::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoices()
    {
        return $this->belongsToMany(\App\Models\Invoice::class, 'invoicediscounts', 'sender_discount_id', 'invoice_id');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible')
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->where(function ($q) {
                        $q->whereDoesntHave('invoices')
                          ->orWhere(function ($subQ) {
                              $subQ->whereHas('invoices')
                                   ->where('reapplicable', 1);
                          });
                    });
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'disponible')
                    ->where('expires_at', '<', now());
    }

    public function scopeReapplicable($query)
    {
        return $query->where('reapplicable', true);
    }

    // Métodos
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'disponible' && !$this->isExpired();
    }

    public function canBeReapplied(): bool
    {
        return $this->reapplicable && $this->status === 'aplicado';
    }

    // Boot method para manejar la lógica de expiración
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($discount) {
            if ($discount->days_of_validity) {
                $discount->expires_at = now()->addDays($discount->days_of_validity);
            }
        });

        static::updating(function ($discount) {
            if ($discount->isDirty('days_of_validity') && $discount->days_of_validity) {
                $discount->expires_at = now()->addDays($discount->days_of_validity);
            }
        });
    }

    // Accessors
    public function getFormattedAmountAttribute(): string
    {
        if ($this->applicable_mode === 'porcentual') {
            return $this->amount . '%';
        }
        return '$' . number_format($this->amount, 2);
    }

    public function getFormattedTypeAttribute(): string
    {
        return match($this->type) {
            'descuento' => 'Descuento',
            'cargo' => 'Cargo',
            default => 'N/A',
        };
    }

    public function getFormattedModeAttribute(): string
    {
        return match($this->applicable_mode) {
            'fijo' => 'Fijo',
            'porcentual' => 'Porcentual',
            default => 'N/A',
        };
    }

    public function getFormattedStatusAttribute(): string
    {
        return match($this->status) {
            'disponible' => 'Disponible',
            'aplicado' => 'Aplicado',
            'vencido' => 'Vencido',
            default => 'N/A',
        };
    }
}
