<?php $img = config('bikemate.images.app'); $appUrl = $img && file_exists(public_path($img)) ? asset($img) : null; ?>
<section class="bg-mist py-16">
  <div class="container-x grid items-center gap-10 lg:grid-cols-2">
    <div>
      <span class="inline-block rounded-2xl bg-accent px-6 py-3 text-lg font-bold text-navy-deep">Coming soon</span>
      <h2 class="mt-8 text-3xl font-extrabold leading-tight sm:text-5xl">A smarter way to rent bikes is coming soon</h2>
      <p class="mt-6 text-navy-soft">Install app</p>
      <div class="mt-3 flex flex-wrap gap-3">
        <?php $__currentLoopData = [['GET IT ON', 'Google Play'], ['Download on the', 'App Store']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$small, $big]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <span aria-disabled="true" class="inline-flex min-w-44 cursor-not-allowed flex-col rounded-xl bg-black px-5 py-3 text-white">
            <span class="text-[11px] uppercase tracking-wider text-white/70"><?php echo e($small); ?></span>
            <span class="text-xl font-bold leading-tight"><?php echo e($big); ?></span>
          </span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <?php if($appUrl): ?>
      <img src="<?php echo e($appUrl); ?>" alt="<?php echo e(config('bikemate.name')); ?> app coming soon" class="w-full rounded-2xl object-cover">
    <?php else: ?>
      <div class="rounded-2xl bg-accent p-8 sm:p-10">
        <div class="max-w-xs rounded-xl bg-navy-deep p-6 text-white">
          <p class="text-xs font-bold uppercase tracking-widest text-accent"><?php echo e(config('bikemate.name')); ?> app</p>
          <p class="mt-2 text-2xl font-extrabold leading-tight">Book your ride anytime, anywhere</p>
          <p class="mt-3 text-sm text-white/70">Easy booking · Secure · 24/7 support</p>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php /**PATH D:\Projects\Bikemates\bikemate\resources\views\sections\app-promo.blade.php ENDPATH**/ ?>