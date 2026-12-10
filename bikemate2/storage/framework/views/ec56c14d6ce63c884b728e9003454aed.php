<?php $__env->startSection('title', $type === 'sale' ? 'Buy Bikes' : 'Rent Bikes'); ?>
<?php $__env->startSection('content'); ?>
<?php $route = $type === 'sale' ? 'buy' : 'rent'; ?>
<h1 class="text-2xl font-bold"><?php echo e($type === 'sale' ? 'Bikes for sale' : 'Bikes for rent'); ?></h1>

<form method="GET" action="<?php echo e(route($route)); ?>" class="panel mt-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">
  <div><label for="brand" class="label">Brand</label>
    <select id="brand" name="brand" class="field"><option value="">All</option><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('brand')===$b): echo 'selected'; endif; ?>><?php echo e($b); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div><label for="model" class="label">Model</label><input id="model" name="model" value="<?php echo e(request('model')); ?>" class="field"></div>
  <div><label for="location" class="label">Location</label>
    <select id="location" name="location" class="field"><option value="">All</option><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('location')===$l): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  <div><label for="min_price" class="label">Min ৳</label><input id="min_price" name="min_price" type="number" min="0" value="<?php echo e(request('min_price')); ?>" class="field"></div>
  <div><label for="max_price" class="label">Max ৳</label><input id="max_price" name="max_price" type="number" min="0" value="<?php echo e(request('max_price')); ?>" class="field"></div>
  <?php if($type === 'rent'): ?>
    <div><label for="start_date" class="label">Pickup date</label><input id="start_date" type="date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="field"></div>
    <div><label for="end_date" class="label">Return date</label><input id="end_date" type="date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="field"></div>
  <?php endif; ?>
  <div><label for="sort" class="label">Sort</label>
    <select id="sort" name="sort" class="field">
      <option value="">Newest</option>
      <option value="price_asc" <?php if(request('sort')==='price_asc'): echo 'selected'; endif; ?>>Price: low to high</option>
      <option value="price_desc" <?php if(request('sort')==='price_desc'): echo 'selected'; endif; ?>>Price: high to low</option>
    </select></div>
  <div class="flex gap-2 sm:col-span-2 lg:col-span-6">
    <button class="btn-primary">Apply filters</button>
    <a href="<?php echo e(route($route)); ?>" class="btn-outline">Reset</a>
  </div>
</form>

<p class="mt-6 text-sm text-navy-soft"><?php echo e($listings->total()); ?> <?php echo e(\Illuminate\Support\Str::plural('result', $listings->total())); ?></p>
<div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('bikes._card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="panel col-span-full p-8 text-center text-sm">No bikes match your filters. Try widening your search.</p>
  <?php endif; ?>
</div>
<?php echo e($listings->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/bikes/index.blade.php ENDPATH**/ ?>