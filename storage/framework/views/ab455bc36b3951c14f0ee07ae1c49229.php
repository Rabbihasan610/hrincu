

<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['title' => $title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title)]); ?>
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

    <div class="container mx-auto px-4 py-10 md:py-20">
        <div class="bg-white p-6 md:p-10 rounded-lg">
            <div class="w-full h-96 md:h-[500px] overflow-hidden rounded-md mb-8">
                <img src="<?php echo e(getImage(getFilePath('deafult_service') . '/' . $community_partnership->image)); ?>" alt="<?php echo e($community_partnership->lang('title')); ?> Image" class="w-full h-full object-cover">
            </div>

            <h3 class="text-2xl md:text-3xl font-bold mb-6 text-gray-900 leading-tight"><?php echo e($community_partnership->lang('title')); ?></h3>

            <div class="text-base md:text-lg text-gray-700 leading-relaxed ">
                <?php echo e($community_partnership->lang('description')); ?>


                <?php if($community_partnership->created_at): ?>
                    <p class="mt-4 text-gray-600"><strong><?php echo app('translator')->get('Created Date'); ?></strong> <?php echo e(\Carbon\Carbon::parse($community_partnership->created_at)->format('M d, Y')); ?></p>
                <?php endif; ?>
               
            </div>

            <div class="mt-10">
                <a href="<?php echo e(route('community.partnership')); ?>" class="inline-block px-6 py-2 border-1 border-purple-500 text-purple-500 rounded-md font-semibold hover:bg-purple-500 hover:text-white transition duration-300">
                    &larr; <?php echo app('translator')->get('Back'); ?>
                </a>
            </div>
        </div>
    </div>

    <?php if(@$sections->secs != null): ?>
        <?php $__currentLoopData = json_decode($sections->secs); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('sections.' . $sec, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('web.layouts.frontend', ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\abu-taleb-office\hrincu\resources\views/web/community-partnership-details.blade.php ENDPATH**/ ?>