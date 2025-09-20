<?php

namespace App\Filament\Resources\ItemCategories\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Illuminate\Support\HtmlString;
use Illuminate\Database\Eloquent\Collection;

class ItemCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->searchDebounce('10ms')
            ->recordTitleAttribute('Categoría')
            ->emptyStateHeading('No hay Categorias')
            ->emptyStateDescription('Al agregar una categoria, podrá ser visible aqui')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->label('Nombre'),

                TextColumn::make('description')
                    ->searchable()
                    ->label('Descripción')
                    ->placeholder('No hay descripción aun'),

                ToggleColumn::make('status_id')
                    ->label('Activa')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->date()
                    ->label('Creada')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->date()
                    ->label('Actualizada')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make()
                        ->modalWidth('sm')
                        ->modalHeading(function ($record) {
                            $formatedID = str_pad($record->id, 4, '0', STR_PAD_LEFT);
                            return new HtmlString(<<<HTML
                                <span class="fi-header">
                                    Vista previa categoría #{$formatedID}
                                </span>
                        HTML);
                        }),

                    EditAction::make()
                        ->modalWidth('sm')
                        ->modalSubmitAction(function ($action) {
                            return $action
                                ->label('Actualizar categoria')
                                ->icon('gmdi-save-o');
                        })
                        ->modalHeading(function ($record) {
                            $formatedID = str_pad($record->id, 4, '0', STR_PAD_LEFT);
                            return new HtmlString(<<<HTML
                                <span class="fi-header">
                                    Editar categoría #{$formatedID}
                                </span>
                        HTML);
                        }),

                    DeleteAction::make()
                        ->disabled(fn ($record) => $record->id == 1),
                ]),
            ])
            //Borrar todo menos la principal
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->using(function (Collection $records) {
                            $records->each(function ($record) {
                                if ($record->id !== 1) {
                                    $record->delete();
                                }
                            });
                        })
                ]),
            ]);
    }
}
