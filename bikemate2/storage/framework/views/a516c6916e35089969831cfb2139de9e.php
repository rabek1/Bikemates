
<section id="faq" class="bg-paper py-20">
  <div class="mx-auto max-w-7xl px-4">
    <div class="text-center">
      <h2 class="text-3xl font-extrabold text-navy-deep sm:text-5xl">Everything You Need to Know</h2>
      <p class="mx-auto mt-4 max-w-3xl text-lg text-navy-soft">Answers to common questions about renting, buying and selling motorcycles, bike availability, documents and booking with BikeMate.</p>
    </div>
    <div class="mt-12 grid items-start gap-4 sm:grid-cols-1">
      <?php $__currentLoopData = config('bikemate.faqs'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <details class="group rounded-2xl border border-line bg-white open:shadow-md" <?php if($loop->first): ?> open <?php endif; ?>>
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 text-lg font-bold text-navy-deep [&::-webkit-details-marker]:hidden">
            <?php echo e($faq['q']); ?>

            <span class="shrink-0 transition-transform group-open:rotate-180"><?php echo $__env->make('icons.chevron-down', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
          </summary>
          <p class="px-6 pb-6 leading-relaxed text-navy-soft"><?php echo e($faq['a']); ?></p>
        </details>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/faq.blade.php ENDPATH**/ ?>