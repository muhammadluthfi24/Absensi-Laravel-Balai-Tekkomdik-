<table>
  <thead>
    <tr>
      <th>#</th>
      <th>NIP</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Gender</th>
      <th>Birth Date</th>
      <th>Birth Place</th>
      <th>Address</th>
      <th>City</th>
      <th>Education</th>
      <th>Division</th>
      <th>Job Title</th>
      <th>Created At</th>
      <th>Updated At</th>
      <th>Password</th>
      <th>ID</th>
    </tr>
  </thead>
  <tbody>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php echo e($loop->iteration); ?></td>
        <td data-type="s"><?php echo e($user->nip); ?></td>
        <td><?php echo e($user->name); ?></td>
        <td><?php echo e($user->email); ?></td>
        <td data-type="s"><?php echo e($user->phone); ?></td>
        <td><?php echo e($user->gender); ?></td>
        <td><?php echo e($user->birth_date?->format('Y-m-d')); ?></td>
        <td><?php echo e($user->birth_place); ?></td>
        <td><?php echo e($user->address); ?></td>
        <td><?php echo e($user->city); ?></td>
        <td><?php echo e($user->education?->name); ?></td>
        <td><?php echo e($user->division?->name); ?></td>
        <td><?php echo e($user->jobTitle?->name); ?></td>
        <td><?php echo e($user->created_at); ?></td>
        <td><?php echo e($user->updated_at); ?></td>
        <td><?php echo e($user->raw_password); ?></td>
        <td><?php echo e($user->id); ?></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </tbody>
</table>
<?php /**PATH C:\laragon\www\absensi-karyawan-gps-barcode\resources\views/admin/import-export/export-users.blade.php ENDPATH**/ ?>