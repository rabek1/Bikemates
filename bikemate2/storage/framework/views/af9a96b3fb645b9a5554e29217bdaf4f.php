<?php
  $link = fn ($r, $label) => '<a href="'.route($r).'" class="rounded-md px-3 py-2 transition hover:bg-white/10 '.(request()->routeIs($r) ? 'bg-white/15 font-bold' : 'font-medium').'">'.$label.'</a>';
?>
<style>
  @media (min-width: 768px) {
    [data-nav-menu] {
      display: flex !important;
      flex-direction: row;
      align-items: center;
    }
  }
</style>
<header class="sticky top-0 z-50 border-b border-white/10 text-white shadow-lg shadow-black/20" style="background:rgba(23,23,23,.72);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)">
  <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5">
    <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2 text-xl font-extrabold tracking-tight">
      <span class="grid h-8 w-8 place-items-center rounded-lg bg-accent text-navy-deep"><?php echo $__env->make('icons.bike', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>BikeMate
    </a>
    <button data-nav-toggle class="rounded-md border border-white/30 px-3 py-1.5 text-sm md:hidden" aria-label="Toggle menu">Menu</button>
    <nav data-nav-menu class="absolute left-0 right-0 top-full z-10 hidden flex-col items-start gap-1 bg-night px-4 pb-4 text-sm md:static md:flex md:flex-row md:items-center md:gap-1 md:bg-transparent md:p-0">
      <?php echo $link('home', 'Home'); ?> <?php echo $link('buy', 'Buy Bikes'); ?> <?php echo $link('rent', 'Rent Bikes'); ?> <?php echo $link('sell', 'Sell a Bike'); ?>

      <?php if(auth()->guard()->check()): ?>
        <?php echo $link('dashboard', 'Dashboard'); ?>

        <?php if(auth()->user()->isAdmin()): ?> <?php echo $link('admin', 'Admin'); ?> <?php endif; ?>
        <?php echo $link('profile', 'Profile'); ?>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="md:ml-2"><?php echo csrf_field(); ?>
          <button class="rounded-md border border-white/40 px-3 py-2 font-medium transition hover:bg-white hover:text-night">Log out</button>
        </form>
      <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="rounded-md px-3 py-2 font-medium transition hover:bg-white/10 md:ml-2">Log in</a>
        <a href="<?php echo e(route('register')); ?>" class="btn-accent !py-2">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/partials/navbar.blade.php ENDPATH**/ ?>