<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use App\Filament\Resources\Receivers\Schemas\ReceiverForm;
use Filament\Schemas\Schema;
use App\Models\Receiver;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Size;
use Jenssegers\Agent\Agent;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\HtmlString;
use BackedEnum;
use Filament\Tables\Columns\ToggleColumn;
use RalphJSmit\Filament\Activitylog\Filament\Actions\TimelineAction;
use RalphJSmit\Filament\Activitylog\Filament\Infolists\Components\Timeline;
use Spatie\Activitylog\Models\Activity;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class ManageReceivers extends ManageRelatedRecords
{
    protected static string $resource = SenderResource::class;

    protected static string $relationship = 'receivers';

    protected static ?string $relatedResource = SenderResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Receptores';

    protected static ?int $navigationSort = 3;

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
            "/senders/{$sender->id}/receivers"     => "Receptores",
        ];
    }

    public function getTitle(): HtmlString
    {
        $sender = $this->getRecord();
        $idformated = str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT);

        $sendername = sprintf(
            '#%s %s %s',
            $idformated,
            $sender->fname,
            $sender->lname,
        );

        return new HtmlString(<<<HTML
            <span class="fi-header">
                Receptores <span style="font-size: 25px;font-weight: 200;color: #a9a9a9;"> | $sendername</span>
            </span>
            HTML);
    }


    protected function getHeaderActions(): array
    {
        return [
            Action::make("add-receiver")
                ->label('Añadir Receptor')
                ->icon('heroicon-o-plus')
                ->schema(ReceiverForm::configure(Schema::make())->getComponents())
                ->modalWidth('xl')
                ->modalHeading('Agregar Receptor')
                ->modalSubmitActionLabel('Guardar') //with ?sender=id
                ->url(fn () => "/receivers/create/" . '?sender=' . $this->getRecord()->id),
        ];
    }

    public function table(Table $table): Table
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        if ($isMobile) {
            return $table
                ->recordUrl("#")
                ->searchDebounce('200ms')
                ->recordTitleAttribute('fname')
                ->defaultSort('created_at', direction: 'desc')
                ->columns([
                    Stack::make([
                        TextColumn::make('fname')
                            ->label('Nombre')
                            ->weight(FontWeight::Bold)
                            ->searchable()
                            ->grow(false)
                            ->formatStateUsing(fn ($record) => $record->fname . ' ' . $record->lname),

                        TextColumn::make('phone')
                            ->label('Teléfono')
                            ->icon('tabler-phone')
                            ->grow(false)
                            ->color('primary')
                            ->getStateUsing(function ($record) {
                                return $record->phones()
                                    ->where('is_primary', true)
                                    ->first()
                                    ?->number
                                    ?? $record->phones()->latest('id')->first()?->number
                                    ?? '-';
                            })
                            ->url(function ($record) {
                                return $record->phones()
                                    ->where('is_primary', true)
                                    ->first()
                                    ?->number_url
                                    ?? $record->phones()->latest('id')->first()?->number_url;
                            })
                            ->extraAttributes(['style' => 'margin-left: 1rem;']),
                    ]),

                    Panel::make([
                        TextColumn::make('address')
                            ->label('Dirección')
                            ->icon('tabler-map-pin')
                            ->iconColor('primary')
                            ->wrap()
                            ->getStateUsing(function ($record) {
                                return $record->addresses()
                                    ->where('is_primary', true)
                                    ->first()
                                    ?->full_address
                                    ?? $record->addresses()->latest('id')->first()?->full_address
                                    ?? '-';
                            })
                            ->url(function ($record) {
                                return $record->addresses()
                                    ->where('is_primary', true)
                                    ->first()
                                    ?->google_maps_url
                                    ?? $record->addresses()->latest('id')->first()?->google_maps_url;
                            })
                            ->extraAttributes(['class' => 'mobilecolumn']),
                    ])->collapsible(),
                ])
                ->recordActions([
                    ActionGroup::make([
                        Action::make('view-receiver')
                            ->label('Ver Receptor')
                            ->icon('heroicon-o-eye')
                            ->schema(ReceiverForm::configure(Schema::make())->getComponents())
                            ->fillForm(fn ($record) => $record->attributesToArray())
                            ->disabledForm()
                            ->modalSubmitAction(false)
                            ->modalWidth('lg')
                            ->modalHeading(fn ($record) => new HtmlString(
                                '<span class="fi-header">
                                    Ver Receptor
                                    <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #'
                                . str_pad($record->id, 4, '0', STR_PAD_LEFT) .
                                '</span>
                                </span>'
                            )),
 
                        Action::make("edit-receiver")
                            ->label('Editar Receptor')
                            ->icon('heroicon-o-pencil-square')
                            ->extraAttributes(['wire:navigate' => ''])
                            ->url(fn ($record) => "/receivers/{$record->id}/edit"),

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
                                    ->emptyStateDescription('No hay actividades registradas para este receptor.')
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
                                       subjectScopes: [Receiver::class],
                                       actions: [
                                            Action::make('view-receiver')
                                                ->label('Ver Receptor')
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
                                                ->icon('heroicon-o-users')
                                                ->schema(ReceiverForm::configure(Schema::make())->getComponents())
                                                ->fillForm(function (array $arguments) {
                                                    $activity = Activity::find($arguments['activity_id']);
                                                    $receiver = Receiver::find($activity->subject_id);
                                                    return $receiver->attributesToArray();
                                                })
                                                ->disabledForm()
                                                ->modalSubmitAction(false)
                                                ->modalWidth('xl')
                                                ->modalHeading(fn (array $arguments) => new HtmlString(
                                                    '<span class="fi-header">
                                                        Ver Receptor
                                                        <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #'
                                                    . str_pad(Activity::find($arguments['activity_id'])->subject_id, 4, '0', STR_PAD_LEFT) .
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
                                                return 'heroicon-o-users';
                                            }

                                            // Mapeo de campos a iconos
                                            $fieldIconMap = [
                                                'fname' => 'heroicon-o-user',
                                                'lname' => 'heroicon-o-user',
                                                'document_number' => 'heroicon-o-identification',
                                                'document_type' => 'heroicon-o-document-text',
                                                'email' => 'heroicon-o-envelope',
                                                'notes' => 'heroicon-o-chat-bubble-left-right',
                                                'newsletter' => 'heroicon-o-bell',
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
                                    ->getRecordTitleUsing(Receiver::class, fn (Receiver $receiver) => "#" . str_pad($receiver->id, 4, '0', STR_PAD_LEFT))
                                    ->attributeLabels([
                                        'fname' => 'El nombre del receptor',
                                        'lname' => 'Los apellidos del receptor',
                                        'document_number' => 'El número de identificación',
                                        'document_type' => 'El tipo de identificación',
                                        'email' => 'El correo electrónico',
                                        'notes' => 'Las notas del receptor',
                                        'newsletter' => 'La suscripción al boletín',
                                    ])
                                    ->attributeLabel('newsletter', 'la suscripción al boletín', [Receiver::class])
                                    ->modifyEventDescriptionUsing(function (string $eventDescription, Activity $activity, string $recordTitle, ?string $causerName, ?string $changesSummary) {

                                        //Receiver
                                        if($activity->subject_type == Receiver::class && $activity->event == 'created') return "**{$causerName}** creó el receptor **{$recordTitle}** del remitente";
                                        if($activity->subject_type == Receiver::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó el receptor **{$recordTitle}** del remitente. Cambio {$changesSummary}";
                                        if($activity->subject_type == Receiver::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == Receiver::class && !$changesSummary) return "**{$causerName}** actualizó el receptor **{$recordTitle}** del remitente";

                                        //Sender
                                        if (!$changesSummary && $activity->event == 'updated') return "**{$causerName}** actualizó el remitente"; // Sino hay cambios es usado como titulo del batch icon
                                        if(!$activity->batch_uuid) return "{$eventDescription}"; //si no hay batch_uuid, es un evento individual presentar normal
                                        return "Cambio {$changesSummary}"; //si hay batch_uuid, es un evento batch presentar cambios solamente
                                    })
                                    ->attributeValues([
                                        'newsletter' => fn (?bool $value) => $value ? 'Si' : 'No',
                                    ])
                                    ->attributeValue('document_type', fn ($value) => $value === 'cedula' ? 'Cédula' : ($value === 'pasaporte' ? 'Pasaporte' : 'Social Security Number'), [Receiver::class]);
                            }),

                        DeleteAction::make()
                            ->modalHeading('¿Seguro que deseas borrar este receptor?')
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
                                    ->title('Receptor eliminado')
                                    ->body('El receptor ha sido eliminado satisfactoriamente.')
                                    ->send();

                                // Notificación de base de datos para todos los usuarios
                                $user = Auth::user();
                                Notification::make()
                                    ->success()
                                    ->icon('heroicon-o-trash')
                                    ->title("{$user->name} eliminó un receptor")
                                    ->body('Se ha eliminado un receptor del remitente ' . Str::markdown('**' . str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                                    ->actions([
                                        Action::make('view')
                                            ->button()
                                            ->label('Ver receptores')
                                            ->icon('heroicon-o-eye')
                                            ->link()
                                            ->url($this->getResource()::getUrl('receivers', ['record' => $sender]), shouldOpenInNewTab: true),
                                    ])
                                    ->sendToDatabase(User::all());
                            }),
                    ])
                    ->button()
                    ->label('Acciones')
                    ->icon('tabler-cash-edit')
                    ->color('gray')
                    ->size(Size::Small)
                ])
                ->bulkActions([
                    BulkActionGroup::make([
                        DeleteBulkAction::make(),
                    ]),
                ]);
        }

        return $table
            ->searchDebounce('200ms')
            ->recordTitleAttribute('fname')
            ->defaultSort('created_at', direction: 'desc')
            ->recordUrl("#")
            ->columns([
                TextColumn::make('fname')
                    ->label('Nombre')
                    ->searchable()
                    ->formatStateUsing(fn ($record) => $record->fname . ' ' . $record->lname),

                TextColumn::make('document_number')
                    ->searchable()
                    ->label('Cédula')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->color('primary')
                    ->getStateUsing(function ($record) {
                        return $record->phones()
                            ->where('is_primary', true)
                            ->first()
                            ?->number
                            ?? $record->phones()->latest('id')->first()?->number
                            ?? '-';
                    })
                    ->url(function ($record) {
                        return $record->phones()
                            ->where('is_primary', true)
                            ->first()
                            ?->number_url
                            ?? $record->phones()->latest('id')->first()?->number_url;
                    }),

                TextColumn::make('address')
                    ->label('Dirección')
                    ->width('30%')
                    ->getStateUsing(function ($record) {
                        return $record->addresses()
                            ->where('is_primary', true)
                            ->first()
                            ?->full_address
                            ?? $record->addresses()->latest('id')->first()?->full_address
                            ?? '-';
                    })
                    ->url(function ($record) {
                        return $record->addresses()
                            ->where('is_primary', true)
                            ->first()
                            ?->google_maps_url
                            ?? $record->addresses()->latest('id')->first()?->google_maps_url;
                    })
                    ->openUrlInNewTab()
                    ->wrap()
                    ->lineClamp(2),

                IconColumn::make('newsletter')
                    ->boolean()
                    ->label('Boletin')
                    ->toggleable(isToggledHiddenByDefault: true),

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
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('view-receiver')
                        ->label('Ver Receptor')
                        ->icon('heroicon-o-eye')
                        ->schema(ReceiverForm::configure(Schema::make())->getComponents())
                        ->fillForm(fn ($record) => $record->attributesToArray())
                        ->disabledForm()
                        ->modalSubmitAction(false)
                        ->modalWidth('xl')
                        ->modalHeading(fn ($record) => new HtmlString(
                            '<span class="fi-header">
                                Ver Receptor
                                <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #'
                            . str_pad($record->id, 4, '0', STR_PAD_LEFT) .
                            '</span>
                            </span>'
                        )),

                    Action::make("edit-receiver")
                        ->label('Editar Receptor')
                        ->icon('heroicon-o-pencil-square')
                        ->extraAttributes(['wire:navigate' => ''])
                        ->url(fn ($record) => "/receivers/{$record->id}/edit"),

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
                                ->emptyStateDescription('No hay actividades registradas para este receptor.')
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
                                   subjectScopes: [Receiver::class],
                                   actions: [
                                        Action::make('view-receiver')
                                            ->label('Ver Receptor')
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
                                            ->icon('heroicon-o-users')
                                            ->schema(ReceiverForm::configure(Schema::make())->getComponents())
                                            ->fillForm(function (array $arguments) {
                                                $activity = Activity::find($arguments['activity_id']);
                                                $receiver = Receiver::find($activity->subject_id);
                                                return $receiver->attributesToArray();
                                            })
                                            ->disabledForm()
                                            ->modalSubmitAction(false)
                                            ->modalWidth('xl')
                                            ->modalHeading(fn (array $arguments) => new HtmlString(
                                                '<span class="fi-header">
                                                    Ver Receptor
                                                    <span style="font-size: 14px;font-weight: 200;color: #a9a9a9;"> | #'
                                                . str_pad(Activity::find($arguments['activity_id'])->subject_id, 4, '0', STR_PAD_LEFT) .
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
                                            return 'heroicon-o-users';
                                        }

                                        // Mapeo de campos a iconos
                                        $fieldIconMap = [
                                            'fname' => 'heroicon-o-user',
                                            'lname' => 'heroicon-o-user',
                                            'document_number' => 'heroicon-o-identification',
                                            'document_type' => 'heroicon-o-document-text',
                                            'email' => 'heroicon-o-envelope',
                                            'notes' => 'heroicon-o-chat-bubble-left-right',
                                            'newsletter' => 'heroicon-o-bell',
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
                                ->getRecordTitleUsing(Receiver::class, fn (Receiver $receiver) => "#" . str_pad($receiver->id, 4, '0', STR_PAD_LEFT))
                                ->attributeLabels([
                                    'fname' => 'El nombre del receptor',
                                    'lname' => 'Los apellidos del receptor',
                                    'document_number' => 'El número de identificación',
                                    'document_type' => 'El tipo de identificación',
                                    'email' => 'El correo electrónico',
                                    'notes' => 'Las notas del receptor',
                                    'newsletter' => 'La suscripción al boletín',
                                ])
                                ->attributeLabel('newsletter', 'la suscripción al boletín', [Receiver::class])
                                ->modifyEventDescriptionUsing(function (string $eventDescription, Activity $activity, string $recordTitle, ?string $causerName, ?string $changesSummary) {

                                    //Receiver
                                    if($activity->subject_type == Receiver::class && $activity->event == 'created') return "**{$causerName}** creó el receptor **{$recordTitle}** del remitente";
                                    if($activity->subject_type == Receiver::class && $changesSummary && !$activity->batch_uuid) return "**{$causerName}** actualizó el receptor **{$recordTitle}** del remitente. Cambio {$changesSummary}";
                                    if($activity->subject_type == Receiver::class && $changesSummary && !$activity->batch_uuid || $activity->subject_type == Receiver::class && !$changesSummary) return "**{$causerName}** actualizó el receptor **{$recordTitle}** del remitente";

                                    //Sender
                                    if (!$changesSummary && $activity->event == 'updated') return "**{$causerName}** actualizó el remitente"; // Sino hay cambios es usado como titulo del batch icon
                                    if(!$activity->batch_uuid) return "{$eventDescription}"; //si no hay batch_uuid, es un evento individual presentar normal
                                    return "Cambio {$changesSummary}"; //si hay batch_uuid, es un evento batch presentar cambios solamente
                                })
                                ->attributeValues([
                                    'newsletter' => fn (?bool $value) => $value ? 'Si' : 'No',
                                ])
                                ->attributeValue('document_type', fn ($value) => $value === 'cedula' ? 'Cédula' : ($value === 'pasaporte' ? 'Pasaporte' : 'Social Security Number'), [Receiver::class]);
                        }),

                    DeleteAction::make()
                        ->modalHeading('¿Seguro que deseas borrar este receptor?')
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
                                ->title('Receptor eliminado')
                                ->body('El receptor ha sido eliminado satisfactoriamente.')
                                ->send();

                            // Notificación de base de datos para todos los usuarios
                            $user = Auth::user();
                            Notification::make()
                                ->success()
                                ->icon('heroicon-o-trash')
                                ->title("{$user->name} eliminó un receptor")
                                ->body('Se ha eliminado un receptor del remitente ' . Str::markdown('**' . str_pad(intval($sender->id), 4, '0', STR_PAD_LEFT) . '**') . '.')
                                ->actions([
                                    Action::make('view')
                                        ->button()
                                        ->label('Ver receptores')
                                        ->icon('heroicon-o-eye')
                                        ->link()
                                        ->url($this->getResource()::getUrl('receivers', ['record' => $sender]), shouldOpenInNewTab: true),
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
