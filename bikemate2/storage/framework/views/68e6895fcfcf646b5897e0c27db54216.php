<?php $c = config('bikemate.contact'); ?>
<footer class="text-white/75" style="background:linear-gradient(135deg,#171717 0%,#252525 100%)">
  <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:grid-cols-2 lg:grid-cols-4">
    <div>
      <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 text-xl font-extrabold text-white">
        <span class="grid h-8 w-8 place-items-center rounded-lg bg-accent text-navy-deep"><?php echo $__env->make('icons.bike', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>BikeMate
      </a>
      <p class="mt-4 max-w-xs text-sm leading-relaxed">Buy, sell and rent motorcycles across Bangladesh, all in one place.</p>
      <div class="mt-5 flex flex-wrap gap-2">
        <?php $__currentLoopData = config('bikemate.socials'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e($s['url']); ?>" class="rounded-full border border-white/20 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:border-accent hover:text-accent"><?php echo e($s['label']); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Explore</h3>
      <ul class="mt-4 space-y-2.5 text-sm">
        <li><a class="transition hover:text-accent" href="<?php echo e(route('buy')); ?>">Buy Bikes</a></li>
        <li><a class="transition hover:text-accent" href="<?php echo e(route('rent')); ?>">Rent Bikes</a></li>
        <li><a class="transition hover:text-accent" href="<?php echo e(route('sell')); ?>">Sell a Bike</a></li>
        <li><a class="transition hover:text-accent" href="<?php echo e(route('home')); ?>#brands">Brands</a></li>
      </ul>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Support</h3>
      <ul class="mt-4 space-y-2.5 text-sm">
        <li><a class="transition hover:text-accent" href="<?php echo e(route('home')); ?>#how-it-works">How it works</a></li>
        <li><a class="transition hover:text-accent" href="<?php echo e(route('home')); ?>#faq">FAQ</a></li>
        <?php if(auth()->guard()->guest()): ?>
          <li><a class="transition hover:text-accent" href="<?php echo e(route('login')); ?>">Log in</a></li>
          <li><a class="transition hover:text-accent" href="<?php echo e(route('register')); ?>">Create account</a></li>
        <?php else: ?>
          <li><a class="transition hover:text-accent" href="<?php echo e(route('dashboard')); ?>">My dashboard</a></li>
        <?php endif; ?>
      </ul>
    </div>

    <div>
      <h3 class="text-sm font-bold uppercase tracking-wider text-white">Contact</h3>
      <ul class="mt-4 space-y-3 text-sm">
        <li class="flex gap-2.5"><?php echo $__env->make('icons.map-pin', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php echo e($c['address']); ?></li>
        <li class="flex gap-2.5"><?php echo $__env->make('icons.phone', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <a href="tel:<?php echo e(preg_replace('/\s+/', '', $c['phone'])); ?>" class="hover:text-accent"><?php echo e($c['phone']); ?></a></li>
        <li class="flex gap-2.5"><?php echo $__env->make('icons.mail', ['class' => 'mt-0.5 h-4 w-4 shrink-0 text-accent'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <a href="mailto:<?php echo e($c['email']); ?>" class="hover:text-accent"><?php echo e($c['email']); ?></a></li>
        <li class="pl-[26px] text-white/50"><?php echo e($c['hours']); ?></li>
      </ul>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs sm:flex-row sm:justify-between">
      <span>&copy; <?php echo e(date('Y')); ?> BikeMate. All rights reserved.</span>
      <span>Prices in Bangladeshi taka (৳)</span>
    </div>
  </div>
</footer>
<?php /**PATH D:\Projects\Bikemates\bikemate\resources\views\partials\footer.blade.php ENDPATH**/ ?>