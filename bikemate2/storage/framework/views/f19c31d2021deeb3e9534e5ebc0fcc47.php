<div class="fixed bottom-5 right-5 z-50 flex flex-col items-center gap-3">
  <button type="button" data-to-top aria-label="Back to top"
    class="pointer-events-none grid h-11 w-11 place-items-center rounded-full bg-night text-accent opacity-0 shadow-lg transition hover:bg-black">
    <?php echo $__env->make('icons.arrow-up', ['class' => 'h-5 w-5'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </button>
  <a href="https://wa.me/<?php echo e(config('bikemate.contact.whatsapp')); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
    class="grid h-14 w-14 place-items-center rounded-full bg-[#25d366] text-white shadow-lg transition hover:scale-105">
    <?php echo $__env->make('icons.whatsapp', ['class' => 'h-8 w-8', 'sw' => 1.7], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </a>
</div>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/partials/floating-actions.blade.php ENDPATH**/ ?>