<?php

namespace App\Filament\Resources\Senders\Schemas;

use Filament\Schemas\Schema;
use RalphJSmit\Filament\Activitylog\Filament\Infolists\Components\Timeline;
use Filament\Schemas\Components\Section;
use App\Models\ActivityLogExpanded;
use Spatie\Activitylog\Models\Activity;
use App\Models\Sender;
use Filament\Actions\Action;
//weight
use App\Models\SenderAddress;
use App\Models\SenderPhone;
use App\Filament\Resources\Senders\Schemas\SenderForm;
use App\Filament\Resources\Senders\Schemas\AddressForm;
use App\Filament\Resources\Senders\Schemas\PhoneForm;
use Illuminate\Support\HtmlString;


class SenderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                Timeline::make()
                    ->itemDateTimeFormat('M d, Y  - h:i A')
                    ->hiddenLabel()
                    ->searchable()
                    ->causerName(null, 'Sistema')
                    ->emptyStateHeading('Sin registro de actividades')
                    ->emptyStateDescription('No hay actividades registradas para este remitente.')
                    ->emptyStateIcon('tabler-history-off')
                    ->withRelations(['addresses', 'phones'])
                    //if address is the max id or batch_uuid is null, add icon
                    ->itemIcon('*', fn (Activity $activity) => $activity->id == Activity::where('batch_uuid', $activity->batch_uuid)->max('id') || !$activity->batch_uuid ? 'tabler-map-pin-f' : '', [SenderAddress::class])
                    ->itemIconColor('*', 'warning', [SenderAddress::class])
                    //if address is primary and is batch and is the max id, add badge primary
                    ->itemBadge('updated', fn (Activity $activity) => $activity->subject->is_primary && $activity->batch_uuid && $activity->id == Activity::where('batch_uuid', $activity->batch_uuid)->max('id') ? 'Primaria' : '', [SenderAddress::class])
                    ->itemBadgeColor('updated', fn (Activity $activity) => $activity->subject->is_primary ? 'info' : '', [SenderAddress::class])
                    
                    //SenderPhone
                    ->itemIcon('*', fn (Activity $activity) => $activity->id == Activity::where('batch_uuid', $activity->batch_uuid)->max('id') || !$activity->batch_uuid ? 'tabler-phone-f' : '', [SenderPhone::class])
                    ->itemIconColor('*', 'success', [SenderPhone::class])
                    ->itemBadge('updated', fn (Activity $activity) => $activity->subject->is_primary && $activity->batch_uuid && $activity->id == Activity::where('batch_uuid', $activity->batch_uuid)->max('id') ? 'Primario' : '', [SenderPhone::class])
                    ->itemBadgeColor('updated', fn (Activity $activity) => $activity->subject->is_primary ? 'success' : '', [SenderPhone::class])
                   
                    ->itemBadges([
                        'updated' => function (Activity $activity) {
                            $now = now();
                            $activityDate = $activity->created_at;
                            //si es max id
                            if($activity->batch_uuid && $activity->id == Activity::where('batch_uuid', $activity->batch_uuid)->max('id')){
                                if ($activityDate->isToday()) {
                                    return 'Hoy';
                                } elseif ($activityDate->isYesterday()) {
                                    return 'Ayer';
                                } elseif ($activityDate->isSameDay($now->copy()->subDays(2))) {
                                    return 'Antes de ayer';
                                } else {
                                    return $activityDate->format('F d, Y');
                                }
                            }
                        },
                    ])
                    ->itemBadgeColors([
                        'updated' => 'warning',
                    ])
                    ->itemActions(
                       event: 'updated', 
                       subjectScopes: [SenderAddress::class],
                       actions: [
                        // Mostrar la accion solo en el ultimo cambio del batch
                        // Mostrar si no tiene batch_uuid
                            Action::make('view-address')
                                ->label('Ver Dirección')
                                ->link()
                                //Mostrar la accion el ultimo evento del batch o si no tiene batch_uuid
                                ->hidden(function (array $arguments) {
                                    $activity = Activity::find($arguments['activity_id']);
                                
                                    if (! $activity?->batch_uuid) {
                                        return false; // Mostrar si no tiene batch_uuid
                                    }
                                
                                    // Buscar el id más pequeño del batch de esta actividad
                                    $minIdInBatch = Activity::where('batch_uuid', $activity->batch_uuid)->min('id');
                                
                                    // Mostrar solo si es el más pequeño (El ultimo evento del batch en la lista)
                                    return $activity->id !== $minIdInBatch;
                                })
                                ->color('info')
                                ->icon('heroicon-o-eye')
                                ->schema(AddressForm::getSchema())
                                ->fillForm(function (array $arguments) {
                                    //Obtener datos de la relacion para llenar el formulario de vista
                                    $activity = Activity::find($arguments['activity_id']);
                                    $address = SenderAddress::find($activity->subject_id);
                                    return $address->attributesToArray();
                    
                                })
                                ->disabledForm() // Solo lectura del formulario para vista
                                ->modalSubmitAction(false)
                                ->modalWidth('md')
                                ->modalHeading(fn (array $arguments) => new HtmlString(
                                    '<span class="fi-header">
                                        Ver Dirección 
                                        <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                        . str_pad($activity = Activity::find($arguments['activity_id'])->subject_id, 4, '0', STR_PAD_LEFT) . 
                                        '</span>
                                    </span>'
                                )),
                        ])
                    ->itemActions(
                       event: 'updated', 
                       subjectScopes: [SenderPhone::class],
                       actions: [
                            Action::make('view-phone')
                                ->label('Ver Teléfono')
                                ->link()
                                ->hidden(function (array $arguments) {
                                    $activity = Activity::find($arguments['activity_id']);
                                
                                    if (! $activity?->batch_uuid) {
                                        return false; 
                                    }
                                
                                    $minIdInBatch = Activity::where('batch_uuid', $activity->batch_uuid)->min('id');
                                    return $activity->id !== $minIdInBatch;
                                })
                                ->color('success')
                                ->icon('heroicon-o-phone')
                                ->schema(PhoneForm::getSchema())
                                ->fillForm(function (array $arguments) {
                                    $activity = Activity::find($arguments['activity_id']);
                                    $phone = SenderPhone::find($activity->subject_id);
                                    return $phone->attributesToArray();
                                })
                                ->disabledForm() 
                                ->modalSubmitAction(false)
                                ->modalWidth('xl')
                                ->modalHeading(fn (array $arguments) => new HtmlString(
                                    '<span class="fi-header">
                                        Ver Teléfono 
                                        <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                        . str_pad($activity = Activity::find($arguments['activity_id'])->subject_id, 4, '0', STR_PAD_LEFT) . 
                                        '</span>
                                    </span>'
                                )),
                        ])
                    //Icon principal de los eventos, para evitar repeticion del mismo icon, esto permite alternarlos
                    //Basado en lo que realmente fue modificado en el batch
                    ->itemIcons([
                        'created' => 'heroicon-o-plus',
                        'updated' => function (Activity $activity) {
                            if (!$activity->batch_uuid) {
                                return '';
                            }
                            
                            $isLatestInBatch = Activity::where('batch_uuid', $activity->batch_uuid)->max('id') == $activity->id;
                            if (!$isLatestInBatch) {
                                return '';
                            }
                            
                            $totalActivitiesInBatch = Activity::where('batch_uuid', $activity->batch_uuid)->count();
                            
                            if ($totalActivitiesInBatch % 2 !== 1) {
                                return 'heroicon-o-pencil';
                            }
                            
                            // Mapeo de campos a iconos
                            $fieldIconMap = [
                                'notes' => 'tabler-notebook',
                                'note' => 'tabler-notebook',
                                'document_number' => 'tabler-id-badge-2',
                                'document_type' => 'heroicon-o-document',
                                'lname' => 'heroicon-o-user',
                                'fname' => 'heroicon-o-user',
                                'email' => 'heroicon-o-envelope',
                                'newsletter' => 'heroicon-o-newspaper',
                                'number' => 'heroicon-o-phone',
                                'type' => 'heroicon-o-device-phone-mobile',
                                'comment' => 'heroicon-o-chat-bubble-left-right',
                                'is_primary' => 'heroicon-o-star',
                            ];
                            
                            // Buscar qué campo fue actualizado en el batch
                            $updatedField = Activity::where('batch_uuid', $activity->batch_uuid)
                                ->get()
                                ->pluck('properties')
                                ->map(fn($props) => $props['field'] ?? null)
                                ->filter()
                                ->first();
                            
                            return $fieldIconMap[$updatedField] ?? '';
                        },
                    ])
                    // Color basado en la logica de alternar icon en updated
                    ->itemIconColors([
                        'created' => 'success',
                        'updated' => function (Activity $activity) {
                            if ($activity->batch_uuid) {
                                return Activity::where('batch_uuid', $activity->batch_uuid)->max('id') == $activity->id ? 'info' : 'gray';
                            } else {
                                return 'gray';
                            }
                        },
                        'deleted' => 'danger',
                        'restored' => 'info',
                    ])
                    ->getRecordTitleUsing(SenderAddress::class, fn (SenderAddress $address) => "#" . str_pad($address->id, 4, '0', STR_PAD_LEFT))
                    ->getRecordTitleUsing(SenderPhone::class, fn (SenderPhone $phone) => "#" . str_pad($phone->id, 4, '0', STR_PAD_LEFT))
                    ->attributeLabels([
                        'document_number' => 'El número de identificación',
                        'document_type' => 'El tipo de identificación',
                        'lname' => 'El apellido',
                        'fname' => 'El nombre',
                        'email' => 'El correo electrónico',
                        'newsletter' => 'Si desea recibir notificaciones',
                        'notes' => 'La nota',
                        'street' => 'La calle',
                        'street_number' => 'El número de la calle',
                        'city' => 'La ciudad',
                        'state' => 'El estado',
                        'zip' => 'El código postal',
                        'address_no' => 'El número de la dirección',
                        'address_notes' => 'La nota',
                        'country' => 'El país',
                        'number' => 'El número de teléfono',
                        'type' => 'El tipo de teléfono',
                        'comment' => 'El comentario del teléfono',
                    ])
                    ->attributeLabel('is_primary', 'su condición de dirección principal', [SenderAddress::class])
                    ->attributeLabel('is_primary', 'su condición de teléfono principal', [SenderPhone::class])
                    ->modifyEventDescriptionUsing(function (string $eventDescription, Activity $activity, string $recordTitle, ?string $causerName, ?string $changesSummary) {
                        
                        //SenderAddress
                        if($activity->subject_type == SenderAddress::class && $activity->event == 'created') return "**{$causerName}** creó la dirección **{$recordTitle}** del remitente";
                        if($activity->subject_type == SenderAddress::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó la dirección **{$recordTitle}** del remitente. Cambio {$changesSummary}";
                        if($activity->subject_type == SenderAddress::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == SenderAddress::class && !$changesSummary) return "**{$causerName}** actualizó la dirección **{$recordTitle}** del remitente";
                        
                        //SenderPhone
                        if($activity->subject_type == SenderPhone::class && $activity->event == 'created') return "**{$causerName}** creó el teléfono **{$recordTitle}** del remitente";
                        if($activity->subject_type == SenderPhone::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó el teléfono **{$recordTitle}** del remitente. Cambio {$changesSummary}";
                        if($activity->subject_type == SenderPhone::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == SenderPhone::class && !$changesSummary) return "**{$causerName}** actualizó el teléfono **{$recordTitle}** del remitente";
                        
                        //Sender
                        if (!$changesSummary && $activity->event == 'updated') return "**{$causerName}** actualizó el remitente"; // Sino hay cambios es usado como titulo del batch icon
                        if(!$activity->batch_uuid) return "{$eventDescription}"; //si no hay batch_uuid, es un evento individual presentar normal
                        return "Cambio {$changesSummary}"; //si hay batch_uuid, es un evento batch presentar cambios solamente
                    })
                    ->attributeValues([
                        'newsletter' => fn ($value) => $value ? 'Si' : 'No',
                        'document_type' => function ($value) {
                            return $value === 'cedula' ? 'Cédula' : ($value === 'pasaporte' ? 'Pasaporte' : 'Social Security Number (SSN)');
                        },
                        'is_primary' => fn (?bool $value) => $value ? 'Si' : 'No',
                    ])
                    ->attributeValue('type', fn ($value) => $value === 'movil' ? 'Movil' : ($value === 'residencial' ? 'Residencial' : 'Trabajo'), [SenderPhone::class]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

}
