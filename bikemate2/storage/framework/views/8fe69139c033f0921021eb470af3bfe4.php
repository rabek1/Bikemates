<?php $__env->startSection('title', 'Sign up'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel mx-auto max-w-md p-8">
  <h1 class="text-2xl font-bold">Create your account</h1>
  <p class="mt-1 text-sm text-navy-soft">Buy, sell and rent with one account.</p>
  <form method="POST" action="<?php echo e(route('register')); ?>" class="mt-6 space-y-4"><?php echo csrf_field(); ?>
    <?php $__currentLoopData = [['name','Full name','text'],['email','Email','email'],['phone','Mobile number (optional)','tel'],['password','Password (min 8 characters)','password'],['password_confirmation','Confirm password','password']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div><label for="<?php echo e($n); ?>" class="label"><?php echo e($l); ?></label>
        <input id="<?php echo e($n); ?>" name="<?php echo e($n); ?>" type="<?php echo e($t); ?>" <?php if($t!=='password'): ?> value="<?php echo e(old($n)); ?>" <?php endif; ?> <?php if($n!=='phone'): ?> required <?php endif; ?> class="field">
        <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <button class="btn-primary w-full">Sign up</button>
  </form>
  <p class="mt-6 text-center text-sm">Already registered? <a href="<?php echo e(route('login')); ?>" class="font-semibold underline">Log in</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/auth/register.blade.php ENDPATH**/ ?>