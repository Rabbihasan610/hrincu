<?php $__env->startSection('content'); ?>
    
   <?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['title' => 'Community Partnership']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Community Partnership']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>

    <?php if($community_partnerships->count() > 0): ?>
    <div class="container mx-auto px-4 py-10 md:py-20">
        <?php $__currentLoopData = $community_partnerships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $community_partnership): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="flex flex-col md:flex-row items-center gap-8 md:gap-12 mb-16 md:mb-20 bg-white p-6 md:p-10">
            <div class="w-full md:w-1/2 <?php echo e($loop->odd ? 'order-1' : 'order-2'); ?>">
                <h1 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900"><?php echo e($community_partnership?->lang('title')); ?></h1>
                <p class="text-base md:text-lg text-gray-600 mb-6">
                    <?php echo e($community_partnership?->lang('description')); ?>

                </p>
                <a href="<?php echo e(route('community.partnership.details', $community_partnership->id)); ?>" class="inline-block px-6 py-2 border-1 border-purple-500 text-purple-500 rounded-md font-semibold hover:bg-purple-500 hover:text-white transition duration-300"><?php echo app('translator')->get('View Details'); ?></a>
            </div>

            <div class="w-full md:w-1/2 h-64 md:h-96 overflow-hidden rounded-md <?php echo e($loop->odd ? 'order-2' : 'order-1'); ?>">
                <img src="<?php echo e(getImage(getFilePath('deafult_service') . '/' . $community_partnership->image)); ?>" alt="Training Program Image" class="w-full h-full object-cover">
            </div>
        </div>
    
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if(@$sections->secs != null): ?>
        <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('sections.' . $sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.layouts.frontend', ['title' => 'Community Partnership'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\abu-taleb-office\hrincu\resources\views/web/community_partnership.blade.php ENDPATH**/ ?>