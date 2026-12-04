

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<style>
    body {
        background: #d9d9d9;
    }

    .guru-page {
        min-height: 100vh;
        background: #d9d9d9;
        padding: 25px 20px 60px;
    }

    .guru-title {
        text-align: center;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .guru-table-card {
        background: #5ba5a8;
        border-radius: 22px;
        padding: 25px;
        max-width: 850px;
        margin: auto;
    }

    .guru-table-wrapper {
        background: white;
        overflow-x: auto;
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        background: white;
    }

    .guru-table th,
    .guru-table td {
        border: 1px solid #ddd;
        padding: 9px 7px;
        text-align: center;
    }

    .guru-table th {
        background: #f2f2f2;
        font-weight: bold;
    }

    .diagram-title {
        background: #5ba5a8;
        color: white;
        border-radius: 25px;
        padding: 12px 28px;
        width: fit-content;
        margin: 20px auto;
        font-weight: bold;
        font-size: 13px;
    }

    .chart-card {
        background: #a5c6c8;
        border-radius: 12px;
        max-width: 650px;
        margin: auto;
        padding: 20px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 15px;
        min-height: 190px;
    }

    .chart-item {
        flex: 1;
        text-align: center;
        font-size: 10px;
    }

    .chart-value {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .chart-bar {
        background: linear-gradient(#75baff, #1765dc);
        border-radius: 8px 8px 0 0;
        width: 100%;
        max-width: 55px;
        margin: auto;
    }

    .chart-name {
        margin-top: 7px;
        font-size: 9px;
        overflow-wrap: anywhere;
    }

    .guru-next {
        display: block;
        margin: 15px auto 0;
        background: #a5c6c8;
        color: #111;
        border: none;
        border-radius: 5px;
        padding: 9px 25px;
        font-weight: bold;
    }
</style>

<div class="guru-page">

    <h5 class="guru-title">DATA DATA GURU</h5>

    <div class="guru-table-card">
        <div class="guru-table-wrapper">
            <table class="guru-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($item->nip); ?></td>
                            <td><?php echo e($item->nama_guru); ?></td>
                            <td><?php echo e($item->mapel->nama_mapel ?? $item->id_mapel); ?></td>
                            <td><?php echo e($item->jenis_kelamin); ?></td>
                            <td><?php echo e($item->alamat); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="diagram-title">
        DIAGRAM KEHADIRAN
    </div>

    <div class="chart-card">
        <?php
            $nilai = [23, 21, 22, 20, 22];
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $guru->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="chart-item">
                <div class="chart-value"><?php echo e($nilai[$index]); ?></div>

                <div class="chart-bar"
                     style="height: <?php echo e($nilai[$index] * 4); ?>px;">
                </div>

                <div class="chart-name">
                    <?php echo e($item->nama_guru); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Belum ada data kehadiran.</p>
        <?php endif; ?>
    </div>

    <button class="guru-next" type="button">
        LANJUT
    </button>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\jurusan-tiara\resources\views/guru/index.blade.php ENDPATH**/ ?>