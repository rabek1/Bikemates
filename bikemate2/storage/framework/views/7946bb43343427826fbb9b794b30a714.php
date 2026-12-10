
<section
  class="relative overflow-hidden bg-cover bg-center bg-no-repeat text-white"
  style="background-image: linear-gradient(to right, rgba(20,20,20,.78), rgba(20,20,20,.35) 55%, rgba(20,20,20,.05)), url('<?php echo e(asset('images/brands/hero-bg.png')); ?>')">
  <div class="mx-auto max-w-7xl px-4 pb-10 pt-14 lg:pt-20">
    <div class="relative items-center lg:pb-24">
      <div class="relative z-10">
        <h1 class="text-4xl font-extrabold leading-[1.1] sm:text-4xl lg:text-5xl">Explore our Premium &amp; Inspected Bikes</h1>
        <?php if($minRent): ?>
          <p class="mt-8 text-lg text-white/70">Rentals
            <span class="mt-1 block text-2xl font-bold text-white">Starts from <span class="text-accent">৳<?php echo e(number_format($minRent)); ?></span> /day</span>
          </p>
        <?php endif; ?>
        <div class="mt-8 flex flex-wrap gap-3">
          <a href="<?php echo e(route('rent')); ?>" class="btn-accent px-6 py-3">Rent a Bike <?php echo $__env->make('icons.arrow-right', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
          <a href="<?php echo e(route('buy')); ?>" class="btn border border-white/30 px-6 py-3 text-white hover:bg-white/10">Buy a Bike</a>
        </div>
      </div>
    </div>

    
    <form action="<?php echo e(route('rent')); ?>" method="GET"
      class="relative z-10 mt-4 grid gap-1 rounded-3xl bg-night p-3 shadow-2xl ring-1 ring-white/10 sm:grid-cols-2 lg:mt-0 lg:-mb-2 lg:grid-cols-[1fr_1fr_1fr_1fr_auto] lg:items-center lg:rounded-full lg:py-4 lg:pl-8 lg:pr-4 lg:[&>label+label]:border-l lg:[&>label+label]:border-white/10">
      <?php
        $field = 'block cursor-pointer rounded-2xl px-4 py-2.5 lg:rounded-none';
        $input = 'mt-1 w-full cursor-pointer appearance-none border-0 bg-transparent p-0 text-base font-semibold text-white focus:outline-none focus:ring-0 [color-scheme:dark] [&>option]:text-navy-deep';
      ?>
      <label class="<?php echo e($field); ?>"><span class="text-xs text-white/55">Location</span>
        <select name="location" class="<?php echo e($input); ?>"><option value="">Anywhere in Bangladesh</option><?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($l); ?>"><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
      <label class="<?php echo e($field); ?>"><span class="text-xs text-white/55">Brand</span>
        <select name="brand" class="<?php echo e($input); ?>"><option value="">All Brands</option><?php $__currentLoopData = $brandOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b); ?>"><?php echo e($b); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
      <label class="<?php echo e($field); ?>"><span class="text-xs text-white/55">Start Date</span>
        <input type="date" name="start_date" class="<?php echo e($input); ?>"></label>
      <label class="<?php echo e($field); ?>"><span class="text-xs text-white/55">End Date</span>
        <input type="date" name="end_date" class="<?php echo e($input); ?>"></label>
      <button class="mx-auto mt-2 grid h-14 w-full place-items-center rounded-full bg-accent text-navy-deep transition hover:bg-accent-dark sm:col-span-2 lg:col-span-1 lg:mt-0 lg:w-14" aria-label="Search bikes">
        <?php echo $__env->make('icons.search', ['class' => 'h-6 w-6', 'sw' => 2.2], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </button>
    </form>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/hero.blade.php ENDPATH**/ ?>