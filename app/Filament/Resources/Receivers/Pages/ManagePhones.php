<?php

namespace App\Filament\Resources\Receivers\Pages;

use App\Filament\Resources\Receivers\ReceiverResource;
use App\Filament\Resources\Receivers\Schemas\PhoneForm;
use App\Models\ReceiverPhone;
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
use App\Models\Sender;


class ManagePhones extends ManageRelatedRecords
{
    protected static string $resource = ReceiverResource::class;

    protected static ?string $title = 'Teléfonos';

    protected static string $relationship = 'phones';

    protected static ?string $relatedResource = ReceiverResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Teléfonos';

    protected static ?int $navigationSort = 3;

    public function getBreadcrumbs(): array
    {
        $receiver = $this->getRecord();
        $senderId = $receiver->sender_id;
        $sender = Sender::find($senderId);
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
            "/senders/{$sender->id}/receivers"  => "Receptores",
            "/receivers/{$receiver->id}/edit"   => $receiver->full_name,
            ""                                  => "Teléfonos",
        ];
    }

    public function getTitle(): HtmlString
    {


    $receiver = $this->getRecord();
    $idformated = str_pad(intval($receiver->id), 4, '0', STR_PAD_LEFT);

    $receivername = sprintf(
        '#%s %s %s',
        $idformated,
        $receiver->fname,
        $receiver->lname,
    );

    return new HtmlString(<<<HTML
        <span>
            Teléfonos <span style="font-size: 25px;font-weight: 400;color: #a9a9a9;"> | $receivername</span>
        </span>
        HTML);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make("add-phone")
                ->label('Añadir Teléfono')
                ->icon('heroicon-o-plus')
                ->schema(PhoneForm::getSchema())
                ->modalWidth('xl')
                ->modalHeading('Agregar Teléfono')
                ->modalSubmitActionLabel('Guardar')
                ->action(function ($data) {
                    $receiver = $this->getRecord();
                    $phone = $receiver->phones()->create($data);
                    
                    // Notificación local
                    Notification::make()
                        ->title('Teléfono creado')
                        ->body('El teléfono ha sido creado satisfactoriamente.')
                        ->success()
                        ->icon('heroicon-o-check-circle')
                        ->send();

                    // Notificación en base de datos
                    $user = Auth::user();
                    Notification::make()
                        ->success()
                        ->icon('heroicon-o-check-circle')
                        ->title("{$user->name} creó un teléfono.")
                        ->body('El teléfono ID #' . str_pad(intval($phone->id), 4, '0', STR_PAD_LEFT) .' ha sido creado satisfactoriamente.')
                        ->actions([
                            \Filament\Actions\Action::make('view')
                                ->button()
                                ->label('Ver teléfono')
                                ->icon('heroicon-o-eye')
                                ->link()
                                ->url($this->getResource()::getUrl('phones', ['record' => $receiver]), shouldOpenInNewTab: true),
                        ])
                        ->sendToDatabase(User::all());
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('number')
            ->recordUrl("#")
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('number')
                    ->label('Teléfono')
                    ->searchable(),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'movil'       => 'Móvil',
                        'residencial' => 'Residencial',
                        'trabajo'     => 'Trabajo',
                        default       => 'N/A',
                    })
                    ->color(fn ($state) => match ($state) {
                        'movil'       => 'info',
                        'residencial' => 'primary',
                        'trabajo'     => 'warning',
                        default       => 'secondary',
                    }),

                TextColumn::make('comment')
                    ->label('Comentario')
                    ->limit(35, end: '...')
                    ->placeholder('N/A')
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                
                        // Only render the tooltip if the column contents exceeds the length limit.
                        return $state;
                    }),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at') 
                    ->label('Actualizado')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('user.name') 
                    ->label('Creado por')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('is_primary')
                    ->label('Primario')
                    ->offIcon('heroicon-o-phone')
                    ->onIcon('heroicon-s-phone'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Actions moved to getHeaderActions()
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('view-phone')
                        ->label('Ver Teléfono')
                        ->icon('heroicon-o-eye')
                        ->schema(PhoneForm::getSchema())
                        ->fillForm(fn ($record) => $record->attributesToArray())
                        ->disabledForm()
                        ->modalSubmitAction(false)
                        ->modalWidth('xl')
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Ver Teléfono 
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) . 
                                '</span>
                            </span>'
                        )),

                    Action::make("edit-phone")
                        ->label('Editar Teléfono')
                        ->modalWidth('xl')
                        ->icon('heroicon-o-pencil-square')
                        ->fillForm(fn ($record) => $record->attributesToArray())
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Editar Teléfono 
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) . 
                                '</span>
                            </span>'
                        ))
                        ->modalSubmitActionLabel('Actualizar')
                        ->form(PhoneForm::getSchema())
                        ->action(function ($data, $record) {
                            $record->update($data);
                            
                            // Notificación local
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-pencil-square')
                                ->title('Teléfono actualizado')
                                ->body('El teléfono ha sido actualizado satisfactoriamente.')
                                ->send();
                            
                            // Notificación de base de datos para todos los usuarios
                            $user = Auth::user();
                            $receiver = $this->getRecord();
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-pencil-square')
                                ->title("{$user->name} actualizó un teléfono")
                                ->body('Se ha actualizado un teléfono del receptor ' . Str::markdown('**' . str_pad(intval($receiver->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                                ->actions([
                                    Action::make('view')
                                        ->button()
                                        ->label('Ver teléfono')
                                        ->icon('heroicon-o-eye')
                                        ->link()
                                        ->url($this->getResource()::getUrl('phones', ['record' => $receiver]), shouldOpenInNewTab: true),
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
                                ->emptyStateDescription('No hay actividades registradas para este teléfono.')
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
                                   subjectScopes: [ReceiverPhone::class],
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
                                                $phone = ReceiverPhone::find($activity->subject_id);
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
                                ->getRecordTitleUsing(ReceiverPhone::class, fn (ReceiverPhone $phone) => "#" . str_pad($phone->id, 4, '0', STR_PAD_LEFT))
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
                                    'sender_id' => 'El remitente',
                                ])
                                ->attributeLabel('is_primary', 'su condición de teléfono principal', [ReceiverPhone::class])
                                ->modifyEventDescriptionUsing(function (string $eventDescription, Activity $activity, string $recordTitle, ?string $causerName, ?string $changesSummary) {
                                    
                                    //ReceiverPhone
                                    if($activity->subject_type == ReceiverPhone::class && $activity->event == 'created') return "**{$causerName}** creó el teléfono **{$recordTitle}** del receptor";
                                    if($activity->subject_type == ReceiverPhone::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó el teléfono **{$recordTitle}** del receptor. Cambio {$changesSummary}";
                                    if($activity->subject_type == ReceiverPhone::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == ReceiverPhone::class && !$changesSummary) return "**{$causerName}** actualizó el teléfono **{$recordTitle}** del receptor";
                                    
                                    //Receiver
                                    if (!$changesSummary && $activity->event == 'updated') return "**{$causerName}** actualizó el receptor"; // Sino hay cambios es usado como titulo del batch icon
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
                                ->attributeValue('type', fn ($value) => $value === 'movil' ? 'Movil' : ($value === 'residencial' ? 'Residencial' : 'Trabajo'), [ReceiverPhone::class]);
                        })
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Historial de cambios 
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #' 
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) . 
                                '</span>
                            </span>'
                        )),
                ])
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->modalHeading('¿Seguro que deseas borrar los teléfonos seleccionados?')
                        ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlos.')
                        ->modalSubmitActionLabel('Si, Borrar')
                        ->modalCancelActionLabel('Cancelar'),
                ]),
            ]);
    }
}
