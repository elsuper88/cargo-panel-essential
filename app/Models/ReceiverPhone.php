<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;

class ReceiverPhone extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['number', 'receiver_id', 'is_primary', 'comment', 'type', 'user_id'];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($phone) {
            if ($phone->is_primary && $phone->receiver_id) {
                $phone->receiver->phones()
                    ->where('is_primary', 1)
                    ->update(['is_primary' => 0]);
            }
        });

        static::updating(function ($phone) {
            if ($phone->is_primary && $phone->receiver_id) {
                $phone->receiver->phones()
                    ->where('is_primary', 1)
                    ->where('id', '!=', $phone->id)
                    ->update(['is_primary' => 0]);
            }
            
            // Capturar los campos modificados antes de guardar
            static::$dirtyFields = $phone->getDirty();
        });

        // Después de guardar, crear logs individuales solo si hay múltiples campos modificados
        static::saved(function ($phone) {
            if (!empty(static::$dirtyFields) && count(static::$dirtyFields) > 1) {
                // Primero eliminar el log original que se creó automáticamente
                $originalLog = \Spatie\Activitylog\Models\Activity::where('subject_type', get_class($phone))
                    ->where('subject_id', $phone->id)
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
                    $oldValue = $phone->getOriginal($field);
                    
                    // Solo crear log si realmente hay cambio
                    if ($oldValue !== $newValue) {
                        // Crear directamente en la base de datos
                        \Spatie\Activitylog\Models\Activity::create([
                            'log_name' => 'default',
                            'description' => 'updated',
                            'subject_type' => get_class($phone),
                            'subject_id' => $phone->id,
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
                    'subject_type' => get_class($phone),
                    'subject_id' => $phone->id,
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

    protected static $dirtyFields = [];

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(Receiver::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getNumberUrlAttribute(): ?string
    {
        if (empty($this->number)) {
            return null;
        }

        // Limpiar el número y crear URL para WhatsApp
        $cleanNumber = preg_replace('/[^0-9]/', '', $this->number);
        return "https://wa.me/{$cleanNumber}";
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['*'])
            ->logExcept(['created_at', 'updated_at'])
            ->logOnlyDirty(true)
            ->dontSubmitEmptyLogs()
            ->useLogName('default');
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
