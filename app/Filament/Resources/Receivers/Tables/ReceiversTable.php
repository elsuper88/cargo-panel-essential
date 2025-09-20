<?php

namespace App\Filament\Resources\Receivers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\Size;
use Jenssegers\Agent\Agent;

class ReceiversTable
{
    public static function configure(Table $table): Table
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        if ($isMobile) {
            return $table
                ->searchDebounce('200ms')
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
                        TextColumn::make('primary_address')
                            ->label('Dirección')
                            ->icon('tabler-map-pin')
                            ->iconColor('primary')
                            ->wrap()
                            ->url(function ($record) {
                                return $record->addresses()
                                    ->where('is_primary', true)
                                    ->first()
                                    ?->google_maps_url
                                    ?? $record->addresses()->latest('id')->first()?->google_maps_url;
                            })
                            ->extraAttributes(['class' => 'mobilecolumn']),

                        TextColumn::make('sender.full_name')
                            ->label('Remitente')
                            ->icon('tabler-user')
                            ->iconColor('success')
                            ->wrap(),
                    ])->collapsible(),
                ])
                ->recordActions([
                    ActionGroup::make([
                        EditAction::make(),
                        DeleteAction::make()
                            ->modalHeading('¿Seguro que deseas borrar el Receptor?')
                            ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlo.')
                            ->modalSubmitActionLabel('Si, Borrar')
                            ->modalCancelActionLabel('Cancelar'),
                    ])
                    ->button()
                    ->label('Acciones')
                    ->icon('tabler-cash-edit')
                    ->color('gray')
                    ->size(Size::Small)
                ]);
        }

        return $table
            ->recordAction(false)
            ->searchDebounce('200ms')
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

                TextColumn::make('sender.full_name')
                    ->label('Remitente')
                    ->searchable(['fname', 'lname'])
                    ->sortable(),

                IconColumn::make('newsletter')
                    ->boolean()
                    ->label('Boletin')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make()
                        ->modalHeading('¿Seguro que deseas borrar este Receptor?')
                        ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlo.')
                        ->modalSubmitActionLabel('Si, Borrar')
                        ->modalCancelActionLabel('Cancelar'),
                ])
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->modalHeading('¿Seguro que deseas borrar los receptores seleccionados?')
                        ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlo.')
                        ->modalSubmitActionLabel('Si, Borrar')
                        ->modalCancelActionLabel('Cancelar'),
                ]),
            ]);
    }
}
