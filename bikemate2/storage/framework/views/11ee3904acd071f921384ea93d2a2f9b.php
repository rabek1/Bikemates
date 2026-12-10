<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php
  $fmt = fn ($b) => $b->start_date->format('d M') . ' to ' . $b->end_date->format('d M Y');
  $stats = [
    ['My listings', $listings->count()],
    ['Awaiting approval', $listings->where('status', 'pending')->count()],
    ['Requests to answer', $requests->where('status', 'pending')->count()],
    ['My bookings', $bookings->count()],
  ];
?>
<div class="flex flex-wrap items-end justify-between gap-3">
  <div>
    <h1 class="text-3xl font-extrabold">Hello, <?php echo e(auth()->user()->name); ?></h1>
    <p class="mt-1 text-sm text-navy-soft">Your listings, booking requests and enquiries in one place.</p>
  </div>
  <a href="<?php echo e(route('sell')); ?>" class="btn-accent px-5 py-3">Add a listing</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $n]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="panel p-5"><p class="text-3xl font-extrabold"><?php echo e($n); ?></p><p class="mt-1 text-sm text-navy-soft"><?php echo e($label); ?></p></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<section class="panel mt-8 overflow-hidden" id="listings">
  <h2 class="border-b border-line px-5 py-4 font-bold">My listings</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Type</th><th class="th">Price</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><a href="<?php echo e(route('bikes.show', $l)); ?>" class="hover:underline"><?php echo e($l->bike->title); ?></a></td>
          <td class="td"><?php echo e($l->type === 'sale' ? 'For sale' : 'For rent'); ?></td>
          <td class="td"><?php echo e($l->price_label); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $l->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td"><div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('listings.edit', $l)); ?>" class="btn-outline !px-3 !py-1.5 text-xs">Edit</a>
            <?php if($l->type === 'sale' && $l->status === 'active'): ?>
              <?php echo $__env->make('partials.action', ['action' => route('listings.sold', $l), 'label' => 'Mark sold', 'confirm' => 'Mark this bike as sold?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
            <?php echo $__env->make('partials.action', ['action' => route('listings.destroy', $l), 'method' => 'DELETE', 'label' => 'Delete', 'confirm' => 'Delete this listing permanently?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          </div></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="td text-navy-soft">No listings yet. <a href="<?php echo e(route('sell')); ?>" class="font-semibold underline">Publish your first one.</a></td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>


<section class="panel mt-8 overflow-hidden" id="requests">
  <h2 class="border-b border-line px-5 py-4 font-bold">Booking requests for my bikes</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Renter</th><th class="th">Dates</th><th class="th">Total</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><?php echo e($r->bike->title); ?></td>
          <td class="td"><?php echo e($r->renter->name); ?><span class="block text-xs text-navy-soft"><?php echo e($r->renter->phone ?: $r->renter->email); ?></span></td>
          <td class="td"><?php echo e($fmt($r)); ?><span class="block text-xs text-navy-soft"><?php echo e($r->days); ?> day(s)</span></td>
          <td class="td">৳ <?php echo e(number_format($r->total_price)); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td"><div class="flex flex-wrap gap-2">
            <?php if($r->status === 'pending'): ?>
              <?php echo $__env->make('partials.action', ['action' => route('bookings.confirm', $r), 'label' => 'Confirm', 'class' => 'btn-primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
              <?php echo $__env->make('partials.action', ['action' => route('bookings.reject', $r), 'label' => 'Reject', 'confirm' => 'Reject this request?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php elseif($r->status === 'confirmed'): ?>
              <?php echo $__env->make('partials.action', ['action' => route('bookings.cancel', $r), 'label' => 'Cancel', 'confirm' => 'Cancel this confirmed booking?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
          </div></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="td text-navy-soft">No booking requests yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>


<section class="panel mt-8 overflow-hidden" id="bookings">
  <h2 class="border-b border-line px-5 py-4 font-bold">My bookings</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Bike</th><th class="th">Owner</th><th class="th">Dates</th><th class="th">Total</th><th class="th">Status</th><th class="th">Actions</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><?php echo e($b->bike->title); ?></td>
          <td class="td"><?php echo e($b->bike->owner->name); ?><?php if($b->status === 'confirmed'): ?><span class="block text-xs text-navy-soft"><?php echo e($b->bike->owner->phone ?: $b->bike->owner->email); ?></span><?php endif; ?></td>
          <td class="td"><?php echo e($fmt($b)); ?></td>
          <td class="td">৳ <?php echo e(number_format($b->total_price)); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $b->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td">
            <?php if(in_array($b->status, ['pending', 'confirmed'])): ?>
              <?php echo $__env->make('partials.action', ['action' => route('bookings.cancel', $b), 'label' => 'Cancel', 'confirm' => 'Cancel this booking?'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="td text-navy-soft">No bookings yet. <a href="<?php echo e(route('rent')); ?>" class="font-semibold underline">Find a bike to rent.</a></td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>


<section class="panel mt-8 overflow-hidden" id="enquiries">
  <h2 class="border-b border-line px-5 py-4 font-bold">Enquiries about my bikes</h2>
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">From</th><th class="th">Bike</th><th class="th">Message</th><th class="th">Sent</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><?php echo e($e->sender->name); ?><span class="block text-xs font-normal text-navy-soft"><?php echo e($e->sender->phone ?: $e->sender->email); ?></span></td>
          <td class="td"><?php echo e($e->listing->bike->title); ?></td>
          <td class="td max-w-md"><?php echo e($e->message); ?></td>
          <td class="td whitespace-nowrap"><?php echo e($e->created_at->format('d M Y')); ?></td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" class="td text-navy-soft">No enquiries yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/dashboard.blade.php ENDPATH**/ ?>