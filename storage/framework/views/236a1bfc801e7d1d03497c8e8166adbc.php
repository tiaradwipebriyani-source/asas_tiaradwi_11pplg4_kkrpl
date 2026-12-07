


<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>

<style>
    body { background: #d9d9d9; }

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

    .btn-tambah {
        display: block;
        width: fit-content;
        margin: 0 auto 18px;
        background: #367f83;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .success-message {
        max-width: 850px;
        margin: 0 auto 15px;
        padding: 12px 15px;
        background: #d1f0d5;
        color: #246b35;
        border-radius: 7px;
        font-size: 12px;
    }

    .guru-table-card {
        background: #5ba5a8;
        border-radius: 22px;
        padding: 25px;
        max-width: 950px;
        margin: auto;
    }

    .guru-table-wrapper {
        background: white;
        overflow-x: auto;
        border-radius: 12px;
    }

    .guru-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        background: #f8ffff;
    }

    .guru-table th {
        background: #367f83;
        color: white;
        font-weight: bold;
        padding: 13px 9px;
    }

    .guru-table td {
        background: #f0fafa;
        color: #263b3c;
        padding: 12px 9px;
    }

    .guru-table tbody tr:nth-child(even) td {
        background: #dceeee;
    }

    .guru-table tbody tr:hover td {
        background: #c4e2e3;
    }

    .btn-edit {
        display: inline-block;
        background: #a5c6c8;
        color: #263b3c;
        padding: 7px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 10px;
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
        background-color: #a5c6c8;
        background-image: repeating-linear-gradient(
            to top,
            transparent 0,
            transparent 34px,
            rgba(255, 255, 255, 0.8) 34px,
            rgba(255, 255, 255, 0.8) 35px
        );
        border-radius: 12px;
        max-width: 650px;
        margin: auto;
        padding: 20px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 15px;
        min-height: 190px;
        position: relative;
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
        width: fit-content;
        margin: 15px auto 0;
        background: #a5c6c8;
        color: #111;
        border-radius: 5px;
        padding: 9px 25px;
        font-weight: bold;
        text-decoration: none;
    }
</style>

<div class="guru-page">

    <h5 class="guru-title">DATA GURU</h5>

    <?php if(session('success')): ?>
        <div class="success-message">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('guru.create')); ?>" class="btn-tambah">
        + TAMBAH DATA GURU
    </a>

    <div class="guru-table-card">
        <div class="guru-table-wrapper">

            <table class="guru-table">
                <thead>
                    <tr>
                        <th>ID Guru</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($item->id_guru); ?></td>
                            <td><?php echo e($item->nip); ?></td>
                            <td><?php echo e($item->nama_guru); ?></td>
                            <td><?php echo e($item->mapel->nama_mapel ?? $item->id_mapel); ?></td>
                            <td><?php echo e($item->jenis_kelamin); ?></td>
                            <td><?php echo e($item->alamat); ?></td>
                            <td>
                                <a href="<?php echo e(route('guru.edit', $item->id_guru)); ?>"
                                   class="btn-edit">
                                    EDIT
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7">Belum ada data guru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

    <div class="diagram-title">DIAGRAM KEHADIRAN</div>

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

                <div class="chart-name"><?php echo e($item->nama_guru); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Belum ada data kehadiran.</p>
        <?php endif; ?>

    </div>

    <a href="<?php echo e(route('profil')); ?>" class="guru-next">
        LANJUT
    </a>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rpspp\Downloads\asas_tiaradwi_11pplg4_kkrpl-main\tiaradwilaravel\resources\views/guru/index.blade.php ENDPATH**/ ?>