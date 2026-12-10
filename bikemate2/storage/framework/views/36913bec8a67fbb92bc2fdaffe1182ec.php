
<section class="bg-white py-16">
  <div class="mx-auto max-w-7xl space-y-14 px-4">
    <?php $__currentLoopData = [['Bikes for sale', 'Inspected, ready-to-ride motorcycles from trusted sellers.', $forSale, 'buy'], ['Bikes for rent', 'Rent by the day. Pick your dates and send a request.', $forRent, 'rent']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$heading, $sub, $items, $route]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div>
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
          <div><h2 class="text-3xl font-extrabold text-navy-deep"><?php echo e($heading); ?></h2><p class="mt-1 text-navy-soft"><?php echo e($sub); ?></p></div>
          <a href="<?php echo e(route($route)); ?>" class="inline-flex items-center gap-2 font-bold text-navy-deep hover:underline">See all <?php echo $__env->make('icons.arrow-right', ['class' => 'h-4 w-4'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('bikes._card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-sm text-navy-soft">No listings yet.</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/listings.blade.php ENDPATH**/ ?>