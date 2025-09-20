<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use App\Filament\Resources\Senders\Schemas\AddressForm;
use App\Models\SenderAddress;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\HtmlString;
use BackedEnum;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Actions\Action;
use RalphJSmit\Filament\Activitylog\Filament\Actions\TimelineAction;
use RalphJSmit\Filament\Activitylog\Filament\Infolists\Components\Timeline;
use Spatie\Activitylog\Models\Activity;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;


class ManageAddresses extends ManageRelatedRecords
{
    protected static string $resource = SenderResource::class;

    protected static ?string $title = 'Direcciones';

    protected static string $relationship = 'addresses';

    protected static ?string $relatedResource = SenderResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Direcciones';

    protected static ?int $navigationSort = 2;

    public function getBreadcrumbs(): array
    {
        $sender = $this->getRecord();
        $idFormatted = "";

        $senderName = sprintf(
            '%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return [
            '/senders'                          => 'Remitentes',
            "/senders/{$sender->id}/edit"       => $senderName,
            "/senders/{$sender->id}/addresses"  => "Direcciones",
        ];
    }

    public function getTitle(): HtmlString
    {
        $sender = $this->getRecord();
        $idFormatted = str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT);

        $senderName = sprintf(
            '#%s %s %s',
            $idFormatted,
            $sender->fname,
            $sender->lname,
        );

        return new HtmlString(<<<HTML
            <span class="fi-header">
                Direcciones <span style="font-size: 25px;font-weight: 200;color: #a9a9a9;"> | $senderName</span>
            </span>
            HTML);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make("add-address")
                ->label('Añadir Dirección')
                ->icon('heroicon-o-plus')
                ->schema(AddressForm::getSchema())
                ->modalWidth('md')
                ->modalHeading('Agregar Dirección')
                ->modalSubmitActionLabel('Guardar')
                ->action(function ($data) {
                    $sender = $this->getRecord();
                    $address = $sender->addresses()->create($data);
                    
                    // Notificación local
                    Notification::make()
                        ->success()
                        ->icon('heroicon-o-map-pin')
                        ->title('Dirección creada')
                        ->body('La dirección ha sido creada satisfactoriamente.')
                        ->send();
                    
                    // Notificación de base de datos para todos los usuarios
                    $user = Auth::user();
                    Notification::make()
                        ->success()
                        ->icon('heroicon-o-map-pin')
                        ->title("{$user->name} creó una nueva dirección")
                        ->body('Se ha creado una nueva dirección para el remitente ' . Str::markdown('**' . str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->label('Ver dirección')
                                ->icon('heroicon-o-eye')
                                ->link()
                                ->url($this->getResource()::getUrl('addresses', ['record' => $sender]), shouldOpenInNewTab: true),
                        ])
                        ->sendToDatabase(User::all());
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('address')
            ->recordUrl("#")
            ->columns([
                TextColumn::make('address')
                    ->label('Dirección del domicilio')
                    ->searchable()
                    ->wrap()
                    ->formatStateUsing(fn ($record) => $record->full_address)
                    ->placeholder('N/A'),
                
                TextColumn::make('zipcode')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->label('Código Postal'),

                ToggleColumn::make('is_primary')
                    ->label('Primaria')
                    ->offIcon('tabler-map-pin-off')
                    ->onIcon('tabler-map-pin'),

                TextColumn::make('address_notes')
                    ->label('Comentario')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Creada')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at') 
                    ->label('Actualizada')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('user.name') 
                    ->label('Creada por')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('view-address')
                        ->label('Ver Dirección')
                        ->icon('heroicon-o-eye')
                        ->schema(AddressForm::getSchema())
                        ->fillForm(fn ($record) => $record->attributesToArray())
                        ->disabledForm()
                        ->modalSubmitAction(false)
                        ->modalWidth('md')
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Ver Dirección 
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) . 
                                '</span>
                            </span>'
                        )),

