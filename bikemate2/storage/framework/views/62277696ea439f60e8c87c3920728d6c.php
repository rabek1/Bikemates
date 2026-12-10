<?php $__env->startSection('title', 'Moderate listings'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Approve, reject or remove listings.</p>
<?php echo $__env->make('admin._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<form method="GET" class="mb-4 flex flex-wrap items-center gap-3">
  <label for="status" class="text-sm font-semibold">Show</label>
  <select id="status" name="status" onchange="this.form.submit()" class="field max-w-[12rem]">
    <?php $__currentLoopData = ['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected', 'sold' => 'Sold', 'all' => 'All']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($k); ?>" <?php if($status === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select>
  <noscript><button class="btn-primary">Filter</button></noscript>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Type</th><th class="th">Price</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><a href="<?php echo e(route('bikes.show', $l)); ?>" class="hover:underline"><?php echo e($l->bike->title); ?></a><span class="block text-xs font-normal text-navy-soft"><?php echo e($l->bike->location); ?></span></td>
          <td class="td"><?php echo e($l->bike->owner->name); ?></td>
          <td class="td"><?php echo e($l->type === 'sale' ? 'For sale' : 'For rent'); ?></td>
          <td class="td"><?php echo e($l->price_label); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $l->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td"><div class="flex flex-wrap gap-2">
            <?php if($l->status !== 'active'): ?>
              <?php echo $__env->make('partials.action', ['action' => route('admin.listings.approve', $l), 'label' => 'Approve', 'class' => 'btn-primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
            <?php if($l->status !== 'rejected'): ?>
              <?php echo $__env->make('partials.action', ['action' => route('admin.listings.reject', $l), 'label' => 'Reject', 'confirm' => 'Reject this listing?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
            <?php echo $__env->make('partials.action', ['action' => route('admin.listings.destroy', $l), 'method' => 'DELETE', 'label' => 'Delete', 'confirm' => 'Delete this listing permanently?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </div></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="td text-navy-soft">No listings with this status.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php echo e($listings->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/admin/listings.blade.php ENDPATH**/ ?>