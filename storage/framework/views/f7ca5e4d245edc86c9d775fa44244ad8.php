<?php
    use Filament\Support\Enums\Alignment;

    $isMultiple = $isMultiple();
?>
<?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => $getFieldWrapperView()] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\DynamicComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['field' => $field]); ?>
    <div
        x-data="{
            state: $wire.$entangle('<?php echo e($statePath = $getStatePath()); ?>').live,
            removeRecord(key) {
                if (<?php echo \Illuminate\Support\Js::from($isMultiple)->toHtml() ?>) {
                    this.state = this.state.filter((record) => record != key)
                } else {
                    this.state = null
                }
                
                console.log(key)
            },
            reorderRecords(keys) {
                this.state = keys
            }
        }"
    >
        <?php
            $alignment = $getAlignment();
            $isBadge = $isBadge();
            $isBulleted = $isBulleted();
            $isListWithLineBreaks = $isListWithLineBreaks();
            $isLimitedListExpandable = $isLimitedListExpandable();
            $isInline = $isInline();
        
            if (! $alignment instanceof Alignment) {
                $alignment = filled($alignment) ? (Alignment::tryFrom($alignment) ?? $alignment) : null;
            }

            $arrayRecordState = $getRecordState();

            if ($arrayRecordState instanceof \Illuminate\Support\Collection) {
                $arrayRecordState = $arrayRecordState->all();
            }

            $listLimit = 1;

            if (is_array($arrayRecordState)) {
                if ($listLimit = $getListLimit()) {
                    $limitedArrayRecordStateCount = (count($arrayRecordState) > $listLimit) ? (count($arrayRecordState) - $listLimit) : 0;

                    if (! $isListWithLineBreaks) {
                        $arrayRecordState = array_slice($arrayRecordState, 0, $listLimit);
                    }
                }

                $listLimit ??= count($arrayRecordState);
            }
            
            $arrayRecordState = \Illuminate\Support\Arr::wrap($arrayRecordState ?? []);

            $visiblePrefixActions = array_filter($getPrefixActions(), fn (Filament\Forms\Components\Actions\Action $action) => $action->isVisible());
            $visibleSuffixActions = array_filter($getSuffixActions(), fn (Filament\Forms\Components\Actions\Action $action) => $action->isVisible());
        
            $isDisabled = $isDisabled();
        ?>
        
        <div class="flex flex-row flex-nowrap items-center gap-x-2">
            <!--[if BLOCK]><![endif]--><?php if($visiblePrefixActions): ?>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $visiblePrefixActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prefixAction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <?php echo e($prefixAction); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <div
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'inline-flex flex-row-reverse items-center justify-end flex-wrap gap-x-4 gap-y-3 w-full flex-grow' => $isInline,
                    'max-w-full',
                ]); ?>"
            >
                <!--[if BLOCK]><![endif]--><?php if($arrayRecordState): ?>
                    <<?php echo e($isListWithLineBreaks ? 'ul' : 'div'); ?>

                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex flex-row flex-wrap' => ! $isBulleted,
                            'flex-col' => (! $isBulleted) && $isListWithLineBreaks,
                            'list-disc ml-3' => $isBulleted,
                            'gap-1.5' => $isBadge,
                            'flex-wrap' => $isBadge && (! $isListWithLineBreaks),
                            'max-w-full text-gray-700 dark:text-gray-400',
                            match ($alignment) {
                                Alignment::Start => 'text-start',
                                Alignment::Center => 'text-center',
                                Alignment::End => 'text-end',
                                Alignment::Left => 'text-left',
                                Alignment::Right => 'text-right',
                                Alignment::Justify, Alignment::Between => 'text-justify',
                                default => $alignment,
                            },
                            match ($alignment) {
                                Alignment::Start, Alignment::Left => 'justify-start',
                                Alignment::Center => 'justify-center',
                                Alignment::End, Alignment::Right => 'justify-end',
                                Alignment::Between, Alignment::Justify => 'justify-between',
                                default => null,
                            } => $isBulleted || (! $isListWithLineBreaks),
                            match ($alignment) {
                                Alignment::Start, Alignment::Left => 'items-start',
                                Alignment::Center => 'items-center',
                                Alignment::End, Alignment::Right => 'items-end',
                                Alignment::Between, Alignment::Justify => 'items-stretch',
                                default => null,
                            } => $isListWithLineBreaks && (! $isBulleted),
                        ]); ?>"
                        <?php if($isListWithLineBreaks && $isLimitedListExpandable): ?>
                            x-data="{ isLimited: true }"
                        <?php endif; ?>
                        <?php if($isMultiple && ! $isDisabled && ($isReorderable = $isReorderable())): ?>
                            x-sortable
                            x-on:end="reorderRecords($el.sortable.toArray())"
                        <?php endif; ?>
                    >
                        <?php $__currentLoopData = $arrayRecordState; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recordState): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <!--[if BLOCK]><![endif]--><?php if($isListWithLineBreaks && (! $isLimitedListExpandable) && ($loop->iteration > $listLimit)): ?>
                                <?php continue; ?>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            
                            <?php
                                if ($recordState instanceof \Illuminate\Database\Eloquent\Model) {
                                    $recordStateKey = $recordState->getKey();
                                    $formattedState = $formatState($recordState);
                                    
                                    $recordUrl = $getRecordUrl($recordState);
                                    $badgeColor = $getBadgeColor($recordState);
                                    $badgeIcon = $getBadgeIcon($recordState);
                                    $badgeIconPosition = $getBadgeIconPosition($recordState);
                                    
                                    $shouldImplodeRecordState = ! $isListWithLineBreaks && ! $isBadge;
                                } else {
                                    $recordStateKey = $recordState;
                                    $formattedState = $recordState;
                                    
                                    $recordUrl = null;
                                    $badgeColor = null;
                                    $badgeIcon = null;
                                    $badgeIconPosition = null;
                                    $shouldImplodeRecordState = ! $isListWithLineBreaks && ! $isBadge;
                                }
                            ?>
                            
                            <<?php echo e($isListWithLineBreaks ? 'li' : 'div'); ?>

                                <?php if($isListWithLineBreaks && ($loop->iteration > $listLimit)): ?>
                                    x-cloak
                                    x-show="! isLimited"
                                    x-transition
                                <?php endif; ?>
                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'flex' => ! $isBulleted,
                                    'max-w-max' => ! ($isBulleted || $isBadge),
                                    'w-max' => $isBadge,
                                    'max-w-full',
                                ]); ?>"
                                <?php if($isMultiple && ! $isDisabled && $isReorderable): ?>
                                    x-sortable-handle
                                    x-sortable-item="<?php echo e($recordStateKey); ?>"
                                <?php endif; ?>
                            >
                                <!--[if BLOCK]><![endif]--><?php if($isBadge): ?>
                                    <?php if (isset($component)) { $__componentOriginal986dce9114ddce94a270ab00ce6c273d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal986dce9114ddce94a270ab00ce6c273d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.badge','data' => ['color' => $badgeColor,'icon' => $badgeIcon,'iconPosition' => $badgeIconPosition,'tag' => $recordUrl ? 'a' : null,'href' => $recordUrl,'target' => '_blank','class' => 'group [&_.truncate]:whitespace-normal max-w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($badgeColor),'icon' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($badgeIcon),'icon-position' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($badgeIconPosition),'tag' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recordUrl ? 'a' : null),'href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recordUrl),'target' => '_blank','class' => 'group [&_.truncate]:whitespace-normal max-w-full']); ?>
                                        <span class="inline-flex flex-row items-center">
                                            <span
                                                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                                    'group-hover:underline' => $recordUrl,
                                                ]); ?>"
                                            >
                                                <?php echo e($formattedState); ?>

                                            </span>
                                            
                                            <!--[if BLOCK]><![endif]--><?php if (! ($isDisabled)): ?>
                                                <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-m-x-mark','class' => 'inline shrink-0 w-4 h-4 hover:bg-gray-400/25 rounded-full hover:mix-blend-darken dark:hover:mix-blend-lighten ml-1','xOn:click' => 'removeRecord(' . \Illuminate\Support\Js::from($recordStateKey) . ')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-m-x-mark','class' => 'inline shrink-0 w-4 h-4 hover:bg-gray-400/25 rounded-full hover:mix-blend-darken dark:hover:mix-blend-lighten ml-1','x-on:click' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('removeRecord(' . \Illuminate\Support\Js::from($recordStateKey) . ')')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $attributes = $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $component = $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
                                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        </span>
                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $attributes = $__attributesOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $component = $__componentOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__componentOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
                                <?php else: ?>
                                    <div
                                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                            'text-base inline-flex flex-row items-center',
                                        ]); ?>"
                                        class="group"
                                    >
                                        <!--[if BLOCK]><![endif]--><?php if($recordUrl): ?>
                                            <?php if (isset($component)) { $__componentOriginal549c94d872270b69c72bdf48cb183bc9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal549c94d872270b69c72bdf48cb183bc9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.link','data' => ['href' => $recordUrl]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($recordUrl)]); ?>
                                                <?php echo e($formattedState); ?>

                                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $attributes = $__attributesOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $component = $__componentOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__componentOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
                                        <?php else: ?>
                                            <span><?php echo e($formattedState); ?></span>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        
                                        <!--[if BLOCK]><![endif]--><?php if (! ($isDisabled)): ?>
                                            <?php if (isset($component)) { $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.icon','data' => ['icon' => 'heroicon-m-x-mark','class' => 'inline shrink-0 w-5 h-5 cursor-pointer opacity-50 hover:bg-gray-400/25 rounded-full hover:mix-blend-darken dark:hover:mix-blend-lighten ml-1','xOn:click' => 'removeRecord(' . \Illuminate\Support\Js::from($recordStateKey) . ')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-m-x-mark','class' => 'inline shrink-0 w-5 h-5 cursor-pointer opacity-50 hover:bg-gray-400/25 rounded-full hover:mix-blend-darken dark:hover:mix-blend-lighten ml-1','x-on:click' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('removeRecord(' . \Illuminate\Support\Js::from($recordStateKey) . ')')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $attributes = $__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__attributesOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950)): ?>
<?php $component = $__componentOriginalbfc641e0710ce04e5fe02876ffc6f950; ?>
<?php unset($__componentOriginalbfc641e0710ce04e5fe02876ffc6f950); ?>
<?php endif; ?>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                        
                                        <!--[if BLOCK]><![endif]--><?php if($shouldImplodeRecordState && ! $loop->last): ?>
                                            <span class="inline whitespace-pre-wrap">, </span>
                                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    </div>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </<?php echo e($isListWithLineBreaks ? 'li' : 'div'); ?>>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                
                        <!--[if BLOCK]><![endif]--><?php if($limitedArrayRecordStateCount ?? 0): ?>
                            <<?php echo e($isListWithLineBreaks ? 'li' : 'div'); ?>>
                                <!--[if BLOCK]><![endif]--><?php if($isListWithLineBreaks && $isLimitedListExpandable): ?>
                                    <?php if (isset($component)) { $__componentOriginal549c94d872270b69c72bdf48cb183bc9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal549c94d872270b69c72bdf48cb183bc9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.link','data' => ['color' => 'gray','tag' => 'button','xOn:click.prevent' => 'isLimited = false','xShow' => 'isLimited']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gray','tag' => 'button','x-on:click.prevent' => 'isLimited = false','x-show' => 'isLimited']); ?>
                                        <?php echo e(trans_choice('filament-record-finder::translations.forms.components.record-finder.expandable-limited-list.expand_list', $limitedArrayRecordStateCount)); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $attributes = $__attributesOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $component = $__componentOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__componentOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
                                
                                    <?php if (isset($component)) { $__componentOriginal549c94d872270b69c72bdf48cb183bc9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal549c94d872270b69c72bdf48cb183bc9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.link','data' => ['color' => 'gray','tag' => 'button','xCloak' => true,'xOn:click.prevent' => 'isLimited = true','xShow' => '! isLimited']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gray','tag' => 'button','x-cloak' => true,'x-on:click.prevent' => 'isLimited = true','x-show' => '! isLimited']); ?>
                                        <?php echo e(trans_choice('filament-record-finder::translations.forms.components.record-finder.expandable-limited-list.collapse_list', $limitedArrayRecordStateCount)); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $attributes = $__attributesOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__attributesOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal549c94d872270b69c72bdf48cb183bc9)): ?>
