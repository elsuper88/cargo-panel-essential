<?php

namespace App\Filament\Resources\Items\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Jenssegers\Agent\Agent;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordAction(false)
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->label('Nombre'),
                TextColumn::make('price')
                    ->sortable()
                    ->label('Precio')
                    ->formatStateUsing(function ($state) {
                        return '$' . number_format($state, 2, '.', ',');
                    }),
                TextColumn::make('category.name')
                    ->searchable()
                    ->badge()
                    ->label('Categoría'),
                TextColumn::make('user.name')
                    ->label('Creado por')
                    ->sortable(),
                ToggleColumn::make('status_id')
                    ->label('Activo')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->date()
                    ->label('Creado')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->date()
                    ->label('Actualizado')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make()
                        ->slideOver(fn() => self::getDivice())
                        ->modalAutofocus(false),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function getDivice(): bool
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        return $isMobile;
    }
}
