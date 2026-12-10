<?php
  $tabs = [
    ['admin', 'Overview', null],
    ['admin.listings', 'Listings', \App\Models\Listing::where('status', 'pending')->count()],
    ['admin.users', 'Users', null],
    ['admin.reports', 'Reports', \App\Models\Report::where('status', 'open')->count()],
  ];
?>
<div class="mb-6 flex flex-wrap gap-2 border-b border-line pb-4">
  <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route($route)); ?>" class="inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-semibold <?php echo e(request()->routeIs($route) ? 'bg-navy-deep text-white' : 'bg-white text-navy hover:bg-mist border border-line'); ?>">
      <?php echo e($label); ?>

      <?php if($count): ?><span class="rounded-full bg-accent px-2 py-0.5 text-xs font-bold text-navy-deep"><?php echo e($count); ?></span><?php endif; ?>
    </a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/admin/_nav.blade.php ENDPATH**/ ?>