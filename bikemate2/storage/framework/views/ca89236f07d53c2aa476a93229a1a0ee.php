<?php $__env->startSection('title', $listing->bike->title); ?>
<?php $__env->startSection('content'); ?>
<?php $b = $listing->bike; $img = $b->images->first(); ?>
<a href="<?php echo e(route($listing->type === 'sale' ? 'buy' : 'rent')); ?>" class="text-sm font-semibold underline">Back to listings</a>
<div class="mt-4 grid gap-8 lg:grid-cols-3">
  <div class="lg:col-span-2">
    <?php if($img): ?><img src="<?php echo e(asset('storage/'.$img->image_path)); ?>" alt="<?php echo e($b->title); ?>" class="h-80 w-full rounded-lg object-cover">
    <?php else: ?><div class="flex h-80 items-center justify-center rounded-lg bg-navy text-7xl font-bold text-white/90" aria-hidden="true"><?php echo e(strtoupper(substr($b->brand,0,1).substr($b->model,0,1))); ?></div><?php endif; ?>
    <h1 class="mt-6 text-3xl font-bold"><?php echo e($b->title); ?></h1>
    <p class="mt-1 text-navy-soft"><?php echo e($b->location); ?></p>
    <p class="mt-4 max-w-prose leading-relaxed"><?php echo e($listing->description); ?></p>

    <table class="panel mt-6 w-full overflow-hidden">
      <thead><tr><th class="th w-1/3">Specification</th><th class="th">Detail</th></tr></thead>
      <tbody>
        <?php $__currentLoopData = [['Brand',$b->brand],['Model',$b->model],['Year',$b->year],['Mileage',number_format($b->mileage).' km'],['Engine',$b->engine_cc ? $b->engine_cc.' cc' : 'N/A'],['Condition',ucfirst($b->condition)]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$k,$v]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>"><td class="td font-semibold"><?php echo e($k); ?></td><td class="td"><?php echo e($v); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>

  <aside class="panel h-fit p-6">
    <p class="text-2xl font-bold"><?php echo e($listing->price_label); ?></p>
    <?php if($listing->type === 'rent'): ?>
      <div data-estimate data-rate="<?php echo e((float) $listing->price); ?>" class="mt-5 space-y-3">
        <div><label for="start_date" class="label">Pickup date</label><input id="start_date" type="date" class="field"></div>
        <div><label for="end_date" class="label">Return date</label><input id="end_date" type="date" class="field"></div>
        <p id="estimate_out" class="rounded-md bg-mist px-3 py-2.5 text-sm font-semibold">Select dates to see the estimate</p>
        <button disabled class="btn-primary w-full cursor-not-allowed opacity-50">Request booking</button>
        <p class="text-xs text-navy-soft">Booking requests go live in Task 5. Owner confirmation is required.</p>
      </div>
    <?php endif; ?>
    <div class="mt-6 border-t border-line pt-5 text-sm">
      <p class="font-bold"><?php echo e($listing->type === 'sale' ? 'Seller' : 'Rental provider'); ?></p>
      <p class="mt-1"><?php echo e($b->owner->name); ?></p>
      <?php if(auth()->guard()->check()): ?>
        <p class="mt-1"><?php echo e($b->owner->phone ?: 'No phone provided'); ?></p>
      <?php else: ?>
        <p class="mt-1 text-navy-soft"><a href="<?php echo e(route('login')); ?>" class="font-semibold underline">Log in</a> to see contact details.</p>
      <?php endif; ?>
    </div>
  </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Bikemates\bikemate\resources\views\bikes\show.blade.php ENDPATH**/ ?>