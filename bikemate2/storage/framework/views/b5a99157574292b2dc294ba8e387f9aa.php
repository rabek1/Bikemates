
<?php
  $editing = $listing !== null;
  $bike = $listing?->bike;
  $v = fn ($key, $fallback = '') => old($key, $bike?->{$key} ?? $fallback);
  $type = $editing ? $listing->type : old('type', $type ?? 'sale');
  $max = config('bikemate.max_images', 5);
  $err = fn ($key) => $errors->first($key);
?>
<form method="POST" action="<?php echo e($editing ? route('listings.update', $listing) : route('listings.store')); ?>" enctype="multipart/form-data" class="space-y-8">
  <?php echo csrf_field(); ?>
  <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Listing type</h2>
    <?php if($editing): ?>
      <p class="mt-2 text-sm">This is a <strong><?php echo e($listing->type === 'sale' ? 'bike for sale' : 'bike for rent'); ?></strong> listing. The type cannot be changed after publishing.</p>
    <?php else: ?>
      <select name="type" data-type-select class="field mt-3 max-w-xs">
        <option value="sale" <?php if($type === 'sale'): echo 'selected'; endif; ?>>Sell my bike</option>
        <option value="rent" <?php if($type === 'rent'): echo 'selected'; endif; ?>>Rent out my bike</option>
      </select>
      <?php if($err('type')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('type')); ?></p><?php endif; ?>
    <?php endif; ?>
  </section>

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Bike details</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
      <div><label for="brand" class="label">Brand</label>
        <input id="brand" name="brand" list="brand-list" value="<?php echo e($v('brand')); ?>" required class="field" placeholder="Yamaha">
        <datalist id="brand-list"><?php $__currentLoopData = config('bikemate.brands', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
        <?php if($err('brand')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('brand')); ?></p><?php endif; ?></div>
      <div><label for="model" class="label">Model</label>
        <input id="model" name="model" value="<?php echo e($v('model')); ?>" required class="field" placeholder="R15 V3">
        <?php if($err('model')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('model')); ?></p><?php endif; ?></div>
      <div><label for="year" class="label">Year</label>
        <input id="year" name="year" type="number" value="<?php echo e($v('year')); ?>" required class="field" placeholder="2021">
        <?php if($err('year')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('year')); ?></p><?php endif; ?></div>
      <div><label for="mileage" class="label">Mileage (km)</label>
        <input id="mileage" name="mileage" type="number" min="0" value="<?php echo e($v('mileage')); ?>" required class="field">
        <?php if($err('mileage')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('mileage')); ?></p><?php endif; ?></div>
      <div><label for="engine_cc" class="label">Engine (cc, optional)</label>
        <input id="engine_cc" name="engine_cc" type="number" min="50" value="<?php echo e($v('engine_cc')); ?>" class="field">
        <?php if($err('engine_cc')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('engine_cc')); ?></p><?php endif; ?></div>
      <div><label for="condition" class="label">Condition</label>
        <select id="condition" name="condition" class="field">
          <?php $__currentLoopData = ['new' => 'New', 'excellent' => 'Excellent', 'good' => 'Good', 'fair' => 'Fair']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($k); ?>" <?php if($v('condition', 'good') === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if($err('condition')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('condition')); ?></p><?php endif; ?></div>
      <div><label for="location" class="label">Location</label>
        <input id="location" name="location" value="<?php echo e($v('location')); ?>" required class="field" placeholder="Sylhet">
        <?php if($err('location')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('location')); ?></p><?php endif; ?></div>
      <div><label for="price" class="label"><span data-price-label><?php echo e($type === 'rent' ? 'Daily rental rate (৳ per day)' : 'Asking price (৳)'); ?></span></label>
        <input id="price" name="price" type="number" min="1" step="1" value="<?php echo e(old('price', $listing ? (int) $listing->price : '')); ?>" required class="field">
        <?php if($err('price')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('price')); ?></p><?php endif; ?></div>
    </div>
    <div class="mt-4"><label for="description" class="label">Description (optional)</label>
      <textarea id="description" name="description" rows="4" maxlength="2000" class="field" placeholder="Service history, extras, rental conditions..."><?php echo e(old('description', $listing?->description)); ?></textarea>
      <?php if($err('description')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('description')); ?></p><?php endif; ?></div>
  </section>

  <section class="panel p-6">
    <h2 class="text-lg font-bold">Photos</h2>
    <p class="mt-1 text-sm text-navy-soft">Up to <?php echo e($max); ?> photos, JPG, PNG or WebP, 2 MB each. The first photo is the cover.</p>
    <?php if($editing && $bike->images->isNotEmpty()): ?>
      <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-5">
        <?php $__currentLoopData = $bike->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <label class="block text-xs">
            <img src="<?php echo e(asset('storage/'.$img->image_path)); ?>" alt="" class="h-24 w-full rounded-md object-cover">
            <span class="mt-1 flex items-center gap-1.5"><input type="checkbox" name="remove_images[]" value="<?php echo e($img->id); ?>"> Remove</span>
          </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>
    <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="field mt-4">
    <?php if($err('images') || $err('images.0')): ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($err('images') ?: $err('images.0')); ?></p><?php endif; ?>
  </section>

  <div class="flex flex-wrap gap-3">
    <button class="btn-primary px-6 py-3"><?php echo e($editing ? 'Save changes' : 'Publish listing'); ?></button>
    <a href="<?php echo e(route('dashboard')); ?>" class="btn-outline px-6 py-3">Cancel</a>
  </div>
  <?php if(! $editing && config('bikemate.moderation', true)): ?>
    <p class="text-sm text-navy-soft">New listings are reviewed by an administrator before they appear publicly.</p>
  <?php endif; ?>
</form>
<?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/listings/_form.blade.php ENDPATH**/ ?>