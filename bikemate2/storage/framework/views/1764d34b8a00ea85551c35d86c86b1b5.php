
<section data-promo-section class="relative overflow-hidden bg-charcoal py-16">
  <div class="relative mx-auto max-w-7xl px-4">
    <div data-slider class="relative overflow-hidden rounded-3xl bg-white text-charcoal shadow-2xl">
       <div data-slider class="relative isolate overflow-hidden rounded-3xl bg-white text-charcoal shadow-2xl">
      <div data-promo-card-bg class="pointer-events-none absolute inset-0 -z-10 bg-cover bg-center transition-opacity duration-700" style="background-image:linear-gradient(to right, rgba(255,255,255,.92) 0%, rgba(255,255,255,.82) 48%, rgba(255,255,255,.20) 100%), url('<?php echo e(asset(config('bikemate.slides')[0]['image'])); ?>')"></div>
            
      <?php $__currentLoopData = config('bikemate.slides'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div data-slide data-bg="<?php echo e(asset($slide['image'])); ?>" class="<?php echo e($loop->first ? 'promo-slide promo-slide-active' : 'promo-slide hidden'); ?> flex min-h-[26rem] flex-col justify-center px-8 py-14 sm:px-14">
          <p class="max-w-xs text-lg font-bold text-accent"><?php echo e($slide['kicker']); ?></p>
          <h2 class="mt-4 max-w-3xl text-3xl font-extrabold leading-tight sm:text-5xl"><?php echo e($slide['title']); ?></h2>
          <div class="mt-8"><a href="<?php echo e(route($slide['route'])); ?>" class="btn-accent px-6 py-3.5 text-base"><?php echo e($slide['cta']); ?> <?php echo $__env->make('icons.arrow-right', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <div class="absolute bottom-6 right-6 z-[100] flex gap-3">
        <button type="button" data-prev aria-label="Previous slide" class="relative z-[100] grid h-12 w-12 cursor-pointer place-items-center rounded-full bg-white/90 text-navy-deep transition hover:bg-white"><?php echo $__env->make('icons.arrow-left', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
        <button type="button" data-next aria-label="Next slide" class="relative z-[100] grid h-12 w-12 cursor-pointer place-items-center rounded-full bg-white/90 text-navy-deep transition hover:bg-white"><?php echo $__env->make('icons.arrow-right', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
      </div>
    </div>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/promo-slider.blade.php ENDPATH**/ ?>