<?php $component = $__componentOriginal549c94d872270b69c72bdf48cb183bc9; ?>
<?php unset($__componentOriginal549c94d872270b69c72bdf48cb183bc9); ?>
<?php endif; ?>
                                <?php else: ?>
                                    <span
                                        class="text-sm text-gray-500 dark:text-gray-400"
                                    >
                                        <?php echo e(trans_choice('filament-record-finder::translations.forms.components.record-finder.limited-list.more_list_items', $limitedArrayRecordStateCount)); ?>

                                    </span>
                                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            </<?php echo e($isListWithLineBreaks ? 'li' : 'div'); ?>>
                        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    </<?php echo e($isListWithLineBreaks ? 'ul' : 'div'); ?>>
                <?php else: ?>
                    <div class="text-sm text-gray-400 dark:text-gray-500">
                        <?php echo e($getPlaceholder() ?? __('filament-record-finder::translations.forms.components.record-finder.placeholder')); ?>

                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        
                <div
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'mt-3' => ! $isInline,
                    ]); ?>"
                >
                    <?php echo e($getAction('openModal')); ?>

                </div>
            </div>
    
            <!--[if BLOCK]><![endif]--><?php if($visibleSuffixActions): ?>
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $visibleSuffixActions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suffixAction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <?php echo e($suffixAction); ?>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php /**PATH /var/www/filamentphpv4/vendor/ralphjsmit/laravel-filament-record-finder/resources/views/forms/components/record-finder.blade.php ENDPATH**/ ?>