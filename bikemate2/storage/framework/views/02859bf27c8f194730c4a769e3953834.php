<?php $__env->startSection('title', 'Log in'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel mx-auto max-w-md p-8">
  <h1 class="text-2xl font-bold">Log in</h1>
  <p class="mt-1 text-sm text-navy-soft">Welcome back to BikeMate.</p>
  <form method="POST" action="<?php echo e(route('login')); ?>" class="mt-6 space-y-4"><?php echo csrf_field(); ?>
    <div><label for="email" class="label">Email</label>
      <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus class="field">
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div><label for="password" class="label">Password</label>
      <input id="password" name="password" type="password" required class="field"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded border-line"> Keep me logged in</label>
    <button class="btn-primary w-full">Log in</button>
  </form>
  <p class="mt-6 text-center text-sm">New here? <a href="<?php echo e(route('register')); ?>" class="font-semibold underline">Create an account</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/auth/login.blade.php ENDPATH**/ ?>