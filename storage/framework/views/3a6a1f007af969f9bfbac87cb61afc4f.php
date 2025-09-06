<?php extract((new \Illuminate\Support\Collection($attributes->getAttributes()))->mapWithKeys(function ($value, $key) { return [Illuminate\Support\Str::camel(str_replace([':', '.'], ' ', $key)) => $value]; })->all(), EXTR_SKIP); ?>

<?php if (isset($component)) { $__componentOriginal1f72af7abc9cf6055c8bd5c52099441a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f72af7abc9cf6055c8bd5c52099441a = $attributes; } ?>
<?php $component = DefStudio\SearchableInput\View\Components\Wrapper::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchable-input-wrapper'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\DefStudio\SearchableInput\View\Components\Wrapper::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['attributes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($attributes)]); ?>

<?php echo e($slot ?? ""); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f72af7abc9cf6055c8bd5c52099441a)): ?>
<?php $attributes = $__attributesOriginal1f72af7abc9cf6055c8bd5c52099441a; ?>
<?php unset($__attributesOriginal1f72af7abc9cf6055c8bd5c52099441a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f72af7abc9cf6055c8bd5c52099441a)): ?>
<?php $component = $__componentOriginal1f72af7abc9cf6055c8bd5c52099441a; ?>
<?php unset($__componentOriginal1f72af7abc9cf6055c8bd5c52099441a); ?>
<?php endif; ?><?php /**PATH /var/www/filamentphpv4/storage/framework/views/eab374b53683e26514c40ce5ab46044e.blade.php ENDPATH**/ ?>