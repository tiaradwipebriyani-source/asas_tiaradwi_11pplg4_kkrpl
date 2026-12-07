
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #d9d9d9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .login-container {
            width: 950px;
            min-height: 530px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .login-image {
            width: 50%;
            background: #5ba5a8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-image img {
            width: 100%;
            max-height: 420px;
            object-fit: contain;
        }

        .login-form {
            width: 50%;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            color: #397f82;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 35px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #444;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 22px;
            outline: none;
        }

        input:focus {
            border-color: #5ba5a8;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #5ba5a8;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #438d90;
        }

        .error {
            color: #d33;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            margin-top: 35px;
        }

        @media (max-width: 700px) {
            .login-container {
                flex-direction: column;
            }

            .login-image,
            .login-form {
                width: 100%;
            }

            .login-image {
                min-height: 220px;
            }

            .login-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">

        <div class="login-image">
            <img src="<?php echo e(asset('images/ilustrasi-pplg.png')); ?>"
                 alt="Ilustrasi Jurusan PPLG">
        </div>

        <div class="login-form">
            <h1>LOGIN ADMIN</h1>
            <p class="subtitle">Selamat datang di Website PPLG</p>

            <?php if($errors->any()): ?>
                <div class="error">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.process')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <label>Email</label>
                <input type="email" name="email"
                       placeholder="Masukkan email admin"
                       value="<?php echo e(old('email')); ?>" required>

                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Masukkan password" required>

                <button type="submit">MASUK</button>
            </form>

            <div class="footer">
                © 2026 Jurusan PPLG
            </div>
        </div>

    </div>
</body>
</html>
<?php /**PATH C:\Users\rpspp\Downloads\asas_tiaradwi_11pplg4_kkrpl-main\tiaradwilaravel\resources\views/login.blade.php ENDPATH**/ ?>