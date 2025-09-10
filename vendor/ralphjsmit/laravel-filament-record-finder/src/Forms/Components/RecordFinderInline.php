<?php

namespace RalphJSmit\Filament\RecordFinder\Forms\Components;

use Closure;
use Filament\Forms\Components\LivewireField;
use RalphJSmit\Filament\RecordFinder\Livewire\RecordFinderTable;
use RalphJSmit\Filament\RecordFinder\Serialize\Concerns\HasSerialization;

class RecordFinderInline extends LivewireField
{
    use Concerns\HasTable;
    use HasSerialization;

    protected string | Closure | null $modelLabel = null;

    protected string | Closure | null $pluralModelLabel = null;

    protected bool | Closure $isMultiple = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hiddenLabel();
    }

    public function getComponent(): string
    {
        return $this->evaluate($this->component ?? RecordFinderTable::class);
    }

    public function modelLabel(string | Closure | null $label): static
    {
        $this->modelLabel = $label;

        return $this;
    }

    public function pluralModelLabel(string | Closure | null $label): static
    {
        $this->pluralModelLabel = $label;

        return $this;
    }

    public function multiple(bool | Closure $condition = true): static
    {
        $this->isMultiple = $condition;

        return $this;
    }

    public function getModelLabel(): ?string
    {
        return $this->evaluate($this->modelLabel);
    }

    public function getPluralModelLabel(): ?string
    {
        return $this->evaluate($this->pluralModelLabel);
    }

    public function isMultiple(): bool
    {
        return (bool) $this->evaluate($this->isMultiple);
    }

    public function getComponentProperties(): array
    {
        return [
            ...parent::getComponentProperties(),
            'tableQuerySource' => $this->serializeOriginal($this->getTableQuery()),
            'tableStandaloneSource' => $this->serializeOriginal($this->isTableStandalone()),
            'tableColumnsSource' => $this->serializeOriginal($this->getTableColumns()),
            'tableGroupsSource' => $this->serializeOriginal($this->getTableGroups()),
            'tableDefaultGroupSource' => $this->serializeOriginal($this->getTableDefaultGroup()),
            'tableDeselectAllRecordsWhenFilteredSource' => $this->serializeOriginal($this->shouldTableDeselectAllRecordsWhenFiltered()),
            'tableGroupingSettingsHiddenSource' => $this->serializeOriginal($this->areTableGroupingSettingsHidden()),
            'tableFiltersSource' => $this->serializeOriginal($this->getTableFilters()),
            'tableHeaderActionsSource' => $this->serializeOriginal($this->getTableHeaderActions()),
            'tableActionsSource' => $this->serializeOriginal($this->getTableActions()),
            'tableBulkActionsSource' => $this->serializeOriginal($this->getTableBulkActions()),
            'tableEmptyStateActionsSource' => $this->serializeOriginal($this->getTableEmptyStateActions()),
            'tablePaginationPageOptionsSource' => $this->serializeOriginal($this->getTablePaginationPageOptions()),
            'modifyTableCallbackSource' => $this->serializeOriginal($this->getModifyTableCallback()),
            'modelLabel' => $this->getModelLabel(),
            'pluralModelLabel' => $this->getPluralModelLabel(),
            'isMultiple' => $this->isMultiple(),
        ];
    }
}
