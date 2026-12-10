<?php
  $badge = [
    'pending' => 'bg-accent/20 text-navy-deep', 'open' => 'bg-accent/20 text-navy-deep',
    'active' => 'bg-emerald-100 text-emerald-800', 'confirmed' => 'bg-emerald-100 text-emerald-800', 'resolved' => 'bg-emerald-100 text-emerald-800',
    'rejected' => 'bg-red-100 text-red-800', 'cancelled' => 'bg-red-100 text-red-800', 'suspended' => 'bg-red-100 text-red-800',
    'sold' => 'bg-mist text-navy-soft', 'dismissed' => 'bg-mist text-navy-soft',
  ];
?>
<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-bold <?php echo e($badge[$status] ?? 'bg-mist text-navy-soft'); ?>"><?php echo e(ucfirst($status)); ?></span>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/partials/status.blade.php ENDPATH**/ ?>