<?php

namespace RalphJSmit\Filament\RecordFinder\Tables\Actions;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\Concerns\CanCustomizeProcess;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas;
use Filament\Support\Enums\Width;
use Filament\Support\Services\RelationshipJoiner;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Arr;
use RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinderInline;
use RalphJSmit\Filament\RecordFinder\Livewire\RecordFinderTable;
use RalphJSmit\Filament\RecordFinder\Serialize;
use RalphJSmit\Filament\RecordFinder\Tables\Actions\RecordFinderAttachAction as Concerns;

class RecordFinderAttachAction extends Action
{
    use CanCustomizeProcess;
    use Concerns\HasTable;
    use Concerns\IsMultiple;
    use Serialize\Concerns\HasSerialization;

    protected bool | Closure $canAttachAnother = true;

    protected array | int | string | Model | Closure $defaultState = [];

    protected ?Closure $modifyRecordFinderTableQueryUsing = null;

    protected string | Closure | null $recordFinderTableLivewireComponent = null;

    /**
     * @var array<string, mixed> | Closure
     */
    protected array | Closure $recordFinderTableLivewireComponentData = [];

    public static function getDefaultName(): ?string
    {
        return 'attach';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('filament-record-finder::translations.tables.actions.attach.label'))
            ->modalHeading(fn (self $action) => __('filament-record-finder::translations.tables.actions.attach.modal_heading', ['modelLabel' => $action->getModelLabel()]))
            ->modalSubmitActionLabel(__('filament-record-finder::translations.tables.actions.attach.modal_submit_action_label'))
            ->modalWidth(Width::FiveExtraLarge)
            ->extraModalFooterActions(function (): array {
                return $this->canAttachAnother()
                    ? [
                        $this
                            ->makeModalSubmitAction('attachAnother', arguments: ['another' => true])
                            ->label(__('filament-record-finder::translations.tables.actions.attach.extra_modal_footer_actions.attach_another.label')),
                    ]
                    : [];
            })
            ->successNotificationTitle(__('filament-record-finder::translations.tables.actions.attach.success_notification_title'))
            ->color('gray')
            ->tableQuery(function (self $action, Tables\Table $table) {
                /** @var BelongsToMany $relationship */
                $relationship = Relation::noConstraints(fn () => $table->getRelationship());

                $relationshipQuery = app(RelationshipJoiner::class)->prepareQueryForNoConstraints($relationship);

                if ($this->modifyRecordFinderTableQueryUsing) {
                    $relationshipQuery = $this->evaluate($this->modifyRecordFinderTableQueryUsing, [
                        'query' => $relationshipQuery,
                    ]) ?? $relationshipQuery;
                }

                $relationCountHash = $relationship->getRelationCountHash(incrementJoinCount: false);

                $relationshipQuery
                    ->when(
                        ! $table->allowsDuplicates(),
                        fn (Builder $query): Builder => $query->whereDoesntHave(
                            $table->getInverseRelationship(),
                            fn (Builder $query): Builder => $query->where(
                                // https://github.com/filamentphp/filament/issues/8067
                                $relationship->getParent()->getTable() === $relationship->getRelated()->getTable()
                                    ? "{$relationCountHash}.{$relationship->getParent()->getKeyName()}"
                                    : $relationship->getParent()->getQualifiedKeyName(),
                                $relationship->getParent()->getKey(),
                            ),
                        ),
                    );

                return $relationshipQuery;
            })
            ->schema(static function (self $action) {
                $defaultState = $action->getDefaultState();
                $recordFinderTableLivewireComponent = $action->getRecordFinderTableLivewireComponent() ?? RecordFinderTable::class;

                return [
                    RecordFinderInline::make('selected_records')
                        ->default($defaultState)
                        ->when($recordFinderTableLivewireComponent, fn (RecordFinderInline $component) => $component->component($recordFinderTableLivewireComponent))
                        ->data($action->getRecordFinderTableLivewireComponentData())
                        ->modelLabel($action->getModelLabel())
                        ->pluralModelLabel($action->getPluralModelLabel())
                        ->multiple($action->isMultiple())
                        ->tableQuery($action->getTableQuery())
                        ->standalone($action->isTableStandalone())
                        ->tableColumns($action->getTableColumns())
                        ->tableGroups($action->getTableGroups())
                        ->tableDefaultGroup($action->getTableDefaultGroup())
                        ->tableDeselectAllRecordsWhenFiltered($action->shouldTableDeselectAllRecordsWhenFiltered())
                        ->tableGroupingSettingsHidden($action->areTableGroupingSettingsHidden())
                        ->tableFilters($action->getTableFilters())
                        ->tableHeaderActions($action->getTableHeaderActions())
                        ->tableActions($action->getTableActions())
                        ->tableBulkActions($action->getTableBulkActions())
                        ->tableEmptyStateActions($action->getTableEmptyStateActions())
                        ->tablePaginationPageOptions($action->getTablePaginationPageOptions())
                        ->modifyTableUsing($action->getModifyTableCallback())
                        ->required(),
                ];
            })
            ->authorize(function (Tables\Contracts\HasTable $livewire, Tables\Table $table) {
                if ($livewire instanceof RelationManager) {
                    return ! $livewire->isReadOnly() && invade($livewire)->canAttach();
                }

                return true;
            })
            ->action(function (self $action, array $arguments, array $data, Schemas\Schema $schema, Tables\Table $table) {
                /** @var BelongsToMany $relationship */
                $relationship = Relation::noConstraints(fn () => $table->getRelationship());

                $relationshipQuery = app(RelationshipJoiner::class)->prepareQueryForNoConstraints($relationship);

                $isMultiple = $action->isMultiple();

                $record = $relationshipQuery
                    ->{$isMultiple ? 'whereIn' : 'where'}($relationship->getQualifiedRelatedKeyName(), $isMultiple ? $data['selected_records'] : Arr::first($data['selected_records']))
                    ->{$isMultiple ? 'get' : 'first'}();

                if ($record instanceof Model) {
                    $this->record($record);
                }

                $this->process(function () use ($data, $record, $relationship): void {
                    $relationship->attach(
                        $record,
                        Arr::only($data, $relationship->getPivotColumns()),
                    );
                }, [
                    'relationship' => $relationship,
                ]);

                if ($arguments['another'] ?? false) {
                    $this->callAfter();
                    $this->sendSuccessNotification();

                    $this->record(null);

                    $schema->fill();

                    $this->halt();

                    return;
                }

                $this->success();
            });
    }

    public function attachAnother(bool | Closure $condition = true): static
    {
        $this->canAttachAnother = $condition;

        return $this;
    }

    public function defaultState(array | int | string | Model | Closure $state): static
    {
        $this->defaultState = $state;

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

    public function recordFinderTableQuery(?Closure $callback): static
    {
        $this->modifyRecordFinderTableQueryUsing = $callback;

        return $this;
    }

    public function canAttachAnother(): bool
    {
        return (bool) $this->evaluate($this->canAttachAnother);
    }

    public function getDefaultState(): array
    {
        $defaultState = Arr::wrap($this->evaluate($this->defaultState));

        // Need to cast output to a `string`, otherwise the Filament `$table` will not recognize the key as selected...
        return array_map(fn (mixed $state): string => $state instanceof Model ? $state->getKey() : $state, $defaultState);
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
