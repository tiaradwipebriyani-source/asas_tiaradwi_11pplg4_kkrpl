


<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .dashboard-page {
        min-height: 100vh;
        background: #d9d9d9;
        padding: 30px 7%;
    }

    .intro-card {
        background: #5ba5a8;
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .intro-card img {
        width: 40%;
        max-height: 230px;
        object-fit: contain;
    }

    .intro-text {
        flex: 1;
        text-align: justify;
    }

    .intro-text h2,
    .intro-text h3 {
        text-align: center;
    }

    .intro-text h2 {
        font-size: 22px;
        margin-bottom: 20px;
    }

    .intro-text h3 {
        font-size: 18px;
        margin-bottom: 15px;
    }

    .intro-text p {
        font-size: 14px;
        line-height: 1.8;
        text-align: justify;
        margin-bottom: 15px;
    }

    .facility-title {
        text-align: center;
        font-weight: bold;
        margin: 30px 0;
    }

    .facility-list {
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
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .facility-card h4 {
        font-size: 15px;
        font-weight: bold;
        text-align: center;
        line-height: 1.5;
    }

    .facility-card p {
        font-size: 12px;
        line-height: 1.7;
        text-align: justify;
    }

    @media (max-width: 700px) {
        .intro-card {
            flex-direction: column;
        }

        .intro-card img {
            width: 80%;
        }

        .facility-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-page">

<h2>SELAMAT DATANG DI JURUSAN PPLG</h2> <BR>

    <div class="intro-card">

        <img src="<?php echo e(asset('images/ilustrasi-pplg.png')); ?>"
             alt="Ilustrasi PPLG">

        <div class="intro-text">

            <h3>TENTANG JURUSAN</h3>

            <p>
                Pengembangan Perangkat Lunak dan Gim (PPLG)
                sebelumnya dikenal dengan nama Rekayasa Perangkat Lunak (RPL)—
                adalah kompetensi keahlian di Sekolah Menengah Kejuruan (SMK)
                yang berfokus pada proses penciptaan, pengembangan, pengujian,
                dan pemeliharaan perangkat lunak serta aplikasi gim (game).
            </p>

            <p>
                Jurusan ini membekali siswa dengan kemampuan logika pemrograman,
                desain antarmuka pengguna (UI/UX), manajemen basis data
                (<i>database</i>), hingga pengembangan aplikasi berbasis web,
                perangkat bergerak (<i>mobile</i>), dan gim interaktif yang
                sesuai dengan kebutuhan industri digital saat ini.
            </p>

        </div>
    </div>

    <h3 class="facility-title">
        LABORATORIUM & FASILITAS JURUSAN PPLG
    </h3>

    <div class="facility-list">

        <div class="facility-card">
            <img src="<?php echo e(asset('images/lab-game.png')); ?>" alt="Lab Game">

            <h4>LABORATORIUM PEMROGRAMAN GAME</h4>

            <p>
                Fasilitas untuk belajar membuat dan mengembangkan
                permainan digital.
            </p>
        </div>

        <div class="facility-card">
            <img src="<?php echo e(asset('images/lab-web.png')); ?>" alt="Lab Web">

            <h4>LABORATORIUM PEMROGRAMAN WEB</h4>

            <p>
                Fasilitas untuk belajar membuat website dan
                mengembangkan aplikasi berbasis web.
            </p>
        </div>

        <div class="facility-card">
            <img src="<?php echo e(asset('images/teaching-factory.png')); ?>"
                 alt="Teaching Factory">

            <h4>RUANG TEACHING FACTORY</h4>

            <p>
                Ruang praktik untuk mendukung pembelajaran
                dan pengalaman kerja sesuai dunia industri.
            </p>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\jurusan-tiara\resources\views/dashboard.blade.php ENDPATH**/ ?>