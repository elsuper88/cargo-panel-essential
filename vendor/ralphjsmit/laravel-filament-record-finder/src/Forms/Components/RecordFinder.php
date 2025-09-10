<?php

namespace RalphJSmit\Filament\RecordFinder\Forms\Components;

use Filament\Actions;
use Filament\Forms;
use Filament\Schemas;
use Filament\Support;
use RalphJSmit\Filament\RecordFinder\Serialize;

class RecordFinder extends Forms\Components\Field implements Schemas\Components\Contracts\HasAffixActions
{
    use Concerns\HasTable;
    use RecordFinder\CanBeInline;
    use RecordFinder\CanFormatState;
    use RecordFinder\HasAffixes;
    use RecordFinder\HasModelLabel;
    use RecordFinder\HasOpenModalAction;
    use RecordFinder\HasRecordState;
    use RecordFinder\HasRelationship;
    use RecordFinder\IsMultiple;
    use RecordFinder\IsReorderable;
    use Serialize\Concerns\HasSerialization;
    use Support\Concerns\HasPlaceholder;

    protected string $view = 'filament-record-finder::forms.components.record-finder';

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn (self $component): Actions\Action => $component->getOpenModalAction(),
        ]);
    }
}
