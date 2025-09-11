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
                    $sender->addresses()->create($data);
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
                    ->formatStateUsing(fn ($record) => $record->address_no .' '. $record->address . ' '. $record->department)
                    ->placeholder('N/A'),
                
                TextColumn::make('zipcode')
                    ->badge()
                    ->color('warning')
                    ->searchable()
                    ->label('Código Postal'),

                TextColumn::make('city')
                    ->searchable([
                        'city',
                        'state',
                        'country',
                    ])
                    ->getStateUsing(fn ($record) => [
                            $record->city,
                            $record->state,
                            $record->country,
                    ])
                    ->badge()
                    ->listWithLineBreaks()
                    ->limitList(1)
                    ->expandableLimitedList()
                    ->label('Location')
                    ->extraAttributes(['class' => 'columnlist']),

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
                        }),

                    DeleteAction::make()
                        ->modalHeading('¿Seguro que deseas borrar esta dirección?')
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
