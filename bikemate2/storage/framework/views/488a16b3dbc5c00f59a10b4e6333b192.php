<?php if($paginator->hasPages()): ?>
<nav class="mt-8 flex flex-wrap items-center justify-center gap-1.5 text-sm" aria-label="Pagination">
  <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(is_string($element)): ?> <span class="px-2"><?php echo e($element); ?></span> <?php endif; ?>
    <?php if(is_array($element)): ?>
      <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($url); ?>" class="rounded border px-3.5 py-2 <?php echo e($page == $paginator->currentPage() ? 'border-navy bg-navy text-white font-semibold' : 'border-line bg-white hover:bg-mist'); ?>"><?php echo e($page); ?></a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php endif; ?>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/pagination.blade.php ENDPATH**/ ?>