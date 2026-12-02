<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Date</th>
      <th>Name</th>
      <th>NIP</th>
      <th>Time In</th>
      <th>Time Out</th>
      <th>Shift</th>
      <th>Barcode Id</th>
      <th>Coordinates</th>
      <th>Status</th>
      <th>Note</th>
      <th>Attachment</th>
      <th>Created At</th>
      <th>Updated At</th>

      <th>User Id</th>
      <th>Shift Id</th>
      <th>Raw Status</th>
    </tr>
  </thead>
  <tbody>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php echo e($loop->iteration); ?></td>
        <td><?php echo e($attendance->date?->format('Y-m-d')); ?></td>
        <td><?php echo e($attendance->user?->name); ?></td>
        <td data-type="s"><?php echo e($attendance->user?->nip); ?></td>
        <td><?php echo e($attendance->time_in?->format('H:i:s')); ?></td>
        <td><?php echo e($attendance->time_out?->format('H:i:s')); ?></td>
        <td><?php echo e($attendance->shift?->name); ?></td>
        <td><?php echo e($attendance->barcode_id); ?></td>
        <td data-type="s">
          <?php echo e($attendance->lat_lng ? $attendance->latitude . ',' . $attendance->longitude : null); ?>

        </td>
        <td><?php echo e(__("status_" . $attendance->status)); ?></td>
        <td><?php echo e($attendance->note); ?></td>
        <td><?php echo e($attendance->attachment); ?></td>
        <td><?php echo e($attendance->created_at); ?></td>
        <td><?php echo e($attendance->updated_at); ?></td>

        <td><?php echo e($attendance->user_id); ?></td>
        <td><?php echo e($attendance->shift_id); ?></td>
        <td><?php echo e($attendance->status); ?></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </tbody>
</table>
<?php /**PATH C:\laragon\www\absensi-karyawan-gps-barcode\resources\views/admin/import-export/export-attendances.blade.php ENDPATH**/ ?>