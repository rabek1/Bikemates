<?php $__env->startSection('title', 'Manage users'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="text-3xl font-extrabold">Admin panel</h1>
<p class="mt-1 mb-6 text-sm text-navy-soft">Suspend or reactivate accounts. Suspended users are signed out immediately.</p>
<?php echo $__env->make('admin._nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<form method="GET" class="mb-4 flex max-w-md gap-2">
  <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Search name or email" class="field" aria-label="Search users">
  <button class="btn-primary">Search</button>
</form>

<section class="panel overflow-hidden">
  <div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Name</th><th class="th">Contact</th><th class="th">Role</th><th class="th">Bikes</th><th class="th">Status</th><th class="th">Action</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($i % 2 ? 'bg-mist' : 'bg-white'); ?>">
          <td class="td font-semibold"><?php echo e($u->name); ?></td>
          <td class="td"><?php echo e($u->email); ?><span class="block text-xs text-navy-soft"><?php echo e($u->phone); ?></span></td>
          <td class="td"><?php echo e(ucfirst($u->role)); ?></td>
          <td class="td"><?php echo e($u->bikes_count); ?></td>
          <td class="td"><?php echo $__env->make('partials.status', ['status' => $u->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
          <td class="td">
            <?php if(! $u->is(auth()->user())): ?>
              <?php echo $__env->make('partials.action', [
                'action' => route('admin.users.toggle', $u),
                'label' => $u->isActive() ? 'Suspend' : 'Reactivate',
                'confirm' => $u->isActive() ? 'Suspend this account?' : 'Reactivate this account?',
              ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
              <span class="text-xs text-navy-soft">You</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="td text-navy-soft">No users found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table></div>
</section>
<?php echo e($users->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rabek\Downloads\Bikemates\bikemate2\resources\views/admin/users.blade.php ENDPATH**/ ?>