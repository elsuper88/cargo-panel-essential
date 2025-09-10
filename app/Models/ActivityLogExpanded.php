<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLogExpanded extends Model
{
    /**
     * El nombre de la tabla asociada al modelo.
     * Esta tabla es una vista de la base de datos.
     */
    protected $table = 'activity_log_expanded';

    /**
     * Indica que el modelo no tiene timestamps automáticos
     * ya que es una vista que ya incluye created_at y updated_at
     */
    public $timestamps = false;

    /**
     * Los atributos que son asignables en masa.
     */
    protected $fillable = [
        'id',
        'log_name',
        'description',
        'subject_type',
        'event',
        'subject_id',
        'causer_type',
        'causer_id',
        'batch_uuid',
        'created_at',
        'updated_at',
        'field_name',
        'new_value',
        'old_value',
        'change_type',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     */
    protected $casts = [
        'id' => 'string',
        'subject_id' => 'integer',
        'causer_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope para filtrar por tipo de sujeto e ID
     */
    public function scopeForSubject($query, $subjectType, $subjectId)
    {
        return $query->where('subject_type', $subjectType)
                    ->where('subject_id', $subjectId);
    }

    /**
     * Scope para filtrar por batch UUID
     */
    public function scopeForBatch($query, $batchUuid)
    {
        return $query->where('batch_uuid', $batchUuid);
    }

    /**
     * Scope para filtrar por tipo de cambio
     */
    public function scopeChangeType($query, $changeType)
    {
        return $query->where('change_type', $changeType);
    }

    /**
     * Scope para filtrar por campo específico
     */
    public function scopeForField($query, $fieldName)
    {
        return $query->where('field_name', $fieldName);
    }

    /**
     * Obtener todas las actividades agrupadas por batch_uuid
     */
    public function scopeGroupedByBatch($query)
    {
        return $query->orderBy('batch_uuid', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->orderBy('field_name', 'asc');
    }

    /**
     * Obtener actividades recientes para un sujeto específico
     */
    public static function getRecentForSubject($subjectType, $subjectId, $limit = 50)
    {
        return static::forSubject($subjectType, $subjectId)
                    ->groupedByBatch()
                    ->limit($limit)
                    ->get();
    }

    /**
     * Obtener actividades agrupadas por batch para un sujeto específico
     */
    public static function getBatchedForSubject($subjectType, $subjectId)
    {
        $activities = static::forSubject($subjectType, $subjectId)
                           ->groupedByBatch()
                           ->get();

        return $activities->groupBy('batch_uuid');
    }

    /**
     * Relación con el modelo causer (usuario que realizó la acción)
     */
    public function causer()
    {
        return $this->morphTo('causer', 'causer_type', 'causer_id');
    }

    /**
     * Relación con el modelo subject (objeto que fue modificado)
     */
    public function subject()
    {
        return $this->morphTo('subject', 'subject_type', 'subject_id');
    }

    /**
     * Verificar si el campo fue actualizado
     */
    public function isUpdated()
    {
        return $this->change_type === 'UPDATED';
    }

    /**
     * Verificar si el campo fue creado
     */
    public function isCreated()
    {
        return $this->change_type === 'CREATED';
    }

    /**
     * Verificar si el campo fue eliminado
     */
    public function isDeleted()
    {
        return $this->change_type === 'DELETED';
    }

    /**
     * Obtener el valor formateado del cambio
     */
    public function getFormattedChangeAttribute()
    {
        switch ($this->change_type) {
            case 'UPDATED':
                return "{$this->old_value} → {$this->new_value}";
            case 'CREATED':
                return "Nuevo: {$this->new_value}";
            case 'DELETED':
                return "Eliminado: {$this->old_value}";
            default:
                return $this->new_value ?? $this->old_value;
        }
    }

    /**
     * Obtener el nombre del campo formateado
     */
    public function getFormattedFieldNameAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->field_name));
    }
}
