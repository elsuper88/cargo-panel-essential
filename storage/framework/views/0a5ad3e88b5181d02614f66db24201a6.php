<div>
    <div
        x-data
        x-on:keydown.enter="
            $event.stopPropagation()
            $event.preventDefault()
        "
    >
        <?php echo e(\Filament\Support\Facades\FilamentView::renderHook(\RalphJSmit\Filament\RecordFinder\FilamentRecordFinder::RENDER_HOOK_RECORD_FINDER_TABLE_BEFORE, scopes: $this->getRenderHookScopes())); ?>

        
        <?php echo e(str($this->table->render())
                    ->replace('x-data="filamentTable', 'x-on:record-clicked.window="toggleSelectedRecord($event.detail.key)" x-data="filamentTable')
                   ->toHtmlString()); ?>

        
        <?php echo e(\Filament\Support\Facades\FilamentView::renderHook(\RalphJSmit\Filament\RecordFinder\FilamentRecordFinder::RENDER_HOOK_RECORD_FINDER_TABLE_AFTER, scopes: $this->getRenderHookScopes())); ?>

    </div>
</div><?php /**PATH /var/www/filamentphpv4/vendor/ralphjsmit/laravel-filament-record-finder/resources/views/livewire/record-finder-table.blade.php ENDPATH**/ ?>