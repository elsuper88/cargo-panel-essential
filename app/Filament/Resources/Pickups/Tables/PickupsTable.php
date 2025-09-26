<?php

namespace App\Filament\Resources\Pickups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconSize;
use Carbon\Carbon;
use App\Models\SenderAddress;
use App\Models\SenderPhone;
use Jenssegers\Agent\Agent;
use Illuminate\Support\HtmlString;
use Filament\Actions\ActionGroup;

class PickupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->selectable(false)
            ->columns([
                TextColumn::make('id')
                    ->numeric()
                    ->label('N°')
                    ->sortable()
                    ->color('primary')
                    ->formatStateUsing(function ($record) {
                        $formattedNumber = str_pad($record->id, 4, '0', STR_PAD_LEFT);
                        return "<div class='text-primary space-y-0'><strong>#{$formattedNumber}</strong>";
                    })
                    ->html()
                    ->alignment(Alignment::Start),

                TextColumn::make('sender.full_name')
                    ->searchable(['fname', 'lname'])
                    ->label('Remitente')
                    ->limit(17)
                    ->tooltip(function (TextColumn $column, $record): ?string {
                        $state = $record->sender->full_name;
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        return $state;
                    }),

                TextColumn::make('type')
                    ->searchable()
                    ->label('Razón')
                    ->sortable(),

                TextColumn::make('senderPhone.number')
                    ->label('Teléfono')
                    ->formatStateUsing(function ($record) {
                        return $record->senderPhone?->number ?? '-';
                    })
                    ->searchable()
                    ->url(function ($record) {
                        return $record->senderPhone?->number_url;
                    })
                    ->openUrlInNewTab(),

                IconColumn::make('status.id')
                    ->label('')
                    ->icon('tabler-map-pin-share')
                    ->width('1%')
                    ->color('primary')
                    ->url(function ($record) {
                        return $record->senderAddress?->google_maps_url;
                    })
                    ->extraAttributes([
                        'style' => 'padding-right: 0.4rem;margin-right: 0px;'])
                    ->openUrlInNewTab()
                    ->size(IconSize::Medium),

                TextColumn::make('senderAddress.full_address')
                    ->label('Dirección')
                    ->formatStateUsing(function ($record) {
                        return $record->senderAddress?->full_address ?? '-';
                    })
                    ->openUrlInNewTab()
                    ->limit(35)
                    ->tooltip(function (TextColumn $column, $record): ?string {
                        $state = $record->senderAddress?->full_address;
                        if (!$state) {
                            return null;
                        }

                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        return $state;
                    })
                    ->extraAttributes([
                        'style' => 'padding-left: 0px;margin-left: 0px;']),

                TextColumn::make('date')
                        ->label('Fecha de recogida')
                        ->sortable()
                        ->formatStateUsing(function ($state, $record) {
                            $date = Carbon::parse($record->date)->format('M d, Y');
                            $time = Carbon::parse($record->time)->format('h:iA');
                            return "<div class='space-y-0'><span>{$date} | {$time}</span></div>";
                        })
                        ->html()
                        ->alignment(Alignment::Start),

                TextColumn::make('status.name')
                    ->label('Estado')
                    ->badge()
                    ->color(function($record){
                        return $record->status->color;
                    }),

                TextColumn::make('beforeorafter')
                    ->label('Antes / Despues')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('receiver.full_name')
                    ->label('Consignatario')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('user.name')
                    ->label('Creada por')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Creada')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->label('Actualizada')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
            ActionGroup::make([
                ViewAction::make()
                    ->modalWidth('5xl')
                    ->stickyModalHeader()
                    ->stickyModalFooter()
                    ->slideOver(fn() => self::getDivice()),
                EditAction::make()
                    ->modalWidth('5xl')
                    ->color('gray')
                    ->slideOver(fn() => self::getDivice())
                    ->stickyModalHeader()
                    ->stickyModalFooter()
                    ->modalSubmitAction(function ($action){
                        return $action
                                   ->label('Actualizar recogida')
                                   ->icon('heroicon-o-truck');
                     })
                     ->modalHeading(fn($record) => self::getEditModalHeading($record,'Editar')),
            ])
            ])
            ->toolbarActions([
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

    protected static function getEditModalHeading($record,$operation)
    {

        $senderName = $record->sender->full_name;
        $formatedID = str_pad($record->id, 4, '0', STR_PAD_LEFT);

        return new HtmlString(<<<HTML
            <span>
                {$operation} recogida #{$formatedID}
                <span class="text-sm font-light text-gray-500 dark:text-gray-400"> | 
                {$senderName}
                </span>
            </span>
    
        HTML);

    }
}
