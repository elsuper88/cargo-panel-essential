<?php

namespace RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinder;

use Closure;
use Filament\Actions;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;
use RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinderInline;

trait HasOpenModalAction
{
    protected ?Closure $modifyOpenModalActionUsing = null;

    protected string | Closure | null $openModalActionLabel = null;

    protected array | string | Closure | null $openModalActionColor = null;

    protected string | Closure | null $openModalActionIcon = 'heroicon-o-link';

    protected string | Htmlable | Closure | null $openModalActionModalHeading = null;

    protected string | Htmlable | Closure | null $openModalActionModalDescription = null;

    protected string | Closure | null $openModalActionModalSubmitActionLabel = null;

    protected bool | Closure $openModalActionIsModalSlideOver = false;

    protected Width | string | Closure | null $openModalActionModalWidth = null;

    protected string | Closure | null $recordFinderTableLivewireComponent = null;

    /**
     * @var array<string, mixed> | Closure
     */
    protected array | Closure $recordFinderTableLivewireComponentData = [];

    public function openModalAction(?Closure $callback): static
    {
        $this->modifyOpenModalActionUsing = $callback;

        return $this;
    }

    public function openModalActionLabel(null | string | Closure $label): static
    {
        $this->openModalActionLabel = $label;

        return $this;
    }

    public function openModalActionColor(array | string | Closure $label): static
    {
        $this->openModalActionColor = $label;

        return $this;
    }

    public function openModalActionIcon(string | Closure $label): static
    {
        $this->openModalActionIcon = $label;

        return $this;
    }

    public function modalHeading(string | Htmlable | Closure | null $heading): static
    {
        return $this->openModalActionModalHeading($heading);
    }

    public function openModalActionModalHeading(string | Htmlable | Closure | null $heading): static
    {
        $this->openModalActionModalHeading = $heading;

        return $this;
    }

    public function modalDescription(string | Htmlable | Closure | null $description): static
    {
        return $this->openModalActionModalDescription($description);
    }

    public function openModalActionModalDescription(string | Htmlable | Closure | null $description): static
    {
        $this->openModalActionModalDescription = $description;

        return $this;
    }

    public function modalSubmitActionLabel(null | string | Closure $label): static
    {
        return $this->openModalActionModalSubmitActionLabel($label);
    }

    public function openModalActionModalSubmitActionLabel(null | string | Closure $label): static
    {
        $this->openModalActionModalSubmitActionLabel = $label;

        return $this;
    }

    public function slideOver(bool | Closure $condition = true): static
    {
        return $this->openModalActionSlideOver($condition);
    }

    public function openModalActionSlideOver(bool | Closure $condition = true): static
    {
        $this->openModalActionIsModalSlideOver = $condition;

        return $this;
    }

    public function modalWidth(Width | string | Closure | null $width = null): static
    {
        return $this->openModalActionModalWidth($width);
    }

    public function openModalActionModalWidth(Width | string | Closure | null $width = null): static
    {
        $this->openModalActionModalWidth = $width;

        return $this;
    }

    public function recordFinderTableLivewireComponent(string | Closure | null $component): static
    {
        $this->recordFinderTableLivewireComponent = $component;

        return $this;
    }

    public function recordFinderTableLivewireComponentData(array | Closure $data): static
    {
        $this->recordFinderTableLivewireComponentData = $data;

        return $this;
    }

    public function getOpenModalActionColor(): array | string | null
    {
        return $this->evaluate($this->openModalActionColor);
    }

    public function getOpenModalActionIcon(): ?string
    {
        return $this->evaluate($this->openModalActionIcon);
    }

    public function getOpenModalActionLabel(): ?string
    {
        $modelLabel = $this->getModelLabel();
        $pluralModelLabel = $this->getPluralModelLabel();

        return $this->evaluate($this->openModalActionLabel, ['modelLabel' => $modelLabel, 'pluralModelLabel' => $pluralModelLabel])
            ?? trans_choice('filament-record-finder::translations.forms.components.record-finder.actions.open-modal-action.label', $this->isMultiple() ? 2 : 1, [
                'modelLabel' => $modelLabel,
                'pluralModelLabel' => $pluralModelLabel,
            ]);
    }

    public function getOpenModalActionModalHeading(): ?string
    {
        return $this->evaluate($this->openModalActionModalHeading);
    }

