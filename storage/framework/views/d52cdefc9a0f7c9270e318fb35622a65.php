<?php
    $heroSectionContent = getContent('hero_section.content', true);

    $imagePath = app()->getLocale() == 'ar' ? 'assets/images/frontend/hero_section/' . @$heroSectionContent?->data_values?->image_ar : 'assets/images/frontend/hero_section/' . @$heroSectionContent?->data_values?->image;
?>

<div class="relative bg-cover bg-center bg-no-repeat w-full h-[300px]" style="background-image: url('<?php echo e(getImage($imagePath, '1920x300')); ?>');">
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="w-full py-4">
            <h1 class="text-1xl sm:text-1xl md:text-2xl font-bold leading-tight mb-3 max-w-full md:max-w-[80%] lg:max-w-[700px] text-white">
                <?php echo e(@$heroSectionContent?->lang('title')); ?>

            </h1>
            <p class="text-sm sm:text-base md:text-sm max-w-full md:max-w-[80%] lg:max-w-[600px] text-white">
                <?php echo e(@$heroSectionContent?->lang('description')); ?>

            </p>
        </div>
    </div>
</div>
<?php /**PATH D:\abu-taleb-office\hrincu\resources\views/sections/hero_section.blade.php ENDPATH**/ ?>