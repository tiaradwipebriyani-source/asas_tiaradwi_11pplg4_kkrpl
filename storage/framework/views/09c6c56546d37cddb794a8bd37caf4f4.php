


<?php $__env->startSection('title', 'Profil Pembuat'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .profil-page {
        min-height: 100vh;
        background: #d9d9d9;
        padding: 40px 7%;
    }

    .profil-card {
        background: #5ba5a8;
        border-radius: 20px;
        padding: 35px;
        display: flex;
        align-items: center;
        gap: 40px;
    }

    .profil-card img {
        width: 220px;
        height: 220px;
        object-fit: cover;
        border-radius: 50%;
    }

    .profil-info {
        flex: 1;
    }

    .profil-info h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .profil-info p {
        font-size: 15px;
        line-height: 1.8;
    }

    .kontak {
        margin-top: 25px;
        background: #a5c6c8;
        padding: 25px;
        border-radius: 15px;
    }

    .kontak h3 {
        text-align: center;
        margin-bottom: 20px;
    }

    .kontak p {
        font-size: 14px;
        margin-bottom: 10px;
    }

    .ucapan {
        margin-top: 25px;
        background: #a5c6c8;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        line-height: 1.8;
    }

    @media (max-width: 700px) {
        .profil-card {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="profil-page">

    <div class="profil-card">

        <img src="<?php echo e(asset('images/profil-pembuat.png')); ?>"
             alt="Foto Profil Pembuat">

        <div class="profil-info">

            <h2>PROFIL PEMBUAT</h2>

            <p><strong>Nama:</strong> Tiara Dwi Pebriyani</p>
            <p><strong>Kelas:</strong> 11</p>
            <p><strong>Jurusan:</strong> Pengembangan Perangkat Lunak dan Gim (PPLG)</p>
            <p><strong>Sekolah:</strong> SMKN 4 Tasikmalaya</p>

        </div>

    </div>

    <div class="kontak">

        <h3>INFORMASI KONTAK</h3>

        <p><strong>Telepon:</strong>087716926277</p>
        <p><strong>Email:</strong>tiaradwipebriyani@gmail.com</p>
        <p><strong>Instagram:</strong>@tirdppp</p>

    </div>

    <div class="ucapan">

        <h3>TERIMA KASIH</h3>

        <p>
            Terima kasih telah mengunjungi website jurusan PPLG.
            Semoga website ini dapat memberikan informasi dan
            menambah wawasan mengenai jurusan PPLG.
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\jurusan-tiara\resources\views/profil.blade.php ENDPATH**/ ?>