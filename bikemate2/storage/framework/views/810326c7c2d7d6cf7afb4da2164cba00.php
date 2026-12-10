<?php $__env->startSection('title', 'Admin panel'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Moderate listings, manage users and review reports.</p>
<?php echo $__env->make('admin._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="panel p-5"><p class="text-3xl font-extrabold"><?php echo e($n); ?></p><p class="mt-1 text-sm text-navy-soft"><?php echo e($label); ?></p></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<section class="panel mt-8 overflow-hidden">
  <div class="flex items-center justify-between border-b border-line px-5 py-4">
    <h2 class="font-bold">Waiting for approval</h2>
    <a href="<?php echo e(route('admin.listings')); ?>" class="text-sm font-semibold underline">Review all</a>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Type</th><th class="th">Price</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $pending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><a href="<?php echo e(route('bikes.show', $l)); ?>" class="hover:underline"><?php echo e($l->bike->title); ?></a></td>
          <td class="td"><?php echo e($l->bike->owner->name); ?></td>
          <td class="td"><?php echo e($l->type === 'sale' ? 'For sale' : 'For rent'); ?></td>
          <td class="td"><?php echo e($l->price_label); ?></td>
          <td class="td"><div class="flex gap-2">
            <?php echo $__env->make('partials.action', ['action' => route('admin.listings.approve', $l), 'label' => 'Approve', 'class' => 'btn-primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.action', ['action' => route('admin.listings.reject', $l), 'label' => 'Reject', 'confirm' => 'Reject this listing?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </div></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="td text-navy-soft">Nothing is waiting. All caught up.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/admin/index.blade.php ENDPATH**/ ?>