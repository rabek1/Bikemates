<?php $__env->startSection('title', 'My profile'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel mx-auto max-w-xl p-8">
  <h1 class="text-2xl font-bold">My profile</h1>
  <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="mt-6 space-y-4"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <?php $__currentLoopData = [['name','Full name','text'],['email','Email','email'],['phone','Mobile number','tel'],['password','New password (leave blank to keep)','password'],['password_confirmation','Confirm new password','password']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div><label for="<?php echo e($n); ?>" class="label"><?php echo e($l); ?></label>
        <input id="<?php echo e($n); ?>" name="<?php echo e($n); ?>" type="<?php echo e($t); ?>" <?php if($t!=='password'): ?> value="<?php echo e(old($n, auth()->user()->$n)); ?>" <?php endif; ?> class="field">
        <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <button class="btn-primary">Save changes</button>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/profile.blade.php ENDPATH**/ ?>