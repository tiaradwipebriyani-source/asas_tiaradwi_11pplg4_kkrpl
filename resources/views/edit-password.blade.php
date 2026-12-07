
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Password - PPLG</title>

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

        .password-container {
            width: 500px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        h1 {
            color: #397f82;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #444;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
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
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #438d90;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #397f82;
            text-decoration: none;
        }

        .error {
            color: #d33;
            margin-bottom: 15px;
        }

        .success {
            color: #218838;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="password-container">
        <h1>EDIT PASSWORD</h1>
        <p class="subtitle">Ubah password akun Admin</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label>Password Lama</label>
            <input type="password" name="password_lama"
                   placeholder="Masukkan password lama" required>

            <label>Password Baru</label>
            <input type="password" name="password_baru"
                   placeholder="Masukkan password baru" required>

            <label>Konfirmasi Password Baru</label>
            <input type="password" name="password_baru_confirmation"
                   placeholder="Ulangi password baru" required>

            <button type="submit">SIMPAN PASSWORD</button>
        </form>

        <a href="{{ route('dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
