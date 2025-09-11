<?php

namespace App\Filament\Resources\Senders\Pages;

use App\Filament\Resources\Senders\SenderResource;
use App\Filament\Resources\Senders\Schemas\PhoneForm;
use App\Models\SenderPhone;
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

class ManagePhones extends ManageRelatedRecords
{
    protected static string $resource = SenderResource::class;

    protected static string $relationship = 'phones';

    protected static ?string $relatedResource = SenderResource::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationLabel = 'Teléfonos';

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
            "/senders/{$sender->id}/phones"     => "Teléfonos",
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
                Teléfonos <span style="font-size: 25px;font-weight: 200;color: #a9a9a9;"> | $sendername</span>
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
                    $sender = $this->getRecord();
                    $sender->phones()->create($data);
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
                    ->sortable()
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

                ToggleColumn::make('is_primary')
                    ->label('Primario')
                    ->offIcon('heroicon-o-phone')
                    ->onIcon('heroicon-s-phone'),
            ])
            ->filters([
                //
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
                        ->icon('heroicon-c-pencil-square')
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
                        }),
                    
                    TimelineAction::make(),

                    DeleteAction::make()
                        ->modalHeading('¿Seguro que deseas borrar este teléfono?')
                        ->modalDescription('Esta acción es irreversible.')
                        ->modalSubmitActionLabel('Sí, Borrar')
                        ->modalCancelActionLabel('Cancelar'),
                ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
