
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Jurusan PPLG'); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', Arial, sans-serif;
            background: #d9d9d9;
        }

        .navbar {
            height: 65px;
            background: #559da1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: black;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
            margin-right: 40px;
        }

        .nav-menu a,
        .logout-button {
            color: black;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            padding-bottom: 5px;
            font-family: inherit;
        }

        .nav-menu a.active {
            border-bottom: 2px solid black;
        }

        .logout-form {
            display: inline;
            margin: 0;
        }

        .logout-button {
            border: none;
            background: transparent;
            cursor: pointer;
        }

        .logout-button:hover {
            border-bottom: 2px solid black;
        }

        .footer {
            height: 55px;
            background: #559da1;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 0 12px;
            }

            .nav-menu {
                gap: 12px;
                margin-right: 0;
            }

            .nav-menu a,
            .logout-button {
                font-size: 10px;
            }

            .logo {
                width: 40px;
                height: 40px;
            }

            .brand {
                gap: 6px;
            }

            .brand-name {
                font-size: 10px;
                letter-spacing: 0;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="brand">
            <img src="<?php echo e(asset('images/logo-smkn4.png')); ?>"
                 alt="Logo SMKN 4 Tasikmalaya"
                 class="logo">

            <span class="brand-name">SMKN 4 TASIKMALAYA</span>
        </div>

        <div class="nav-menu">

            <a href="<?php echo e(route('password.edit')); ?>"
               class="<?php echo e(request()->routeIs('password.edit') ? 'active' : ''); ?>">
                EDIT PASSWORD
            </a>

            <a href="<?php echo e(route('dashboard')); ?>"
               class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                DASHBOARD
            </a>

            <a href="<?php echo e(route('guru.index')); ?>"
               class="<?php echo e(request()->routeIs('guru.*') ? 'active' : ''); ?>">
                DATA GURU
            </a>

            <a href="<?php echo e(route('profil')); ?>"
               class="<?php echo e(request()->routeIs('profil') ? 'active' : ''); ?>">
                PROFIL
            </a>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-button">
                    LOGOUT
                </button>
            </form>

        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    <div class="footer"></div>
</body>
</html>
<?php /**PATH C:\Users\rpspp\Downloads\asas_tiaradwi_11pplg4_kkrpl-main\tiaradwilaravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>