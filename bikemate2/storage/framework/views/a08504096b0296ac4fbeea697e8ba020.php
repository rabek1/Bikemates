
<section
  id="how-it-works"
  class="bg-cover bg-center bg-no-repeat py-20"
  style="background-color: #1e293b;">
  <div class="mx-auto max-w-7xl px-4 text-center">
    <p class="text-sm font-semibold uppercase tracking-widest text-white">How it works</p>
    <h2 class="mx-auto mt-3 max-w-3xl text-center text-3xl font-extrabold leading-tight text-white sm:text-3xl">Presenting Your New Go-To Bike Rental Experience</h2>
    <div class="mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
      <?php $__currentLoopData = config('bikemate.steps'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex flex-col items-center">
          <div class="relative grid h-24 w-24 place-items-center rounded-full bg-white text-accent shadow-sm ring-1 ring-line">
            <?php echo $__env->make('icons.'.$step['icon'], ['class' => 'h-12 w-12', 'sw' => 1.5], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <span class="absolute -right-1 -top-1 grid h-7 w-7 place-items-center rounded-full bg-navy-deep text-xs font-bold text-white"><?php echo e($i + 1); ?></span>
          </div>
          <h3 class="mt-6 text-xl font-bold text-white"><?php echo e($step['title']); ?></h3>
          <p class="mt-2 max-w-[16rem] leading-relaxed text-white"><?php echo e($step['text']); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/how-it-works.blade.php ENDPATH**/ ?>