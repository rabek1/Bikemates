
<form method="POST" action="<?php echo e($action); ?>" class="inline" <?php if(!empty($confirm)): ?> onsubmit="return confirm('<?php echo e($confirm); ?>')" <?php endif; ?>>
  <?php echo csrf_field(); ?>
  <?php echo method_field($method ?? 'PATCH'); ?>
  <button class="<?php echo e($class ?? 'btn-outline'); ?> !px-3 !py-1.5 text-xs"><?php echo e($label); ?></button>
</form>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/partials/action.blade.php ENDPATH**/ ?>