<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps([
    'title' => null,
]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps([
    'title' => null,
]); ?>
<?php foreach (array_filter(([
    'title' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $page_slug = request()->segment(1);
    $topBanner = $page_slug ? getHeroBanner($page_slug, 'top_banner') : null;

    $image = $topBanner->image == '' ? asset('img/hero-bg.png') : $topBanner->image;
    $title = $topBanner->title == '' ? $title : $topBanner->title;
?>



<div class="relative bg-cover bg-center flex h-[15vh] items-center justify-start" style="background-image: url('<?php echo e(isset($image) ? asset($image) : asset('img/hero-bg.png')); ?>');" >
    <div class="absolute inset-0 bg-black opacity-70"></div>
    <div class="max-w-7xl container z-10 text-white pt-6 text-center">
        <h3 class="font-bold leading-tight mb-6 text-3xl">
            <?php echo e(__(@$title)); ?>

        </h3>
    </div>
</div>
<?php /**PATH D:\abu-taleb-office\hrincu\resources\views/components/breadcrumb.blade.php ENDPATH**/ ?>