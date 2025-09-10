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
            ->dontSubmitEmptyLogs();
    }

    protected static $dirtyFields = [];

    protected static function boot()
    {
        parent::boot();

        // Capturar los campos modificados antes de guardar
        static::updating(function ($model) {
            static::$dirtyFields = $model->getDirty();
        });
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        // Si es un evento de actualización y hay múltiples campos cambiados
        if ($eventName === 'updated' && !empty(static::$dirtyFields)) {
            $dirtyFields = static::$dirtyFields;
            
            // Si hay más de un campo cambiado, crear logs separados
            if (count($dirtyFields) > 1) {
                $batchId = //generate random uuid;
                $batchId = Str::uuid()->toString();

                // Deshabilitar temporalmente el logging para evitar recursión
                $this->disableLogging();
                
                // Crear un log separado para cada campo cambiado
                foreach ($dirtyFields as $field => $newValue) {
                    $oldValue = $this->getOriginal($field);
                    
                    // Solo crear log si realmente hay cambio
                    if ($oldValue !== $newValue) {
                        // Crear directamente en la base de datos para evitar recursión
                        \Spatie\Activitylog\Models\Activity::create([
                            'log_name' => 'default',
                            'description' => 'updated',
                            'subject_type' => get_class($this),
                            'subject_id' => $this->id,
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
                
                // Rehabilitar el logging
                $this->enableLogging();
                
                // Limpiar los campos dirty después de procesar
                static::$dirtyFields = [];
                
                // Cancelar la actividad original para evitar duplicados
                return false;
            }
        }
        
        // Limpiar los campos dirty si no se procesaron
        static::$dirtyFields = [];
        
        return $activity;
    }

}
