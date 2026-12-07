


<?php $__env->startSection('title', 'Profil'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .profil-page {
        background: #d9d9d9;
        padding: 35px 7%;
        min-height: 100vh;
        color: #263b3c;
    }

    .profil-title {
        text-align: center;
        font-weight: bold;
        font-size: 22px;
        margin-bottom: 30px;
    }

    .profil-pembuat {
        background: #5ba5a8;
        padding: 30px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 25px;
    }

    .foto-pembuat {
        display: block;
        width: 220px;
        min-width: 220px;
        height: 240px;
        object-fit: cover;
        object-position: center;
        border-radius: 15px;
    }

    .biodata-pembuat {
        flex: 1;
        color: white;
    }

    .biodata-pembuat h3 {
        font-size: 21px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .biodata-pembuat p {
        font-size: 14px;
        margin-bottom: 12px;
    }

    .info-kontak {
        background: #a5c6c8;
        padding: 25px 30px;
        border-radius: 20px;
        margin-bottom: 25px;
    }

    .info-kontak h3 {
        font-size: 19px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .kontak-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .kontak-item strong {
        min-width: 100px;
    }

    .terima-kasih {
        background: #5ba5a8;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        color: white;
    }

    .terima-kasih h2 {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 12px;
    }

    .terima-kasih p {
        font-size: 14px;
        line-height: 1.8;
    }

    @media (max-width: 650px) {
        .profil-pembuat {
            flex-direction: column;
            align-items: center;
        }

        .foto-pembuat {
            width: 180px;
            min-width: 180px;
            height: 200px;
        }

        .biodata-pembuat {
            width: 100%;
        }

        .kontak-item {
            flex-wrap: wrap;
        }
    }
</style>

<div class="profil-page">

    <h2 class="profil-title">PROFILE PEMBUAT WEBSITE</h2>

    <!-- PROFILE PEMBUAT -->
    <div class="profil-pembuat">

        <img
            src="<?php echo e(url('/images/profil-pembuat.png')); ?>?v=<?php echo e(filemtime(public_path('images/profil-pembuat.png'))); ?>"
            alt="Foto Tiara Dwi Pebriyani"
            class="foto-pembuat"
        >

        <div class="biodata-pembuat">

            <h3>TIARA DWI PEBRIYANI</h3>

            <p><strong>Kelas:</strong> XI PPLG 4</p>

            <p><strong>Jurusan:</strong> Pengembangan Perangkat Lunak dan Gim (PPLG)</p>

            <p><strong>NIS:</strong>252610321</p>

        </div>

    </div>

    <!-- INFO KONTAK -->
    <div class="info-kontak">

        <h3>INFO KONTAK</h3>

        <div class="kontak-item">
            <strong>WhatsApp</strong>
            <span>:087716926277</span>
        </div>

        <div class="kontak-item">
            <strong>Instagram</strong>
            <span>: tirdppp</span>
        </div>

        <div class="kontak-item">
            <strong>Email</strong>
            <span>: tiaradwipebriyani@gmail.com</span>
        </div>

    </div>

    <!-- TERIMA KASIH -->
    <div class="terima-kasih">

        <h2>TERIMA KASIH</h2>

        <p>
            Terima kasih telah mengunjungi website Profil dan
            Informasi Jurusan Pengembangan Perangkat Lunak dan Gim
            (PPLG) SMKN 4 Tasikmalaya.
        </p>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rpspp\Downloads\asas_tiaradwi_11pplg4_kkrpl-main\tiaradwilaravel\resources\views/profil.blade.php ENDPATH**/ ?>