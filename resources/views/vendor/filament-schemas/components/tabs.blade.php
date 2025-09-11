@php
    use Filament\Schemas\Components\Tabs\Tab;

    $activeTab = $getActiveTab();
    $isContained = $isContained();
    $isVertical = $isVertical();
    $label = $getLabel();
    $livewireProperty = $getLivewireProperty();
    $renderHookScopes = $getRenderHookScopes();
@endphp

@if (blank($livewireProperty))
    <div
        x-load
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('tabs', 'filament/schemas') }}"
        x-data="tabsSchemaComponent({
            activeTab: @js($activeTab),
            isTabPersistedInQueryString: @js(method_exists($this, 'isTabPersistedInQueryString') ? $isTabPersistedInQueryString() : false),
            livewireId: @js($this->getId()),
            tab: @if (method_exists($this, 'isTabPersisted') && $isTabPersisted() && filled($persistenceKey = $getKey())) $persist(null).as('tabs-{{ $persistenceKey }}') @else @js(null) @endif,
            tabQueryStringKey: @js(method_exists($this, 'getTabQueryStringKey') ? $getTabQueryStringKey() : null),
        })"
        wire:ignore.self
        {{
            $attributes
                ->merge([
                    'id' => $getId(),
                    'wire:key' => $getLivewireKey() . '.container',
                ], escape: false)
                ->merge($getExtraAttributes(), escape: false)
                ->merge($getExtraAlpineAttributes(), escape: false)
                ->class([
                    'fi-sc-tabs',
                    'fi-contained' => $isContained,
                    'fi-vertical' => $isVertical,
                    'nuevo-version-actualizada',
                ])
        }}
    >
        <input
            type="hidden"
            value="{{
                collect($getChildSchema()->getComponents())
                    ->filter(static fn (Tab $tab): bool => $tab->isVisible())
                    ->map(static fn (Tab $tab) => $tab->getKey(isAbsolute: false))
                    ->values()
                    ->toJson()
            }}"
            x-ref="tabsData"
        />

        @if ($isVertical)
            {{-- Estilo de sidebar para tabs verticales --}}
            <div {{ $attributes->class(['fi-page-sub-navigation-sidebar-ctn']) }} style="min-width: 280px; width: 280px;">
                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::PAGE_SUB_NAVIGATION_SIDEBAR_BEFORE, scopes: $renderHookScopes) }}

                <ul wire:ignore class="fi-page-sub-navigation-sidebar" style="width: 100%;">
                    @foreach ((method_exists($this, 'getStartRenderHooks') ? $getStartRenderHooks() : []) as $startRenderHook)
                        {{ \Filament\Support\Facades\FilamentView::renderHook($startRenderHook, scopes: $renderHookScopes) }}
                    @endforeach

                    <li x-data="{ label: 'sub_navigation_' }" data-group-label="sub_navigation_" x-bind:class="{ 'fi-collapsed': $store.sidebar.groupIsCollapsed(label) }" class="fi-sidebar-group fi-active fi-collapsible">
                        <ul class="fi-sidebar-group-items">
                            @foreach ($getChildSchema()->getComponents() as $tab)
                                @php
                                    $tabKey = $tab->getKey(isAbsolute: false);
                                    $tabBadge = $tab->getBadge();
                                    $tabBadgeColor = $tab->getBadgeColor();
                                    $tabBadgeIcon = $tab->getBadgeIcon();
                                    $tabBadgeIconPosition = $tab->getBadgeIconPosition();
                                    $tabBadgeTooltip = $tab->getBadgeTooltip();
                                    $tabIcon = $tab->getIcon();
                                    $tabIconPosition = $tab->getIconPosition();
                                    $tabExtraAttributeBag = $tab->getExtraAttributeBag();
                                @endphp

                                <li class="fi-sidebar-item fi-sidebar-item-has-url" x-bind:class="{ 'fi-active': tab === '{{ $tabKey }}' }">
                                    <a
                                        href="#"
                                        class="fi-sidebar-item-btn"
                                        x-on:click="tab = '{{ $tabKey }}'; return false;"
                                        {{ $tabExtraAttributeBag }}
                                    >
                                        @if ($tabIcon)
                                            {{ \Filament\Support\generate_icon_html($tabIcon, ['class' => 'fi-icon fi-size-lg fi-sidebar-item-icon']) }}
                                        @endif

                                        <span class="fi-sidebar-item-label">
                                            {{ $tab->getLabel() }}
                                        </span>

                                        @if (filled($tabBadge))
                                            <x-filament::badge
                                                :color="$tabBadgeColor"
                                                :icon="$tabBadgeIcon"
                                                :icon-position="$tabBadgeIconPosition"
                                                size="sm"
                                                :tooltip="$tabBadgeTooltip"
                                            >
                                                {{ $tabBadge }}
                                            </x-filament::badge>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    @foreach ((method_exists($this, 'getEndRenderHooks') ? $getEndRenderHooks() : []) as $endRenderHook)
                        {{ \Filament\Support\Facades\FilamentView::renderHook($endRenderHook, scopes: $renderHookScopes) }}
                    @endforeach
                </ul>

                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::PAGE_SUB_NAVIGATION_SIDEBAR_AFTER, scopes: $renderHookScopes) }}
            </div>
        @else
            {{-- Estilo normal de tabs para tabs horizontales --}}
            <x-filament::tabs
                :contained="$isContained"
                :label="$label"
                :vertical="$isVertical"
                x-cloak
            >
                @foreach ((method_exists($this, 'getStartRenderHooks') ? $getStartRenderHooks() : []) as $startRenderHook)
                    {{ \Filament\Support\Facades\FilamentView::renderHook($startRenderHook, scopes: $renderHookScopes) }}
                @endforeach

                @foreach ($getChildSchema()->getComponents() as $tab)
                    @php
                        $tabKey = $tab->getKey(isAbsolute: false);
                        $tabBadge = $tab->getBadge();
                        $tabBadgeColor = $tab->getBadgeColor();
                        $tabBadgeIcon = $tab->getBadgeIcon();
                        $tabBadgeIconPosition = $tab->getBadgeIconPosition();
                        $tabBadgeTooltip = $tab->getBadgeTooltip();
                        $tabIcon = $tab->getIcon();
                        $tabIconPosition = $tab->getIconPosition();
                        $tabExtraAttributeBag = $tab->getExtraAttributeBag();
                    @endphp

                    <x-filament::tabs.item
                        :alpine-active="'tab === \'' . $tabKey . '\''"
                        :badge="$tabBadge"
                        :badge-color="$tabBadgeColor"
                        :badge-icon="$tabBadgeIcon"
                        :badge-icon-position="$tabBadgeIconPosition"
                        :badge-tooltip="$tabBadgeTooltip"
                        :icon="$tabIcon"
                        :icon-position="$tabIconPosition"
                        :x-on:click="'tab = \'' . $tabKey . '\''"
                        :attributes="$tabExtraAttributeBag"
                    >
                        {{ $tab->getLabel() }}
                    </x-filament::tabs.item>
                @endforeach

                @foreach ((method_exists($this, 'getEndRenderHooks') ? $getEndRenderHooks() : []) as $endRenderHook)
                    {{ \Filament\Support\Facades\FilamentView::renderHook($endRenderHook, scopes: $renderHookScopes) }}
                @endforeach
            </x-filament::tabs>
        @endif

        @foreach ($getChildSchema()->getComponents() as $tab)
            {{ $tab }}
        @endforeach
    </div>
