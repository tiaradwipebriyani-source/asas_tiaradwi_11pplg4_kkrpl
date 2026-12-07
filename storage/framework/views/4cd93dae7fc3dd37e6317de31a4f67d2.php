


<?php $__env->startSection('title', 'Dashboard PPLG'); ?>

<?php $__env->startSection('content'); ?>

<style>
    body {
        background: #d9d9d9;
    }

    .dashboard {
        padding: 30px 7%;
        min-height: 100vh;
    }

    .welcome-title {
        text-align: center;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 25px;
        color: #263b3c;
    }

    .intro-card {
        background: #5ba5a8;
        border-radius: 20px;
        padding: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
    }

    .intro-image {
        width: 40%;
        max-height: 230px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .intro-text {
        flex: 1;
        color: white;
        text-align: left;
    }

    .intro-text h2 {
        font-size: 20px;
        margin-top: 0;
        margin-bottom: 15px;
    }

    .intro-text p {
        font-size: 13px;
        line-height: 1.8;
        text-align: justify;
    }

    .section-title {
        text-align: center;
        font-size: 18px;
        font-weight: 800;
        margin: 35px 0 20px;
        color: #263b3c;
    }

    .facility-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .facility-card {
        background: #a5c6c8;
        border-radius: 15px;
        padding: 18px;
        text-align: left;
    }

    .facility-card img {
        width: 100%;
        height: 160px;
        object-fit: contain;
        border-radius: 10px;
    }

    .facility-card h3 {
        font-size: 14px;
        margin: 15px 0 8px;
    }

    .facility-card p {
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 700px) {
        .intro-card {
            flex-direction: column;
        }

        .intro-image {
            width: 80%;
        }

        .facility-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard">

    <h1 class="welcome-title">
        SELAMAT DATANG DI JURUSAN PPLG
    </h1><br>

    <div class="intro-card">

        <img
            src="<?php echo e(asset('images/ilustrasi-pplg.png')); ?>"
            alt="Ilustrasi PPLG"
            class="intro-image"
        >

        <div class="intro-text">

            <h2>TENTANG JURUSAN PPLG</h2>

            <p>
                Pengembangan Perangkat Lunak dan Gim (PPLG)
                sebelumnya dikenal dengan nama Rekayasa Perangkat
                Lunak (RPL)—adalah kompetensi keahlian di Sekolah
                Menengah Kejuruan (SMK) yang berfokus pada proses
                penciptaan, pengembangan, pengujian, dan pemeliharaan
                perangkat lunak serta aplikasi gim (game).
            </p>

            <p>
                Jurusan ini membekali siswa dengan kemampuan logika
                pemrograman, desain antarmuka pengguna (UI/UX),
                manajemen basis data (<i>database</i>), hingga
                pengembangan aplikasi berbasis web, perangkat
                bergerak (<i>mobile</i>), dan gim interaktif yang
                sesuai dengan kebutuhan industri digital saat ini.
            </p>

        </div>

    </div><br>

    <h2 class="section-title">FASILITAS JURUSAN PPLG</h2><br>

    <div class="facility-container">

        <div class="facility-card">
            <img src="<?php echo e(asset('images/lab-game.png')); ?>" alt="Laboratorium Gim">

            <h3 align="center">LABORATORIUM GAME</h3>

            <p>
                Fasilitas untuk mempelajari dan mengembangkan gim
                serta teknologi interaktif.
            </p>
        </div>

        <div class="facility-card">
            <img src="<?php echo e(asset('images/lab-web.png')); ?>" alt="Laboratorium Web">

            <h3 align="center">LABORATORIUM WEB</h3>

            <p>
                Fasilitas untuk belajar pemrograman dan pengembangan
                aplikasi berbasis web.
            </p>
        </div>

        <div class="facility-card">
            <img src="<?php echo e(asset('images/teachingfactory.png')); ?>" alt="Teaching Factory">

            <h3 align="center">TEACHING FACTORY</h3>

            <p>
                Fasilitas pembelajaran berbasis praktik untuk
                mengenal lingkungan kerja industri.
            </p>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rpspp\Downloads\asas_tiaradwi_11pplg4_kkrpl-main\tiaradwilaravel\resources\views/dashboard.blade.php ENDPATH**/ ?>