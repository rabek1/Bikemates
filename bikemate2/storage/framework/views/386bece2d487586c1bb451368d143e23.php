<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-2xl font-bold">Hello, <?php echo e(auth()->user()->name); ?></h1>
<p class="mt-1 text-sm text-navy-soft">Your listings and rental bookings in one place.</p>

<?php $__currentLoopData = [['My listings', $listings, ['Bike','Type','Price','Status']], ['My bookings', $bookings, ['Bike','Dates','Total','Status']]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $rows, $cols]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <section class="panel mt-8 overflow-hidden">
    <h2 class="border-b border-line px-5 py-4 font-bold"><?php echo e($title); ?></h2>
    <table class="w-full">
      <thead><tr><?php $__currentLoopData = $cols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="th"><?php echo e($c); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
      <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
            <?php if($title === 'My listings'): ?>
              <td class="td font-semibold"><?php echo e($r->bike->title); ?></td><td class="td"><?php echo e(ucfirst($r->type)); ?></td><td class="td"><?php echo e($r->price_label); ?></td><td class="td"><?php echo e(ucfirst($r->status)); ?></td>
            <?php else: ?>
              <td class="td font-semibold"><?php echo e($r->bike->title); ?></td><td class="td"><?php echo e($r->start_date->format('d M')); ?> to <?php echo e($r->end_date->format('d M Y')); ?></td><td class="td">৳ <?php echo e(number_format($r->total_price)); ?></td><td class="td"><?php echo e(ucfirst($r->status)); ?></td>
            <?php endif; ?>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="4" class="td text-navy-soft">Nothing here yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Bikemates\bikemate\resources\views\dashboard.blade.php ENDPATH**/ ?>