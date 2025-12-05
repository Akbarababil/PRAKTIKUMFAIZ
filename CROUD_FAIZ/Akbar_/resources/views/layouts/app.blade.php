<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faiz Web - @yield('title')</title>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #f9fafb;
        }

        /* NAVBAR GLASS EFFECT */
        nav {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 40px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 5px 25px rgba(0,0,0,0.5);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid cyan;
            box-shadow: 0 0 15px cyan;
            object-fit: cover;
        }

        .logo span {
            font-weight: 600;
            font-size: 20px;
            color: #22d3ee;
            letter-spacing: .5px;
        }

        .menu {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .menu a,
        .menu form button {
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 6px 12px;
            border-radius: 10px;
            transition: 0.3s;
            background: none;
            border: none;
            cursor: pointer;
            color: #e5e7eb;
        }

        .menu a:hover,
        .menu form button:hover {
            background: rgba(34, 211, 238, 0.2);
            color: #67e8f9;
            box-shadow: 0 0 10px #22d3ee;
        }

        .logout-btn {
            border: 1px solid #22d3ee !important;
            padding: 6px 16px !important;
            border-radius: 12px !important;
        }

        /* HAMBURGER */
        .hamburger {
            display: none;
            font-size: 26px;
            background: none;
            border: none;
            cursor: pointer;
            color: #67e8f9;
        }

        .mobile-menu {
            display: none;
            flex-direction: column;
            gap: 15px;
            padding: 20px;
            background: rgba(15,23,42,0.9);
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        @media (max-width: 640px) {
            .menu { display: none; }
            .hamburger { display: block; }
            .mobile-menu { display: flex; }
        }

        /* CONTENT */
        .container {
            text-align: center;
            margin-top: 60px;
        }

        .logo-main {
            width: 120px;
            border-radius: 50%;
            border: 3px solid cyan;
            box-shadow: 0 0 20px cyan;
        }

        h1 {
            color: #22d3ee;
            margin: 14px 0;
            font-weight: 600;
        }

        p {
            font-size: 16px;
            color: #cbd5e1;
        }

        .id-card {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            width: 330px;
            margin: 50px auto;
            padding: 20px;
            text-align: left;
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
            font-size: 15px;
            color: #e2e8f0;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .id-card h3 {
            text-align: center;
            color: #22d3ee;
            margin-bottom: 16px;
        }

        .id-card strong { color: #67e8f9; }
        .id-card p { margin: 6px 0; }
    </style>
</head>
<body>

    <!-- NAVIGATION -->
    <nav x-data="{ open: false }">
        <div class="logo">
            <img src="{{ asset('images/pp.jpg') }}" alt="Logo Profile">
            <span>Faiz 🕶️</span>
        </div>

        <div class="menu">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('post.index') }}">Post</a>
            <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
            <a href="{{ route('contact') }}">Contact</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>

        <button @click="open = ! open" class="hamburger">☰</button>

        <div x-show="open" class="mobile-menu">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('post.index') }}">Post</a>
            <a href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
            <a href="{{ route('contact') }}">Contact</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container">
        @yield('content')
    </div>

</body>
</html>
