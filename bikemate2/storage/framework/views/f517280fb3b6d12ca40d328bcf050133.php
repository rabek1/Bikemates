<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Listings reported by users as suspicious or misleading.</p>
<?php echo $__env->make('admin._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<form method="GET" class="mb-4 flex flex-wrap items-center gap-3">
  <label for="status" class="text-sm font-semibold">Show</label>
  <select id="status" name="status" onchange="this.form.submit()" class="field max-w-[12rem]">
    <?php $__currentLoopData = ['open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed', 'all' => 'All']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($k); ?>" <?php if($status === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select>
  <noscript><button class="btn-primary">Filter</button></noscript>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Listing</th><th class="th">Reported by</th><th class="th">Reason</th><th class="th">Date</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><a href="<?php echo e(route('bikes.show', $r->listing)); ?>" class="hover:underline"><?php echo e($r->listing->bike->title); ?></a></td>
          <td class="td"><?php echo e($r->reporter->name); ?></td>
          <td class="td max-w-md"><?php echo e($r->reason); ?></td>
          <td class="td whitespace-nowrap"><?php echo e($r->created_at->format('d M Y')); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td">
            <?php if($r->status === 'open'): ?>
              <div class="flex flex-wrap gap-2">
                <?php echo $__env->make('partials.action', ['action' => route('admin.reports.resolve', $r), 'label' => 'Take down listing', 'class' => 'btn-primary', 'confirm' => 'Reject the listing and close all its reports?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php echo $__env->make('partials.action', ['action' => route('admin.reports.dismiss', $r), 'label' => 'Dismiss'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
              </div>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="td text-navy-soft">No reports with this status.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php echo e($reports->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/admin/reports.blade.php ENDPATH**/ ?>