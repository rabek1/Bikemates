<?php $__env->startSection('title', 'Sell or rent out a bike'); ?>
<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-3xl">
  <h1 class="text-3xl font-extrabold">Publish a listing</h1>
  <p class="mt-1 mb-6 text-navy-soft">Sell your motorcycle or rent it out by the day.</p>
  <?php echo $__env->make('listings._form', ['listing' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/listings/create.blade.php ENDPATH**/ ?>