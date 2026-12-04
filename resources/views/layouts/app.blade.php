<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jurusan PPLG')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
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

        .logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
            margin-right: 40px;
        }

        .nav-menu a {
            color: black;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            padding-bottom: 5px;
        }

        .nav-menu a.active {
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

            .nav-menu a {
                font-size: 10px;
            }

            .logo {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div>
            <img src="{{ asset('images/logo-smkn4.png') }}"
                 alt="Logo SMKN 4 Tasikmalaya"
                 class="logo">
        </div>

        <div class="nav-menu">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                DASHBOARD
            </a>

            <a href="{{ route('guru.index') }}"
               class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                DATA GURU
            </a>

            <a href="{{ route('profil') }}"
               class="{{ request()->routeIs('profil') ? 'active' : '' }}">
                PROFIL
            </a>
        </div>
    </nav>

    @yield('content')

    <div class="footer"></div>

</body>
</html>
