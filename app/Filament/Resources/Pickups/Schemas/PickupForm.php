<?php

namespace App\Filament\Resources\Pickups\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Actions\Action;
use Carbon\Carbon;
use Jenssegers\Agent\Agent;
use RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinder;
use App\Models\Sender;
use App\Models\Receiver;
use App\Models\SenderAddress;
use App\Models\SenderPhone;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Blade;
use DefStudio\SearchableInput\Forms\Components\SearchableInput;
use DefStudio\SearchableInput\DTO\SearchResult;
use App\Models\Item;
use Filament\Forms\Components\CheckboxList;
use App\Filament\Resources\Senders\Schemas\AddressForm;
use Filament\Actions\CreateAction;
use App\Filament\Resources\Senders\Schemas\PhoneForm;
use Filament\Infolists\Components\TextEntry;
use Filament\Actions\ActionGroup;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Components\Icon;
use Filament\Support\Enums\FontWeight;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Flex;
use Filament\Support\Enums\TextSize;
use Filament\Schemas\Components\Livewire;










class PickupForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                        Grid::make(4)
                            ->columnSpanFull()
                            ->schema([
                            Select::make('type')
                                ->placeholder('Seleccione una opción')
                                ->label('Tipo de orden')
                                ->required()
                                ->native(false)
                                ->skipRenderAfterStateUpdated()
                                ->options([
                                    'Recoger'           => 'Recoger',
                                    'Entregar'          => 'Entregar',
                                    'Cobro'             => 'Cobro',
                                    'Cotizar(estimado)' => 'Cotizar(estimado)',
                                ]),
                                
                            DatePicker::make('date')
                                ->label('Fecha')
                                ->required()
                                ->native(false)
                                ->displayFormat('d F Y')
                                ->closeOnDateSelection()
                                ->locale('es')
                                ->columnSpan(1)
                                ->skipRenderAfterStateUpdated()
                                ->default(Carbon::now()),

                            TimePicker::make('time')
                                ->label('Hora')
                                ->native(true)
                                ->seconds(false)
                                ->hoursStep(1)
                                ->minutesStep(1)
                                ->default(Carbon::now()),
                                
                            Select::make('beforeorafter')
                                ->placeholder('Seleccione una opción')
                                ->label('Antes / despues')
                                ->native(false)
                                ->skipRenderAfterStateUpdated()
                                ->options([
                                    'N/A'      => 'N/A',
                                    'Antes'    => 'Antes',
                                    'Despues'  => 'Despues'
                                ]),
                        ]),

                        ...self::getItemsRepeater(),

                        Grid::make(3)
                            ->columnSpanFull()
                            ->schema([

                            Select::make('sender_address_id')
                                ->afterLabel(Schema::end([
                                    CreateAction::make('addAddress')
                                        ->model(SenderAddress::class)
                                        ->hidden(fn ($operation) => $operation === 'view')
                                        ->label('Agregar')
                                        ->icon('heroicon-o-plus')
                                        ->schema(AddressForm::getSchema())
                                        ->slideOver(fn() => self::getDivice())
                                        ->modalWidth('md')
                                        ->successNotificationTitle('Dirección agregada')
                                        ->mutateDataUsing(function (array $data, $get): array {
                                            $data['sender_id'] = $get('sender_id');
                                            return $data;
                                        })
                                        ->after(function ($set,$record) {
                                            $set('sender_address_id', $record->id);
                                        })
                                ]))
                                ->wrapOptionLabels(false)
                                ->selectablePlaceholder(false)
                                ->hint(new HtmlString(Blade::render('<x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="mountedTableActionsData.0.sender_address_id,mountedActionsData.0.sender_address_id" />')))
                                ->label('Direccion de recogida')
                                ->options(function ($get) {
                                    return SenderAddress::where('sender_id', $get('sender_id'))
                                        ->get()
                                        ->pluck('full_address', 'id')
                                        ->toArray();
                                })
                                ->placeholder('Seleccione')
                                ->required()
                                ->validationMessages([
                                        'required' => 'Debe seleccionar una dirección',
                                ])
                                ->extraAttributes(['class' => 'selecttruncate selectaddAndEdit'])
                                ->native(false)
                                ->editOptionForm(AddressForm::getSchema())
                                ->editOptionAction(fn ($action) =>
                                    $action->modalHeading('Editar Dirección')
                                            ->modalSubmitActionLabel('Actualizar')
                                            ->modalAutofocus(false)
                                            ->slideOver(fn() => self::getDivice())
                                            ->modalWidth('md')
                                )
                                ->updateOptionUsing(function (array $data, $state) {
                                    $record = SenderAddress::find($state);
                                    return $record->update($data);
                                })
                                ->fillEditOptionActionFormUsing(function (?string $state) {
                                    if ($state) {
                                        $address = SenderAddress::find($state);
                                        return $address ? $address->toArray() : [];
                                    }
                                    return [];
                                }),

                            Select::make('sender_phone_id')
                                ->label('Teléfono')
                                ->selectablePlaceholder(false)
                                ->afterLabel(Schema::end([
                                    CreateAction::make('addPhone')
                                        ->model(SenderPhone::class)
                                        ->label('Agregar')
                                        ->icon('heroicon-o-plus')
                                        ->hidden(fn ($operation) => $operation === 'view')
                                        ->schema(PhoneForm::getSchema())
                                        ->slideOver(fn() => self::getDivice())
                                        ->modalWidth('xl')
                                        ->successNotificationTitle('Teléfono agregado')
                                        ->mutateDataUsing(function (array $data, $get): array {
                                            $data['sender_id'] = $get('sender_id');
                                            return $data;
                                        })
                                        ->after(function ($set,$record) {
                                            $set('sender_phone_id', $record->id);
                                        })
                                ]))
                                ->options(function ($get) {
                                    return SenderPhone::where('sender_id', $get('sender_id'))
                                        ->get()
                                        ->pluck('number', 'id')
                                        ->toArray();
                                })
                                ->placeholder('Seleccione')
                                ->required()
                                ->validationMessages([
                                        'required' => 'Debe seleccionar un teléfono',
                                ])
                                ->editOptionForm(PhoneForm::getSchema())
                                ->editOptionAction(fn ($action) =>
                                    $action->modalHeading('Editar Teléfono')
                                            ->modalSubmitActionLabel('Actualizar')
                                            ->modalAutofocus(false)
                                            ->slideOver(fn() => self::getDivice())
                                            ->modalWidth('xl')
                                )
                                ->updateOptionUsing(function (array $data, $state) {
                                    $record = SenderPhone::find($state);
                                    return $record->update($data);
                                })
                                ->fillEditOptionActionFormUsing(function (?string $state) {
                                    if ($state) {
                                        $phone = SenderPhone::find($state);
                                        return $phone ? $phone->toArray() : [];
                                    }
                                    return [];
                                })
                                ->native(false),

                            RecordFinder::make('receiver_id')
                                ->query(function ($get) {
                                    $sender = Sender::find($get('sender_id'));
                                    return Receiver::query()->whereBelongsTo($sender);
                                })
                                ->recordLabelAttribute('full_name')
                                ->label('Consignatario')
                                ->badge()
                                ->badgeColor('primary')
                                ->inline()
                                ->placeholder('')
                                ->modelLabel('Seleccione un consignatario o cree uno')
                                ->slideOver(fn() => self::getDivice())
                                ->modalHeading(function (callable $get) {
                                $senderName = optional(Sender::find($get('sender_id')))->full_name;

                                    return new HtmlString(<<<HTML
                                        <span>
                                            Consignatarios
                                            <span class="text-sm font-light text-gray-500 dark:text-gray-400"> | $senderName
                                            </span>
                                        </span>
                                    HTML);
                                })
                                ->openModalActionLabel(fn ($get) => $get('receiver_id') ? 'Cambiar' : 'Seleccionar')
                                ->openModalAction(function ($action) {
                                    return $action->link()->icon(fn ($get) => !$get('receiver_id') ? 'heroicon-o-plus' : 'heroicon-m-arrow-path');
                                })
                                ->modalSubmitActionLabel('Seleccionar'),

                            Textarea::make('comment')
                                ->label('Comentario')
                                ->skipRenderAfterStateUpdated()
                                ->placeholder('Recoger antes de las...')
                                ->columnSpanFull(),
                        ]),

                Hidden::make('status_id')
                    ->skipRenderAfterStateUpdated()
                    ->default(22),

                Hidden::make('user_id')
                    ->skipRenderAfterStateUpdated()
                    ->default(auth()->user()->id),

                Hidden::make('sender_id')
                     ->skipRenderAfterStateUpdated()
                     ->default(fn ($get) => $get('sender')),
            ]);
    }


    protected static function getStyles(): HtmlString
    {

    return new HtmlString(<<<HTML
        <style>
            .fi-section:not(.fi-section-not-contained).fi-compact:not(.fi-divided)>.fi-section-content-ctn>.fi-section-content, .fi-section:not(.fi-section-not-contained).fi-compact.fi-divided>.fi-section-content-ctn>.fi-section-content>* {
                padding: calc(var(--spacing)*2.5)!important;
            }
            /* Necesario para los items mobiles se vean en una sola linea */
            .fi-in-entry-content .fi-sc.fi-inline {
                 display: contents!important;
            }
        </style>
        HTML);
    }

    protected static function getDivice(): bool
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();
        return $isMobile;
    }

    protected static function getItemsRepeater(): array
    {
        return self::getDivice() ? self::getItemsRepeaterMobile() : self::getItemsRepeaterMobile();
    }

    protected static function getItemsRepeaterMobile(): array
    {
        return [

       
            
        Repeater::make('items')
            ->relationship()
            ->extraFieldWrapperAttributes(['style' => 'display: none;'])
            ->schema([
                Hidden::make('qty'),
                Hidden::make('name'),
                Hidden::make('description'),
                Hidden::make('selected_properties'),
                Hidden::make('properties'),
                Hidden::make('time')->dehydrated(false),
            ])
            ->orderColumn('sort')
            ->reorderableWithButtons()
            ->reorderableWithDragAndDrop(false)
            ->live(debounce: 0)
            ->partiallyRenderComponentsAfterStateUpdated(['items_mobile'])
            ->moveUpAction(function (Action $action) {
                return $action
                ->after(function ($set, $get) {
                    $set('time', now()->toTimeString()); //Probocar update de items_mobile
                });
            }),
            

            //Lista de items del repeater adaptado para mobiles
            RepeatableEntry::make('items_mobile')
                ->hiddenLabel()
                ->partiallyRenderComponentsAfterStateUpdated(['items'])
                ->aboveContent([
                    
                    TextEntry::make('title')
                        ->hiddenLabel()
                        ->default('Artículos')
                        ->weight(FontWeight::Bold),
                 
                ])
                ->state(function ($get) {
                    //Agregar el index a cada item para poder editarlos
                    $state = $get('items');
                    $newState = [];
                    $position = 0;
                    foreach ($state as $index => $item) {
                        $itemKey = $index;
                        //array index position

                        //Si properties tiene valor entonces description debe ser vacio
                        $item['properties'] = trim($item['properties']);
                        $item['properties'] = $item['properties'] ? $item['properties'] : null;
                        $item['description'] = $item['properties'] ? null : $item['description'];
                        $item['selected_properties'] = $item['selected_properties'] ?? [];
                        $item['index'] = $index;
                        $item['nameandindex'] = [
                            'position' => $position++,
                            'name' => $item['name'],
                            'index' => $index,
                        ];
                        //convertir a string
                        $item['nameandindex'] = json_encode($item['nameandindex']);
                        $newState[$itemKey] = $item;
                    }
                    return $newState;
                })
                ->columnSpanFull()
                ->schema(function ($get,$set) {
                    //Obligatorio usar return para poder usar $get
                    return [
                        Section::make("itemsection")
                            ->heading("")
                            ->secondary()
                            ->columnSpanFull()
                            ->compact()
                            // Para mostrar y ocultar Seccion colapsable con informacion extra
                            ->extraAttributes([
                                'x-data' => '{
                                    showDescription: false,
                                    toggleDescription() { this.showDescription = !this.showDescription }
                                }',
                                'x-on:click.outside' => 'showDescription = false',
                            ])
                            ->schema([
                            
                            //Campo oculto solo para poder extraer el dato con $get
                            TextEntry::make('index')->hidden(),
                            TextEntry::make('name')->hidden(),
                            
                            //Sections que representan el titulo de cada item para tener por ejemplo: 2x Camisa  (Icon de bajar/subir) ActionGroup
                            Flex::make([
                                Section::make([
                                    TextEntry::make('qty')
                                    ->hiddenLabel()
                                    ->weight(FontWeight::Bold)
                                    ->color('primary')
                                    ->formatStateUsing(function ($state) {
                                            return $state . ' x';
                                    }),
                                ])
                                ->grow(false)
                                ->contained(false)
                                ->extraAttributes([
                                    'style' => 'margin-right: -1rem;',
                                ]),
                                 
                                Section::make([
                                    TextEntry::make('nameandindex')
                                        ->formatStateUsing(function ($state) {
                                            $state = json_decode($state);
                                            return $state->name;
                                        })
                                        ->weight(FontWeight::Bold)
                                        ->hiddenLabel()
                                        // Probocar que toda la seccion de descripcion colapse al hacer click
                                        ->extraAttributes([
                                            'x-on:click.stop' => 'toggleDescription()',
                                        ])
                                        // Sino tiene Schema::end $get no funciona
                                        ->afterContent(Schema::end([
                    
                                            Icon::make('heroicon-m-chevron-down')
                                                ->color('gray')
                                                // Probocar que toda la seccion de descripcion colapse al hacer click en el icon
                                                ->extraAttributes([
                                                    'x-on:click.stop' => 'toggleDescription()',
                                                    'x-bind:style' => 'showDescription ? "transform: rotate(180deg);" : ""',
                                                    'class' => 'transition-transform duration-200 cursor-pointer'
                                                ]),
                                            
                    
                                            ActionGroup::make([
                                                Action::make("edit")
                                                    ->label('Editar')
                                                    ->modalWidth('md')
                                                    ->slideOver(fn() => self::getDivice())
                                                    ->icon('heroicon-o-pencil')
                                                    ->modalHeading('Editar artículo')
                                                    ->modalSubmitActionLabel('Actualizar')
                                                    // Para llenar el formulario con los datos del item del repeater escondido
                                                    ->fillForm(fn ($get) => [
                                                        'name'  => $get('name'),
                                                        'index' => $get('index'),
                                                        'qty'   => $get('qty'),
                                                        'description' => $get('description'),
                                                    ])
                                                    ->schema([

                                                        Hidden::make('index'),

                                                        TextInput::make('qty')
                                                            ->label('Cantidad')
                                                            ->numeric()
                                                            ->required(),

                                                        TextInput::make('name')
                                                            ->label('Nombre')
                                                            ->required(),
                                                        
                                                        TextInput::make('description')
                                                            ->label('Descripción')
                                                            ->required(),
                                                    ])
                                                    ->action(function ($data, $livewire, array $mountedActions, $get, $set) {
                                                        //$parentFormData = $mountedActions[0]->getRawData();
                                                        //dd($parentFormData);
                                                        $items = $get('../../items');
                                                        $item = $items[$data['index']];
                                                        $item['name'] = $data['name'];
                                                        $item['qty'] = $data['qty'];
                                                        $item['description'] = $data['description'];
                                                        $items[$data['index']] = $item;
                                                        $set('../../items', $items);

                                                    }),

                                                 Action::make('moveUp')
                                                     ->label('Mover arriba')
                                                     ->icon('heroicon-o-arrow-up')
                                                     ->color('secondary')
                                                     ->action(function ($component, $livewire) {
                                                         $state = $component->getState();
                                                         $state = json_decode($state);
                                                         $itemIndex = $state->index;
                                                         $livewire->js('$wire.mountAction(\'moveUp\', ' . json_encode(['item' => $itemIndex]) . ', ' . json_encode(['schemaComponent' => 'mountedActionSchema0.items']) . ');');
                                                         return;
                                                     }),

                                                 Action::make('moveDown')
                                                     ->label('Mover abajo')
                                                     ->icon('heroicon-o-arrow-down')
                                                     ->color('secondary')
                                                     ->action(function ($component, $livewire) {
                                                         $state = $component->getState();
                                                         $state = json_decode($state);
                                                         $itemIndex = $state->index;
                                                         $livewire->js('$wire.mountAction(\'moveDown\', ' . json_encode(['item' => $itemIndex]) . ', ' . json_encode(['schemaComponent' => 'mountedActionSchema0.items']) . ');');
                                                         return;
                                                        }),
                                                 Action::make('delete')
                                                     ->label('Eliminar')
                                                     ->icon('heroicon-o-trash')
                                                     ->color('danger')
                                                     ->requiresConfirmation()
                                                     ->modalHeading('Eliminar artículo')
                                                     ->modalDescription('¿Estás seguro de querer eliminar este artículo? Esta acción no se puede deshacer.')
                                                     ->modalSubmitActionLabel('Si, eliminar')
                                                     ->action(function ($get, $set, $component) {
                                                         $state = $component->getState();
                                                         $state = json_decode($state);
                                                         $itemIndex = $state->index;

                                                         $items = $get('../../items');
                                                         unset($items[$itemIndex]);
                                                         $items = array_values($items);
                                                         
                                                         $set('../../items', $items);
                                                         return;
                                                     }),

                                            ])->dropdownPlacement('bottom-end')
                                        ])),
                                    ])->contained(false),

                                ]),
                
                                
                                Section::make('description_section')
                                    ->heading('')
                                    ->compact()
                                    ->hiddenJs(<<<'JS'
                                        showDescription ? false : true
                                    JS)
                                    ->contained(false)
                                    // Parte del codigo para mostrar y ocultar Seccion colapsable con informacion extra
                                    ->extraAttributes([
                                        'x-show' => 'showDescription',
                                        'x-transition:enter' => 'transition ease-out duration-200',
                                        'x-transition:enter-start' => 'opacity-0 transform scale-95',
                                        'x-transition:enter-end' => 'opacity-100 transform scale-100',
                                        'x-transition:leave' => 'transition ease-in duration-150',
                                        'x-transition:leave-start' => 'opacity-100 transform scale-100',
                                        'x-transition:leave-end' => 'opacity-0 transform scale-95'
                                    ])
                                    ->schema([
                                        // Aqui van los campos / informacion extra del item a mostrar al colapsar
                                        TextEntry::make('description')
                                            ->hiddenLabel()
                                            ->visible(fn($get) => $get('properties') == null),
                                        

                                        \App\Filament\Infolists\Components\PropertiesListEntry::make('propiedades')
                                            ->hiddenLabel()
                                            ->visible(fn($get) => $get('properties') != null)
                                            ->state(function ($get) {
                                                return [
                                                    'properties' => $get('properties'),
                                                    'selected_properties' => $get('selected_properties')
                                                ];
                                            }),

                                        TextEntry::make('selected_properties')->hidden(),
                                        TextEntry::make('properties')->hidden(),
                                        
                                        
                                           
                                    ]),
                               
                            ])
                    ];
                })->contained(false)
                  ->belowContent(Schema::center([
                    Action::make('addItem')
                        ->label('Agregar Artículo')
                        ->icon('heroicon-o-plus')
                        ->button()
                        ->modalHeading('Agregar Artículo')
                        ->modalSubmitActionLabel('Agregar')
                        ->modalWidth('md')
                        ->color('gray')
                        ->extraAttributes(['style' => 'margin-top: 1rem;'])
                        ->slideOver(fn() => self::getDivice())
                        ->schema([
                            TextInput::make('qty')
                                ->label('Cantidad')
                                ->numeric()
                                ->default(1)
                                ->placeholder('1.00')
                                ->required(),

                            SearchableInput::make('name')
                                ->label('Nombre')
                                ->required()
                                ->placeholder('Empieza a escribir para buscar')
                                ->searchUsing(function(string $search){
                                    return Item::query()
                                        ->where('name', 'like', "%$search%")
                                        ->limit(15)
                                        ->get()
                                        ->map(fn ($item) => SearchResult::make(
                                            $item->name,
                                            new HtmlString(
                                                filled($item->properties)
                                                    ? sprintf(
                                                        '<span class="flex items-center gap-x-3 justify-between"><span>%s</span>%s</span>',
                                                        e($item->name),
                                                        Blade::render('<x-tabler-settings-2 class="fi-ta-icon-item fi-ta-icon-item-size-md h-5 w-5 fi-color-custom text-custom-500 dark:text-custom-400 fi-color-primary" style="--c-400:var(--primary-400);--c-500:var(--primary-500);"/>')
                                                    )
                                                    : "<span>{$item->name}</span>"
                                            )
                                        )->withData('name', $item->name)
                                         ->withData('description', $item->description)
                                         ->withData('properties', $item->properties)
                                        )
                                        ->toArray();
                                })
                                ->onItemSelected(function(SearchResult $item, $set){
                                    $set('description', $item->get('description'));
                                    $set('properties', $item->get('properties'));
                                }),
        
                            Group::make([
                                TextInput::make('description')
                                    ->visible(fn ($get) => !filled($get('properties')))
                                    ->label('Descripción')
                                    ->placeholder('Descripción del artículo')
                                    ->afterLabel(function ($component) {
                                        $statePath = $component->getStatePath();
                                        $statePath = str_replace('description', 'name', $statePath);
                                        return new HtmlString(Blade::render('<x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="' . $statePath . '" />'));
                                    }),
                                
                                Section::make('properties_section')
                                    ->visible(fn ($get) => filled($get('properties')))
                                    ->secondary()
                                    ->heading(function () {
                                        $iconHtml = Blade::render('<x-tabler-settings-2 class="fi-ta-icon-item fi-ta-icon-item-size-md h-5 w-5 fi-color-custom text-custom-500 dark:text-custom-400 fi-color-primary" style="--c-400:var(--primary-400);--c-500:var(--primary-500);" />');
                                        return new HtmlString(<<<HTML
                                            <div class="inline-flex items-center gap-x-2 text-sm font-medium leading-6 text-gray-950 dark:text-white">
                                                {$iconHtml}
                                                <span>Propiedades</span>
                                            </div>
                                        HTML);
                                    })
                                    ->collapsible()
                                    ->compact()
                                    ->schema([
                                        CheckboxList::make('selected_properties')
                                            ->hiddenLabel()
                                            ->options(function ($get) {
                                                $properties = $get('properties');
                                                if (!filled($properties)) {
                                                    return [];
                                                }
                                                $propertyArray = is_string($properties) 
                                                    ? array_map('trim', explode(',', $properties))
                                                    : (array) $properties;
                                                return array_combine($propertyArray, $propertyArray);
                                            })
                                            ->afterStateUpdated(function ($state, $set) {
                                                // Convertir array de propiedades seleccionadas a string
                                                $description = is_array($state) ? implode(', ', array_filter($state)) : '';
                                                $set('description', $description);
                                            })
                                            ->columns(2)
                                            ->live()
                                    ]),
                            ]),
                                
                            Hidden::make('properties'),
                        ])
                        ->action(function ($set, $get, $data) {
                            //agregar el item al repeater
                            $set('items', [...$get('items'), $data]);
                        }),
                    ])
                ),

                Placeholder::make('customstyle')
                    ->hiddenLabel()
                    ->content(fn() => self::getStyles())
                    ->columnSpanFull(),
        ];

    }
    protected static function getItemsRepeaterDesktop(): array
    {
        return [
            Repeater::make('items')
                ->relationship()
                ->label('Artículos')
                ->columnSpanFull()
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                ->table([
                    TableColumn::make('Cant.')->width('10%')->alignment(Alignment::Start),
                    TableColumn::make('Nombre')->width('35%')->alignment(Alignment::Start),
                    TableColumn::make('Descripción')->alignment(Alignment::Start),
                ])
                ->schema([
                    TextInput::make('qty')
                       ->required()
                       ->numeric()
                       ->default(1)
                       ->placeholder('1.00')
                       ->label('Cantidad'),

                    SearchableInput::make('name')
                        ->searchUsing(function(string $search){
                            return Item::query()
                                ->where('name', 'like', "%$search%")
                                ->limit(15)
                                ->get()
                                ->map(fn ($item) => SearchResult::make(
                                    $item->name,
                                    new HtmlString(
                                        filled($item->properties)
                                            ? sprintf(
                                                '<span class="flex items-center gap-x-3 justify-between"><span>%s</span>%s</span>',
                                                e($item->name),
                                                Blade::render('<x-tabler-settings-2 class="fi-ta-icon-item fi-ta-icon-item-size-md h-5 w-5 fi-color-custom text-custom-500 dark:text-custom-400 fi-color-primary" style="--c-400:var(--primary-400);--c-500:var(--primary-500);"/>')
                                            )
                                            : "<span>{$item->name}</span>"
                                    )
                                )->withData('name', $item->name)
                                 ->withData('description', $item->description)
                                 ->withData('properties', $item->properties)
                                )
                                ->toArray();
                        })
                        ->onItemSelected(function(SearchResult $item, $set){
                            $set('description', $item->get('description'));
                            $set('properties', $item->get('properties'));
                        }),

                    Group::make([
                        TextInput::make('description')
                            ->visible(fn ($get) => !filled($get('properties')))
                            ->label('Descripción')
                            ->placeholder('Descripción del artículo')
                            ->beforeContent(function ($component) {
                                $statePath = $component->getStatePath();
                                $statePath = str_replace('description', 'name', $statePath);
                                return new HtmlString(Blade::render('<x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="' . $statePath . '" />'));
                            }),
                        
                        Section::make('properties_section')
                            ->visible(fn ($get) => filled($get('properties')))
                            ->heading(function () {
                                $iconHtml = Blade::render('<x-tabler-settings-2 class="fi-ta-icon-item fi-ta-icon-item-size-md h-5 w-5 fi-color-custom text-custom-500 dark:text-custom-400 fi-color-primary" style="--c-400:var(--primary-400);--c-500:var(--primary-500);" />');
                                return new HtmlString(<<<HTML
                                    <div class="inline-flex items-center gap-x-2 text-sm font-medium leading-6 text-gray-950 dark:text-white">
                                        {$iconHtml}
                                        <span>Propiedades</span>
                                    </div>
                                HTML);
                            })
                            ->collapsible()
                            ->collapsed()
                            ->compact()
                            ->extraAttributes(['style' => 'padding-left: 0.75rem;'])
                            ->schema([
                                CheckboxList::make('selected_properties')
                                    ->label('')
                                    ->options(function ($get) {
                                        $properties = $get('properties');
                                        if (!filled($properties)) {
                                            return [];
                                        }
                                        $propertyArray = is_string($properties) 
                                            ? array_map('trim', explode(',', $properties))
                                            : (array) $properties;
                                        return array_combine($propertyArray, $propertyArray);
                                    })
                                    ->afterStateUpdated(function ($state, $set) {
                                        // Convertir array de propiedades seleccionadas a string
                                        $description = is_array($state) ? implode(', ', array_filter($state)) : '';
                                        $set('description', $description);
                                    })
                                    ->columns(2)
                                    ->live()
                            ]),
                    ]),
                        
                    Hidden::make('properties'),
                ])
                ->defaultItems(1)
                ->addActionLabel('Agregar Artículo'),
        ];
    }
}
