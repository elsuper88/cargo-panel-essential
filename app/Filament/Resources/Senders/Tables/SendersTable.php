<?php

namespace App\Filament\Resources\Senders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

class SendersTable
{
    public static function configure(Table $table): Table
    {
        return $table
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
                    ->width('40%')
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
                    ->label('Boletín')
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
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->modalHeading('¿Seguro que deseas borrar este Remitente?')
                    ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlo.')
                    ->modalSubmitActionLabel('Sí, Borrar')
                    ->modalCancelActionLabel('Cancelar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->modalHeading('¿Seguro que deseas borrar los remitentes seleccionados?')
                        ->modalDescription('Esta acción es irreversible. Por favor, confirma que quieres eliminarlo.')
                        ->modalSubmitActionLabel('Sí, Borrar')
                        ->modalCancelActionLabel('Cancelar'),
                ]),
            ]);
    }
}
