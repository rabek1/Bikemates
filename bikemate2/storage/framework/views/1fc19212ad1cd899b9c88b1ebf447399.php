<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title', 'BikeMate'); ?> | BikeMate</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex min-h-screen flex-col">
  <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php if(session('ok')): ?>
    <div class="border-b border-line bg-mist"><p class="mx-auto max-w-7xl px-4 py-3 text-sm font-semibold" role="status"><?php echo e(session('ok')); ?></p></div>
  <?php endif; ?>
  <?php if(session('err')): ?>
    <div class="border-b border-red-200 bg-red-50"><p class="mx-auto max-w-7xl px-4 py-3 text-sm font-semibold text-red-800" role="alert"><?php echo e(session('err')); ?></p></div>
  <?php endif; ?>

  <main class="flex-1">
    
    <?php if (! empty(trim($__env->yieldContent('full')))): ?>
      <?php echo $__env->yieldContent('full'); ?>
    <?php else: ?>
      <div class="mx-auto w-full max-w-7xl px-4 py-8"><?php echo $__env->yieldContent('content'); ?></div>
    <?php endif; ?>
  </main>

  <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('partials.floating-actions', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/layouts/app.blade.php ENDPATH**/ ?>