@else
    @php
        $activeTab = strval($this->{$livewireProperty});
    @endphp

    <div
        {{
            $attributes
                ->merge([
                    'id' => $getId(),
                    'wire:key' => $getLivewireKey() . '.container',
                ], escape: false)
                ->merge($getExtraAttributes(), escape: false)
                ->class([
                    'fi-sc-tabs',
                    'fi-contained' => $isContained,
                    'fi-vertical' => $isVertical,
                    'nuevo-version-actualizada-2',
                ])
        }}
    >
        @if ($isVertical)
            {{-- Estilo de sidebar para tabs verticales --}}
            <div {{ $attributes->class(['fi-page-sub-navigation-sidebar-ctn']) }} style="min-width: 280px; width: 280px;">
                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::PAGE_SUB_NAVIGATION_SIDEBAR_BEFORE, scopes: $renderHookScopes) }}

                <ul wire:ignore class="fi-page-sub-navigation-sidebar" style="width: 100%;">
                    @foreach ((method_exists($this, 'getStartRenderHooks') ? $getStartRenderHooks() : []) as $startRenderHook)
                        {{ \Filament\Support\Facades\FilamentView::renderHook($startRenderHook, scopes: $renderHookScopes) }}
                    @endforeach

                    <li x-data="{ label: 'sub_navigation_' }" data-group-label="sub_navigation_" x-bind:class="{ 'fi-collapsed': $store.sidebar.groupIsCollapsed(label) }" class="fi-sidebar-group fi-active fi-collapsible">
                        <ul class="fi-sidebar-group-items">
                            @foreach ($getChildSchema()->getComponents(withOriginalKeys: true) as $tabKey => $tab)
                                @php
                                    $tabBadge = $tab->getBadge();
                                    $tabBadgeColor = $tab->getBadgeColor();
                                    $tabBadgeIcon = $tab->getBadgeIcon();
                                    $tabBadgeIconPosition = $tab->getBadgeIconPosition();
                                    $tabBadgeTooltip = $tab->getBadgeTooltip();
                                    $tabIcon = $tab->getIcon();
                                    $tabIconPosition = $tab->getIconPosition();
                                    $tabExtraAttributeBag = $tab->getExtraAttributeBag();
                                    $tabKey = strval($tabKey);
                                @endphp

                                <li class="fi-sidebar-item fi-sidebar-item-has-url {{ $activeTab === $tabKey ? 'fi-active' : '' }}">
                                    <a
                                        href="#"
                                        class="fi-sidebar-item-btn"
                                        wire:click="$set('{{ $livewireProperty }}', {{ filled($tabKey) ? ('\'' . $tabKey . '\'') : 'null' }})"
                                        {{ $tabExtraAttributeBag }}
                                    >
                                        @if ($tabIcon)
                                            {{ \Filament\Support\generate_icon_html($tabIcon, ['class' => 'fi-icon fi-size-lg fi-sidebar-item-icon']) }}
                                        @endif

                                        <span class="fi-sidebar-item-label">
                                            {{ $tab->getLabel() ?? $this->generateTabLabel($tabKey) }}
                                        </span>

                                        @if (filled($tabBadge))
                                            <x-filament::badge
                                                :color="$tabBadgeColor"
                                                :icon="$tabBadgeIcon"
                                                :icon-position="$tabBadgeIconPosition"
                                                size="sm"
                                                :tooltip="$tabBadgeTooltip"
                                            >
                                                {{ $tabBadge }}
                                            </x-filament::badge>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    @foreach ((method_exists($this, 'getEndRenderHooks') ? $getEndRenderHooks() : []) as $endRenderHook)
                        {{ \Filament\Support\Facades\FilamentView::renderHook($endRenderHook, scopes: $renderHookScopes) }}
                    @endforeach
                </ul>

                {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::PAGE_SUB_NAVIGATION_SIDEBAR_AFTER, scopes: $renderHookScopes) }}
            </div>
        @else
            {{-- Estilo normal de tabs para tabs horizontales --}}
            <x-filament::tabs
                :contained="$isContained"
                :label="$label"
                :vertical="$isVertical"
            >
                @foreach ((method_exists($this, 'getStartRenderHooks') ? $getStartRenderHooks() : []) as $startRenderHook)
                    {{ \Filament\Support\Facades\FilamentView::renderHook($startRenderHook, scopes: $renderHookScopes) }}
                @endforeach

                @foreach ($getChildSchema()->getComponents(withOriginalKeys: true) as $tabKey => $tab)
                    @php
                        $tabBadge = $tab->getBadge();
                        $tabBadgeColor = $tab->getBadgeColor();
                        $tabBadgeIcon = $tab->getBadgeIcon();
                        $tabBadgeIconPosition = $tab->getBadgeIconPosition();
                        $tabBadgeTooltip = $tab->getBadgeTooltip();
                        $tabIcon = $tab->getIcon();
                        $tabIconPosition = $tab->getIconPosition();
                        $tabExtraAttributeBag = $tab->getExtraAttributeBag();
                        $tabKey = strval($tabKey);
                    @endphp

                    <x-filament::tabs.item
                        :active="$activeTab === $tabKey"
                        :badge="$tabBadge"
                        :badge-color="$tabBadgeColor"
                        :badge-icon="$tabBadgeIcon"
                        :badge-icon-position="$tabBadgeIconPosition"
                        :badge-tooltip="$tabBadgeTooltip"
                        :icon="$tabIcon"
                        :icon-position="$tabIconPosition"
                        :wire:click="'$set(\'' . $livewireProperty . '\', ' . (filled($tabKey) ? ('\'' . $tabKey . '\'') : 'null') . ')'"
                        :attributes="$tabExtraAttributeBag"
                    >
                        {{ $tab->getLabel() ?? $this->generateTabLabel($tabKey) }}
                    </x-filament::tabs.item>
                @endforeach

                @foreach ((method_exists($this, 'getEndRenderHooks') ? $getEndRenderHooks() : []) as $endRenderHook)
                    {{ \Filament\Support\Facades\FilamentView::renderHook($endRenderHook, scopes: $renderHookScopes) }}
                @endforeach
            </x-filament::tabs>
        @endif

        @foreach ($getChildSchema()->getComponents(withOriginalKeys: true) as $tabKey => $tab)
            {{ $tab->key($tabKey) }}
        @endforeach
    </div>
@endif