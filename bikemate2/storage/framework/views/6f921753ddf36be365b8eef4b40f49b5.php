
<section class="bg-white py-16">
  <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 lg:grid-cols-2">
    <div>
      <span class="inline-block rounded-2xl bg-accent px-6 py-3.5 font-bold text-navy-deep">Coming Soon</span>
      <h2 class="mt-8 text-4xl font-extrabold leading-tight text-navy-deep sm:text-5xl">A Smarter Way to Rent Bikes is Coming Soon</h2>
      <p class="mt-6 text-lg text-navy-soft">Install App</p>
      <div class="mt-3 flex flex-wrap gap-3">
        <?php $__currentLoopData = [['GET IT ON', 'Google Play'], ['Download on the', 'App Store']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$small, $store]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <span class="inline-flex min-w-[11rem] cursor-not-allowed flex-col rounded-xl bg-black px-5 py-3 text-white opacity-90" title="Coming soon">
            <span class="text-[11px] uppercase tracking-wide text-white/80"><?php echo e($small); ?></span>
            <span class="text-xl font-bold leading-tight"><?php echo e($store); ?></span>
          </span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <div class="h-72 overflow-hidden rounded-3xl bg-accent lg:h-80">
      <img src="<?php echo e(asset('images/cafe-racer.png')); ?>" alt="Cafe racer motorcycle" class="h-full w-full object-cover">
    </div>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/app-banner.blade.php ENDPATH**/ ?>