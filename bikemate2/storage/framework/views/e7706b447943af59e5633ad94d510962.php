<?php $b = $listing->bike; $img = $b->images->first(); ?>
<a href="<?php echo e(route('bikes.show', $listing)); ?>" class="panel group block overflow-hidden transition-shadow hover:shadow-md">
  <?php if($img): ?>
    <img src="<?php echo e(asset('storage/'.$img->image_path)); ?>" alt="<?php echo e($b->title); ?>" class="h-44 w-full object-cover">
  <?php else: ?>
    <div class="flex h-44 items-center justify-center bg-navy text-5xl font-bold text-white/90" aria-hidden="true"><?php echo e(strtoupper(substr($b->brand, 0, 1).substr($b->model, 0, 1))); ?></div>
  <?php endif; ?>
  <div class="p-4">
    <h3 class="font-bold group-hover:underline"><?php echo e($b->brand); ?> <?php echo e($b->model); ?></h3>
    <p class="mt-1 text-sm text-navy-soft"><?php echo e($b->year); ?> · <?php echo e(number_format($b->mileage)); ?> km · <?php echo e(ucfirst($b->condition)); ?></p>
    <div class="mt-3 flex items-center justify-between border-t border-line pt-3">
      <span class="font-bold"><?php echo e($listing->price_label); ?></span>
      <span class="text-sm text-navy-soft"><?php echo e($b->location); ?></span>
    </div>
  </div>
</a>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/bikes/_card.blade.php ENDPATH**/ ?>