    public function getOpenModalActionModalDescription(): ?string
    {
        return $this->evaluate($this->openModalActionModalDescription);
    }

    public function getOpenModalActionModalSubmitActionLabel(): ?string
    {
        $modelLabel = $this->getModelLabel();
        $pluralModelLabel = $this->getPluralModelLabel();

        return $this->evaluate($this->openModalActionModalSubmitActionLabel, ['modelLabel' => $modelLabel, 'pluralModelLabel' => $pluralModelLabel])
            ?? trans_choice('filament-record-finder::translations.forms.components.record-finder.actions.open-modal-action.submit-action-label', $this->isMultiple() ? 2 : 1, [
                'modelLabel' => $modelLabel,
                'pluralModelLabel' => $pluralModelLabel,
            ]);
    }

    public function getOpenModalActionIsModalSlideOver(): bool
    {
        return (bool) $this->evaluate($this->openModalActionIsModalSlideOver);
    }

    public function getOpenModalActionModalWidth(): Width | string | null
    {
        return $this->evaluate($this->openModalActionModalWidth);
    }

    public function getOpenModalAction(): Actions\Action
    {
        $action = Actions\Action::make('openModal')
            ->label(fn (self $component) => $component->getOpenModalActionLabel())
            ->color(fn (self $component) => $component->getOpenModalActionColor())
            ->icon(fn (self $component) => $component->getOpenModalActionIcon())
            ->modalHeading(fn (self $component) => $component->getOpenModalActionModalHeading())
            ->modalDescription(fn (self $component) => $component->getOpenModalActionModalDescription())
            ->modalSubmitActionLabel(fn (self $component) => $component->getOpenModalActionModalSubmitActionLabel())
            ->slideOver(fn (self $component) => $component->getOpenModalActionIsModalSlideOver())
            ->modalWidth(fn (self $component) => $component->getOpenModalActionModalWidth())
            ->button()
            ->disabled(fn (self $component) => $component->isDisabled());

        if ($this->modifyOpenModalActionUsing) {
            $action = $this->evaluate($this->modifyOpenModalActionUsing, [
                'action' => $action,
            ]) ?? $action;
        }

        return $action
            ->fillForm(fn (self $component) => [
                'selected_records' => $component->getState(),
            ])
            ->schema(static function (Actions\Action $action, self $component) {
                $recordFinderTableLivewireComponent = $component->getRecordFinderTableLivewireComponent();

                return [
                    RecordFinderInline::make('selected_records')
                        ->when($recordFinderTableLivewireComponent, fn (RecordFinderInline $component) => $component->component($recordFinderTableLivewireComponent))
                        ->data($component->getRecordFinderTableLivewireComponentData())
                        ->modelLabel($component->getModelLabel())
                        ->pluralModelLabel($component->getPluralModelLabel())
                        ->multiple($component->isMultiple())
                        ->tableQuery($component->getTableQuery())
                        ->tableStandalone($component->isTableStandalone())
                        ->tableColumns($component->getTableColumns())
                        ->tableGroups($component->getTableGroups())
                        ->tableDefaultGroup($component->getTableDefaultGroup())
                        ->tableDeselectAllRecordsWhenFiltered($component->shouldTableDeselectAllRecordsWhenFiltered())
                        ->tableGroupingSettingsHidden($component->areTableGroupingSettingsHidden())
                        ->tableFilters($component->getTableFilters())
                        ->tableHeaderActions($component->getTableHeaderActions())
                        ->tableActions($component->getTableActions())
                        ->tableBulkActions($component->getTableBulkActions())
                        ->tableEmptyStateActions($component->getTableEmptyStateActions())
                        ->tablePaginationPageOptions($component->getTablePaginationPageOptions())
                        ->modifyTableUsing($component->getModifyTableCallback()),
                ];
            })
            ->action(static function (array $data, self $component) {
                $selectedRecords = $data['selected_records'];

                $component->state($selectedRecords);

                $component->callAfterStateUpdated();
            });
    }

    public function getRecordFinderTableLivewireComponent(): ?string
    {
        return $this->evaluate($this->recordFinderTableLivewireComponent);
    }

    public function getRecordFinderTableLivewireComponentData(): array
    {
        return $this->evaluate($this->recordFinderTableLivewireComponentData);
    }
}