                    Action::make("edit-address")
                        ->label('Editar Dirección')
                        ->modalWidth('md')
                        ->icon('heroicon-c-pencil-square')
                        ->fillForm(fn ($record) => $record->attributesToArray())
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Editar Dirección 
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) . 
                                '</span>
                            </span>'
                        ))
                        ->modalSubmitActionLabel('Actualizar')
                        ->form(AddressForm::getSchema())
                        ->action(function ($data, $record) {
                            $record->update($data);
                            
                            // Notificación local
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-pencil-square')
                                ->title('Dirección actualizada')
                                ->body('La dirección ha sido actualizada satisfactoriamente.')
                                ->send();
                            
                            // Notificación de base de datos para todos los usuarios
                            $user = Auth::user();
                            $sender = $this->getRecord();
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-pencil-square')
                                ->title("{$user->name} actualizó una dirección")
                                ->body('Se ha actualizado una dirección del remitente ' . Str::markdown('**' . str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                                ->actions([
                                    Action::make('view')
                                        ->button()
                                        ->label('Ver dirección')
                                        ->icon('heroicon-o-eye')
                                        ->link()
                                        ->url($this->getResource()::getUrl('addresses', ['record' => $sender]), shouldOpenInNewTab: true),
                                ])
                                ->sendToDatabase(User::all());
                        }),
                    
                    TimelineAction::make()
                        ->label('Historial de Cambios')
                        ->icon('heroicon-o-clock')
                        ->modifyTimelineUsing(function (Timeline $timeline) {
                            return $timeline
                                ->itemDateTimeFormat('M d, Y  - h:i A')
                                ->hiddenLabel()
                                ->searchable()
                                ->causerName(null, 'Sistema')
                                ->emptyStateHeading('Sin registro de actividades')
                                ->emptyStateDescription('No hay actividades registradas para esta dirección.')
                                ->emptyStateIcon('tabler-history-off')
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
                                        Action::make('view-address')
                                            ->label('Ver Dirección')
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
                                            ->icon('heroicon-o-eye')
                                            ->schema(AddressForm::getSchema())
                                            ->fillForm(function (array $arguments) {
                                                $activity = Activity::find($arguments['activity_id']);
                                                $address = SenderAddress::find($activity->subject_id);
                                                return $address->attributesToArray();
                                            })
                                            ->disabledForm() 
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
                                            return 'heroicon-s-pencil';
                                        }
                                        
                                        // Mapeo de campos a iconos
                                        $fieldIconMap = [
                                            'street' => 'tabler-road',
                                            'street_number' => 'tabler-hash',
                                            'city' => 'tabler-building-city',
                                            'state' => 'tabler-map-pin',
                                            'zip' => 'tabler-mail',
                                            'address_no' => 'tabler-hash',
                                            'address_notes' => 'tabler-note',
                                            'country' => 'tabler-world',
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
                                            return Activity::where('batch_uuid', $activity->batch_uuid)->max('id') == $activity->id ? 'warning' : 'gray';
                                        } else {
                                            return 'gray';
                                        }
                                    },
                                    'deleted' => 'danger',
                                    'restored' => 'info',
                                ])
                                ->getRecordTitleUsing(SenderAddress::class, fn (SenderAddress $address) => "#" . str_pad($address->id, 4, '0', STR_PAD_LEFT))
                                ->attributeLabels([
                                    'street' => 'La calle',
                                    'street_number' => 'El número de la calle',
                                    'city' => 'La ciudad',
                                    'state' => 'El estado',
                                    'zip' => 'El código postal',
                                    'address_no' => 'El número de la dirección',
                                    'address_notes' => 'La nota',
                                    'country' => 'El país',
                                    'is_primary' => 'Si es la dirección principal',
                                ])
                                ->attributeLabel('is_primary', 'su condición de dirección principal', [SenderAddress::class])
                                ->modifyEventDescriptionUsing(function (string $eventDescription, Activity $activity, string $recordTitle, ?string $causerName, ?string $changesSummary) {
                                    
                                    //SenderAddress
                                    if($activity->subject_type == SenderAddress::class && $activity->event == 'created') return "**{$causerName}** creó la dirección **{$recordTitle}** del remitente";
                                    if($activity->subject_type == SenderAddress::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó la dirección **{$recordTitle}** del remitente. Cambio {$changesSummary}";
                                    if($activity->subject_type == SenderAddress::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == SenderAddress::class && !$changesSummary) return "**{$causerName}** actualizó la dirección **{$recordTitle}** del remitente";
                                    
                                    //Sender
                                    if (!$changesSummary && $activity->event == 'updated') return "**{$causerName}** actualizó el remitente"; // Sino hay cambios es usado como titulo del batch icon
                                    if(!$activity->batch_uuid) return "{$eventDescription}"; //si no hay batch_uuid, es un evento individual presentar normal
                                    return "Cambio {$changesSummary}"; //si hay batch_uuid, es un evento batch presentar cambios solamente
                                })
                                ->attributeValues([
                                    'is_primary' => fn (?bool $value) => $value ? 'Si' : 'No',
                                ]);
                        }),

                    DeleteAction::make()
                        ->modalHeading('¿Seguro que deseas borrar esta dirección?')
                        ->modalDescription('Esta acción es irreversible.')
                        ->modalSubmitActionLabel('Sí, Borrar')
                        ->modalCancelActionLabel('Cancelar')
                        ->action(function ($record) {
                            $sender = $this->getRecord();
                            $record->delete();
                            
                            // Notificación local
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-trash')
                                ->title('Dirección eliminada')
                                ->body('La dirección ha sido eliminada satisfactoriamente.')
                                ->send();
                            
                            // Notificación de base de datos para todos los usuarios
                            $user = Auth::user();
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-trash')
                                ->title("{$user->name} eliminó una dirección")
                                ->body('Se ha eliminado una dirección del remitente ' . Str::markdown('**' . str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                                ->actions([
                                    Action::make('view')
                                        ->button()
                                        ->label('Ver direcciones')
                                        ->icon('heroicon-o-eye')
                                        ->link()
                                        ->url($this->getResource()::getUrl('addresses', ['record' => $sender]), shouldOpenInNewTab: true),
                                ])
                                ->sendToDatabase(User::all());
                        }),
                ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
