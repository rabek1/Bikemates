
<section id="brands" class="bg-paper py-16">
  <div class="mx-auto max-w-7xl px-4">
    <h2 class="text-4xl font-extrabold text-navy-deep">Premium Brands</h2>
    <p class="mt-6 text-lg text-navy-soft">Unveil the Finest Selection of High-End Vehicles</p>

    <?php $brands = config('bikemate.brands'); ?>
    <div class="brand-marquee mt-8 overflow-hidden">
      <div class="brand-marquee-track flex w-max">
        <?php $__currentLoopData = [false, true]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $duplicate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="flex gap-4 pr-4" <?php if($duplicate): ?> aria-hidden="true" <?php endif; ?>>
            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
                $slug = \Illuminate\Support\Str::slug($brand);
                $logo = collect(['svg', 'png', 'webp'])->first(fn ($e) => file_exists(public_path("images/brands/{$slug}.{$e}")));
              ?>
              <a href="<?php echo e(route('buy', ['brand' => $brand])); ?>" class="grid h-44 w-56 shrink-0 place-items-center rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg" <?php if($duplicate): ?> tabindex="-1" <?php endif; ?>>
                <?php if($logo): ?>
                  <img src="<?php echo e(asset("images/brands/{$slug}.{$logo}")); ?>" alt="<?php echo e($brand); ?>" class="max-h-20 w-auto object-contain">
                <?php else: ?>
                  <span class="text-center text-xl font-extrabold uppercase tracking-wide text-navy-deep"><?php echo e($brand); ?></span>
                <?php endif; ?>
              </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/home/brands.blade.php ENDPATH**/ ?>