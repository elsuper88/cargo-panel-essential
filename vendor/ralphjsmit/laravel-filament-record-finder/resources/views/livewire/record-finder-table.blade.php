<div>
    <div
        x-data
        x-on:keydown.enter="
            $event.stopPropagation()
            $event.preventDefault()
        "
    >
        {{ \Filament\Support\Facades\FilamentView::renderHook(\RalphJSmit\Filament\RecordFinder\FilamentRecordFinder::RENDER_HOOK_RECORD_FINDER_TABLE_BEFORE, scopes: $this->getRenderHookScopes()) }}
        
        {{
               str($this->table->render())
                    ->replace('x-data="filamentTable', 'x-on:record-clicked.window="toggleSelectedRecord($event.detail.key)" x-data="filamentTable')
                   ->toHtmlString()
           }}
        
        {{ \Filament\Support\Facades\FilamentView::renderHook(\RalphJSmit\Filament\RecordFinder\FilamentRecordFinder::RENDER_HOOK_RECORD_FINDER_TABLE_AFTER, scopes: $this->getRenderHookScopes()) }}
    </div>
</div>