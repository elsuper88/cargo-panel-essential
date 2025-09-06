<?php use Filament\Support\Facades\FilamentAsset; ?>

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'field' => null,
    'hasInlineLabel' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'field' => null,
    'hasInlineLabel' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<!--[if BLOCK]><![endif]--><?php if($field->isSearchEnabled()): ?>
    <?php if (isset($component)) { $__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-forms::components.field-wrapper','data' => ['field' => $field,'hasInlineLabel' => $hasInlineLabel,'class' => 'def-fo-searchable-input-wrapper relative','xLoad' => true,'xLoadSrc' => ''.e(FilamentAsset::getAlpineComponentSrc('filament-searchable-input', 'defstudio/filament-searchable-input')).'','xData' => 'searchableInput({
            key: \''.e($field->getKey()).'\',
            statePath: \''.e($field->getStatePath()).'\',
        })','xOn:click.away' => 'suggestions=[]','xOn:keyup.prevent.enter' => '','xOn:keyup.prevent.esc' => '','xOn:keyup.prevent.up' => '','xOn:keyup.prevent.down' => '','xOn:keyup' => '$event.key != \'Enter\' && $event.key != \'ArrowDown\' && $event.key != \'ArrowUp\' && $event.key != \'Escape\' &&  refresh_suggestions','xOn:keydown.prevent.enter' => 'set(suggestions[selected_suggestion])','xOn:keydown.prevent.esc' => 'suggestions = []','xOn:keydown.prevent.up' => 'previous_suggestion()','xOn:keydown.prevent.down' => 'next_suggestion()','xOn:keydown.tab' => 'suggestions = []']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-forms::field-wrapper'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field),'has-inline-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hasInlineLabel),'class' => 'def-fo-searchable-input-wrapper relative','x-load' => true,'x-load-src' => ''.e(FilamentAsset::getAlpineComponentSrc('filament-searchable-input', 'defstudio/filament-searchable-input')).'','x-data' => 'searchableInput({
            key: \''.e($field->getKey()).'\',
            statePath: \''.e($field->getStatePath()).'\',
        })','x-on:click.away' => 'suggestions=[]','x-on:keyup.prevent.enter' => '','x-on:keyup.prevent.esc' => '','x-on:keyup.prevent.up' => '','x-on:keyup.prevent.down' => '','x-on:keyup' => '$event.key != \'Enter\' && $event.key != \'ArrowDown\' && $event.key != \'ArrowUp\' && $event.key != \'Escape\' &&  refresh_suggestions','x-on:keydown.prevent.enter' => 'set(suggestions[selected_suggestion])','x-on:keydown.prevent.esc' => 'suggestions = []','x-on:keydown.prevent.up' => 'previous_suggestion()','x-on:keydown.prevent.down' => 'next_suggestion()','x-on:keydown.tab' => 'suggestions = []']); ?>
        <?php echo e($slot); ?>


        <div x-show="suggestions.length > 0"
             class="def-fo-searchable-input-dropdown
                    z-10 absolute top-full mt-2 start-0 px-1 py-1 overflow-hidden
                    rounded-lg bg-white dark:bg-gray-900
                    shadow-lg  ring-1 ring-gray-950/5 dark:ring-white/10
                    will-change-[visibility]
                    text-sm font-medium text-gray-950 dark:text-white"
        >
            <div class="def-fo-searchable-input-dropdown-wrapper max-h-60 overflow-y-auto">
                <ul class="def-fo-searchable-input-dropdown-list h-full" wire:loading.class.delay="def-fo-searchable-input-dropdown-list-loading animate-pulse">
                    <template x-for="(suggestion, index) in suggestions">
                        <li class="def-fo-searchable-input-dropdown-list-item px-2 py-2 rounded-md hover:bg-gray-50 active:bg-gray-200 cursor-pointer"
                            x-bind:class="{
                            'def-fo-searchable-input-dropdown-list-item-selected bg-gray-50 dark:bg-white/5 hover:bg-gray-100 dark:hover:bg-white/10': selected_suggestion === index
                        }"
                            x-text="`${suggestion.label}`"
                            x-on:click="set(suggestion)"
                        ></li>
                    </template>
                </ul>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28)): ?>
<?php $attributes = $__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28; ?>
<?php unset($__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28)): ?>
<?php $component = $__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28; ?>
<?php unset($__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28); ?>
<?php endif; ?>
<?php else: ?>
    <?php if (isset($component)) { $__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-forms::components.field-wrapper','data' => ['field' => $field,'hasInlineLabel' => $hasInlineLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-forms::field-wrapper'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($field),'has-inline-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hasInlineLabel)]); ?><?php echo e($slot); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28)): ?>
<?php $attributes = $__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28; ?>
<?php unset($__attributesOriginala86dcd7e3fb4428c61bb5e13aa161d28); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28)): ?>
<?php $component = $__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28; ?>
<?php unset($__componentOriginala86dcd7e3fb4428c61bb5e13aa161d28); ?>
<?php endif; ?>
<?php endif; ?><!--[if ENDBLOCK]><![endif]-->
<?php /**PATH /var/www/filamentphpv4/vendor/defstudio/filament-searchable-input/resources/views/components/wrapper.blade.php ENDPATH**/ ?>