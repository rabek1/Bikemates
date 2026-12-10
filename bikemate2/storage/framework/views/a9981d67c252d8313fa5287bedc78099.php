<?php $__env->startSection('title', $listing->bike->title); ?>
<?php $__env->startSection('content'); ?>
<?php
  $b = $listing->bike;
  $imgs = $b->images;
  $isOwner = auth()->check() && $b->owner_id === auth()->id();
  $fmt = fn ($d) => $d->format('d M Y');
?>
<a href="<?php echo e(route($listing->type === 'sale' ? 'buy' : 'rent')); ?>" class="text-sm font-semibold underline">Back to listings</a>

<?php if($listing->status !== 'active'): ?>
  <div class="mt-4 rounded-md border border-accent bg-accent/10 px-4 py-3 text-sm font-semibold">
    This listing is <strong><?php echo e($listing->status); ?></strong>, so only you and administrators can see this page.
  </div>
<?php endif; ?>

<div class="mt-4 grid gap-8 lg:grid-cols-3">
  <div class="lg:col-span-2">
    <?php if($imgs->isNotEmpty()): ?>
      <img src="<?php echo e(asset('storage/'.$imgs->first()->image_path)); ?>" alt="<?php echo e($b->title); ?>" class="h-80 w-full rounded-lg object-cover">
      <?php if($imgs->count() > 1): ?>
        <div class="mt-3 grid grid-cols-4 gap-3 sm:grid-cols-5">
          <?php $__currentLoopData = $imgs->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(asset('storage/'.$img->image_path)); ?>" target="_blank" rel="noopener"><img src="<?php echo e(asset('storage/'.$img->image_path)); ?>" alt="" class="h-20 w-full rounded-md object-cover"></a>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    <?php else: ?>
      <div class="flex h-80 items-center justify-center rounded-lg bg-navy text-7xl font-bold text-white/90" aria-hidden="true"><?php echo e(strtoupper(substr($b->brand,0,1).substr($b->model,0,1))); ?></div>
    <?php endif; ?>

    <h1 class="mt-6 text-3xl font-bold"><?php echo e($b->title); ?></h1>
    <p class="mt-1 text-navy-soft"><?php echo e($b->location); ?></p>
    <?php if($listing->description): ?><p class="mt-4 max-w-prose leading-relaxed"><?php echo e($listing->description); ?></p><?php endif; ?>

    <table class="panel mt-6 w-full overflow-hidden">
      <thead><tr><th class="th w-1/3">Specification</th><th class="th">Detail</th></tr></thead>
      <tbody>
        <?php $__currentLoopData = [['Brand',$b->brand],['Model',$b->model],['Year',$b->year],['Mileage',number_format($b->mileage).' km'],['Engine',$b->engine_cc ? $b->engine_cc.' cc' : 'N/A'],['Condition',ucfirst($b->condition)]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$k,$val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>"><td class="td font-semibold"><?php echo e($k); ?></td><td class="td"><?php echo e($val); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>

  <aside class="space-y-6">
    <div class="panel p-6">
      <p class="text-2xl font-bold"><?php echo e($listing->price_label); ?></p>

      <?php if($isManager): ?>
        <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="btn-outline mt-4 w-full">Edit this listing</a>
      <?php endif; ?>

      
      <?php if($listing->type === 'rent' && $listing->status === 'active'): ?>
        <?php if(auth()->guard()->check()): ?>
          <?php if($isOwner): ?>
            <p class="mt-5 rounded-md bg-mist px-3 py-2.5 text-sm">This is your bike. Booking requests appear on your dashboard.</p>
          <?php else: ?>
            <form method="POST" action="<?php echo e(route('bookings.store', $listing)); ?>" data-estimate data-rate="<?php echo e((float) $listing->price); ?>" class="mt-5 space-y-3">
              <?php echo csrf_field(); ?>
              <div><label for="start_date" class="label">Pickup date</label>
                <input id="start_date" name="start_date" type="date" value="<?php echo e(old('start_date')); ?>" required class="field">
                <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
              <div><label for="end_date" class="label">Return date</label>
                <input id="end_date" name="end_date" type="date" value="<?php echo e(old('end_date')); ?>" required class="field">
                <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
              <p id="estimate_out" class="rounded-md bg-mist px-3 py-2.5 text-sm font-semibold">Select dates to see the estimate</p>
              <button class="btn-primary w-full">Request booking</button>
              <p class="text-xs text-navy-soft">The owner must confirm your request. No payment is taken online.</p>
            </form>
          <?php endif; ?>
        <?php else: ?>
          <a href="<?php echo e(route('login')); ?>" class="btn-primary mt-5 w-full">Log in to request a booking</a>
        <?php endif; ?>

        <?php if($booked->isNotEmpty()): ?>
          <div class="mt-5 border-t border-line pt-4 text-sm">
            <p class="font-bold">Already booked</p>
            <ul class="mt-2 space-y-1 text-navy-soft">
              <?php $__currentLoopData = $booked; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($bk->start_date->format('d M')); ?> to <?php echo e($fmt($bk->end_date)); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        <?php endif; ?>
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

      <?php if($listing->type === 'sale' && $listing->status === 'active' && auth()->check() && ! $isOwner): ?>
        <form method="POST" action="<?php echo e(route('enquiries.store', $listing)); ?>" class="mt-5 space-y-3 border-t border-line pt-5">
          <?php echo csrf_field(); ?>
          <label for="message" class="label">Send an enquiry</label>
          <textarea id="message" name="message" rows="3" required minlength="10" maxlength="1000" class="field" placeholder="Hi, is this bike still available?"><?php echo e(old('message')); ?></textarea>
          <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          <button class="btn-accent w-full">Send enquiry</button>
        </form>
      <?php endif; ?>
    </div>

    
    <?php if(auth()->check() && ! $isOwner && $listing->status === 'active'): ?>
      <details class="panel p-4 text-sm">
        <summary class="cursor-pointer font-semibold">Report this listing</summary>
        <form method="POST" action="<?php echo e(route('reports.store', $listing)); ?>" class="mt-3 space-y-3">
          <?php echo csrf_field(); ?>
          <textarea name="reason" rows="3" required minlength="10" maxlength="500" class="field" placeholder="What looks wrong or suspicious?"><?php echo e(old('reason')); ?></textarea>
          <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          <button class="btn-outline w-full">Submit report</button>
        </form>
      </details>
    <?php endif; ?>
  </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/bikes/show.blade.php ENDPATH**/ ?>