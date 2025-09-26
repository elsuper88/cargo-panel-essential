<?php
//  Repeater para mobiles funcional
           RepeatableEntry::make('items_mobile')
                ->hiddenLabel()
                ->state(function ($get) {
                    //Agregar el index a cada item para poder editarlos
                    $state = $get('items');
                    $state = collect($state)->map(function ($item, $index) {
                        $item['index'] = $index;
                        return $item;
                    });
                    return $state;
                })
                ->columnSpanFull()
                ->schema(function ($get) {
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
                                    TextEntry::make('name')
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
                                                    ->icon('heroicon-o-pencil')
                                                    ->modalHeading('Editar Artículo')
                                                    ->modalSubmitActionLabel('Editar')
                                                    // Para llenar el formulario con los datos del item del repeater escondido
                                                    ->fillForm(fn ($get) => [
                                                        'name'  => $get('name'),
                                                        'index' => $get('index'),
                                                        'qty'   => $get('qty'),
                                                        'description' => $get('description'),
                                                    ])
                                                    ->schema([

                                                        TextInput::make('index')
                                                            ->label('Index'),
                                                        TextInput::make('name')
                                                            ->label('Nombre')
                                                            ->required(),
                                                        TextInput::make('qty')
                                                            ->label('Cantidad')
                                                            ->numeric()
                                                            ->required(),
                                                        TextInput::make('description')
                                                            ->label('Descripción')
                                                            ->required(),
                                                    ])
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
                                           
                                    ]),
                               
                            ])
                    ];
                })->contained(false);
