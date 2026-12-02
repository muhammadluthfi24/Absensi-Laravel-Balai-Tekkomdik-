<?php
  use Illuminate\Support\Carbon;
  $selectedDate = Carbon::parse($date ?? ($week ?? $month))->settings(['formatFunction' => 'translatedFormat']);
  $showUserDetail = !$month || $week || $date; // is week or day filter
  $isPerDayFilter = isset($date);
  $datesWithoutWeekend = '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=0.1">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Absensi | <?php echo e($date ?? ($week ?? $month)); ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }

    #table {
      border-collapse: collapse;
      width: 100%;
    }

    #table th,
    #table td {
      border: 1px solid #aaa;
      padding: 8px;
    }

    #table th {
      background-color: #f2f2f2;
    }

    #table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    #table tr:hover {
      background-color: #f5f5f5;
    }
  </style>
</head>

<body>
  <h1 class="">
    Data Absensi
  </h1>

  <div style="display: table; width: 100%; margin-bottom: 20px">
    <div style="display: table-cell;">
      <table>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($division): ?>
          <tr>
            <td>Divisi</td>
            <td>:</td>
            <td><?php echo e($division ? App\Models\Division::find($division)->name : '-'); ?></td>
          </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jobTitle): ?>
          <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td><?php echo e($jobTitle ? App\Models\JobTitle::find($jobTitle)->name : '-'); ?></td>
          </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </table>
    </div>
    <div style="display: table-cell; text-align: right;">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($month): ?>
        Bulan: <?php echo e($selectedDate->format('F Y')); ?>

      <?php elseif($week): ?>
        Tanggal: <?php echo e($start->format('l, d/m/Y')); ?> - <?php echo e($end->format('l, d/m/Y')); ?>

      <?php elseif($date): ?>
        Tanggal: <?php echo e($selectedDate->format('d/m/Y')); ?>

      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
  </div>

  <table id="table">
    <thead>
      <tr>
        <th scope="col" style="padding: 0px">
          No.
        </th>
        <th scope="col">
          <?php echo e($showUserDetail ? __('Name') : __('Name') . '/' . __('Date')); ?>

        </th>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showUserDetail): ?>
          <th scope="col">
            <?php echo e(__('NIP')); ?>

          </th>
          <th scope="col">
            <?php echo e(__('Division')); ?>

          </th>
          <th scope="col">
            <?php echo e(__('Job Title')); ?>

          </th>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPerDayFilter): ?>
            <th scope="col">
              <?php echo e(__('Shift')); ?>

            </th>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <th scope="col" style="padding: 0px 2px; font-size: 14px">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPerDayFilter): ?>
              Status
            <?php elseif(!$month): ?>
              <?php echo e($date->format('d/m')); ?>

            <?php else: ?>
              <?php echo e($date->format('d')); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </th>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isPerDayFilter): ?>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['H', 'T', 'I', 'S', 'TT', 'A']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $_st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <th scope="col">
              <?php echo e($_st); ?>

            </th>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
          $attendances = $employee->attendances;
          $attendance = $employee->attendances->isEmpty() ? null : $employee->attendances->first();
        ?>
        <tr style="font-size: 12px">
          <td style="text-align: center; vertical-align: middle; padding: 0px">
            <?php echo e($loop->iteration); ?>

          </td>
          <td>
            <?php echo e($employee->name); ?>

          </td>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showUserDetail): ?>
            <td>
              <?php echo e($employee->nip); ?>

            </td>
            <td>
              <?php echo e($employee->division?->name ?? '-'); ?>

            </td>
            <td>
              <?php echo e($employee->jobTitle?->name ?? '-'); ?>

            </td>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPerDayFilter): ?>
              <td>
                <?php echo e($attendance['shift'] ?? '-'); ?>

              </td>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          <?php
            $presentCount = 0;
            $lateCount = 0;
            $excusedCount = 0;
            $sickCount = 0;
            $absentCount = 0;
            $incompleteCount = 0;
          ?>
          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $isWeekend = $date->isWeekend();
              $status = ($attendances->firstWhere(fn($v, $k) => $v['date'] === $date->format('Y-m-d')) ?? [
                  'status' => $isWeekend || !$date->isPast() ? '-' : 'absent',
              ])['status'];
              switch ($status) {
                  case 'present':
                      $shortStatus = 'H';
                      $presentCount++;
                      break;
                  case 'late':
                      $shortStatus = 'T';
                      $lateCount++;
                      break;
                  case 'excused':
                      $shortStatus = 'I';
                      $excusedCount++;
                      break;
                  case 'sick':
                      $shortStatus = 'S';
                      $sickCount++;
                      break;
                  case 'incomplete':
                      $shortStatus = 'TT';
                      $incompleteCount++;
                      break;
                  case 'absent':
                      $shortStatus = 'A';
                      $absentCount++;
                      break;
                  default:
                      $shortStatus = '-';
                      break;
              }
            ?>
            <td style="padding: 0px; text-align: center;">
              <?php echo e($isPerDayFilter && $status != '-' ? __("status_{$status}") : $shortStatus); ?>

            </td>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isPerDayFilter): ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [$presentCount, $lateCount, $excusedCount, $sickCount, $incompleteCount, $absentCount]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusCount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <td style=" text-align: center;">
                <?php echo e($statusCount); ?>

              </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody>
  </table>
  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($employees->isEmpty()): ?>
    <div style="text-align: center; margin-top: 20px">
      Tidak ada data
    </div>
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>

</html>
<?php /**PATH C:\laragon\www\absensi-karyawan-gps-barcode\resources\views/admin/attendances/report.blade.php ENDPATH**/ ?>