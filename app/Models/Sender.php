<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;

class Sender extends Model
{
    use LogsActivity;
    
    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];

    protected $fillable = [
        'fname', 'lname', 'document_number', 'email', 'notes', 'newsletter', 'document_type',
    ];

    protected $casts = [
        'newsletter' => 'boolean',
    ];

    public function phones(): HasMany
    {
        return $this->hasMany(SenderPhone::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(SenderAddress::class);
    }

    public function discounts(): HasMany
    {
        return $this->hasMany(SenderDiscount::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->fname} {$this->lname}";
    }

    public function receivers(): HasMany
    {
        return $this->hasMany(Receiver::class);
    }

    public function pickups(): HasMany
    {
        return $this->hasMany(Pickup::class);
    }

    public function getPrimaryAddressAttribute(): string
    {
        // Eager-loaded collection de direcciones
        $addresses = $this->addresses;

        // Primero la primaria, si no la última por id
        $address = $addresses
            ->where('is_primary', true)
            ->first()
            ?? $addresses->sortByDesc('id')->first();

        return $address?->full_address ?? '-';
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

    protected static $dirtyFields = [];

    protected static function boot()
    {
        parent::boot();

        // Capturar los campos modificados antes de guardar
        static::updating(function ($model) {
            static::$dirtyFields = $model->getDirty();
        });

        // Después de guardar, crear logs individuales solo si hay múltiples campos modificados
        static::saved(function ($model) {
            if (!empty(static::$dirtyFields) && count(static::$dirtyFields) > 1) {
                // Primero eliminar el log original que se creó automáticamente
                $originalLog = \Spatie\Activitylog\Models\Activity::where('subject_type', get_class($model))
                    ->where('subject_id', $model->id)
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
                    $oldValue = $model->getOriginal($field);
                    
                    // Solo crear log si realmente hay cambio
                    if ($oldValue !== $newValue) {
                        // Crear directamente en la base de datos
                        \Spatie\Activitylog\Models\Activity::create([
                            'log_name' => 'default',
                            'description' => 'updated',
                            'subject_type' => get_class($model),
                            'subject_id' => $model->id,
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
                    'subject_type' => get_class($model),
                    'subject_id' => $model->id,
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
