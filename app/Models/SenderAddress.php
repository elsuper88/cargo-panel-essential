<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;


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

    protected $casts = [
        'is_primary' => 'boolean',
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
            
            // Capturar los campos modificados antes de guardar
            static::$dirtyFields = $address->getDirty();
        });

        // Después de guardar, crear logs individuales solo si hay múltiples campos modificados
        static::saved(function ($address) {
            if (!empty(static::$dirtyFields) && count(static::$dirtyFields) > 1) {
                // Primero eliminar el log original que se creó automáticamente
                $originalLog = \Spatie\Activitylog\Models\Activity::where('subject_type', get_class($address))
                    ->where('subject_id', $address->id)
                    ->whereNull('batch_uuid')
                    ->where('created_at', '>=', now()->subSeconds(2))
                    ->orderBy('created_at', 'desc')
                    ->first();
                
                if ($originalLog) {
                    $originalLog->delete();
                }
                
                $batchId = Str::uuid()->toString();
                
                // Crear un log separado para cada campo cambiado
                foreach (static::$dirtyFields as $field => $newValue) {
                    $oldValue = $address->getOriginal($field);
                    
                    // Solo crear log si realmente hay cambio
                    if ($oldValue !== $newValue) {
                        // Crear directamente en la base de datos
                        \Spatie\Activitylog\Models\Activity::create([
                            'log_name' => 'default',
                            'description' => 'updated',
                            'subject_type' => get_class($address),
                            'subject_id' => $address->id,
                            'causer_type' => auth()->user() ? get_class(auth()->user()) : null,
                            'causer_id' => auth()->id(),
                            'event' => 'updated',
                            'batch_uuid' => $batchId,
                            'properties' => [
                                'old' => [$field => $oldValue],
                                'attributes' => [$field => $newValue],
                                'field' => $field,
                                'batch_id' => $batchId,
                            ],
                        ]);
                    }
                }
                
                // Crear un activity adicional con el mismo batch pero properties vacías
                \Spatie\Activitylog\Models\Activity::create([
                    'log_name' => 'default',
                    'description' => 'updated',
                    'subject_type' => get_class($address),
                    'subject_id' => $address->id,
                    'causer_type' => auth()->user() ? get_class(auth()->user()) : null,
                    'causer_id' => auth()->id(),
                    'event' => 'updated',
                    'batch_uuid' => $batchId,
                    'properties' => [],
                ]);
                
                // Limpiar los campos dirty
                static::$dirtyFields = [];
            } else {
                // Si solo hay un campo o ninguno, limpiar los campos dirty sin hacer nada más
                static::$dirtyFields = [];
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
            ->logOnlyDirty(true)
            ->dontSubmitEmptyLogs()
            ->useLogName('default');
    }

    protected static $dirtyFields = [];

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

    public function tapActivity(Activity $activity, string $eventName)
    {
        // Si es un evento de actualización y hay múltiples campos cambiados, cancelar el log original
        if ($eventName === 'updated' && !empty(static::$dirtyFields) && count(static::$dirtyFields) > 1) {
            // Cancelar la actividad original para evitar duplicados
            return false;
        }
        
        return $activity;
    }
}
