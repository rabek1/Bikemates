<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
<div class="panel mx-auto max-w-lg p-10 text-center">
  <h1 class="text-2xl font-bold"><?php echo e($title); ?></h1>
  <p class="mt-2 text-sm text-navy-soft"> cooming soon <?php echo e($task); ?> of the project plan.</p>
  <a href="<?php echo e(route('home')); ?>" class="btn-primary mt-6">Back to home</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Bikemates\bikemate\resources\views\pages\soon.blade.php ENDPATH**/ ?>