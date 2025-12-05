<!DOCTYPE html>
<html>
<head>
    <title>Faiz Web - @yield('title')</title>
    <style>
        body {
            background: #f5f6f7;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            color: #1f2937;
        }

        header {
            background: #ffffff;
            text-align: center;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-bottom: 1px solid #e5e7eb;
        }

        header h1 {
            margin: 0;
            color: #111827;
            font-weight: 600;
            letter-spacing: 1px;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            text-decoration: none;
            color: #374151;
            margin: 0 12px;
            font-weight: 500;
            transition: 0.2s;
        }

        nav a:hover {
            color: #000000;
            border-bottom: 2px solid #111827;
            padding-bottom: 2px;
        }

        main {
            text-align: center;
            padding: 60px 20px;
            min-height: 60vh;
        }

        footer {
            background: #ffffff;
            text-align: center;
            padding: 14px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <header>
        <h1>Faiz Web</h1>
        <nav>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/posts') }}">Posts</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/contact') }}">Contact</a>
            <a href="{{ url('/mahasiswa') }}">Mahasiswa</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        © 2025 Faiz Web | Created by: <b>Faiz</b>
    </footer>

</body>
</html>
