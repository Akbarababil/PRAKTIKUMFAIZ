@extends('layouts.app')

@section('content')
<div class="home-wrapper">
    <div class="home-card">
        <!-- Logo / Gambar karakter -->
        <img src="{{ asset('images/pp.jpg') }}" alt="Logo Laravel" class="home-logo">
        
        <h1>Selamat Datang di Laravel</h1>
        <p class="subtitle">Halaman utama dari aplikasi Laravel Anda 🚀</p>

        <!-- Identitas Mahasiswa -->
        <div class="identity mt-5">
            <div class="item">
                <i class="bi bi-person-fill"></i>
                <span><strong>Nama:</strong> Faiz Akbar</span>
            </div>
            <div class="item">
                <i class="bi bi-book-fill"></i>
                <span><strong>NIM:</strong> G.211.23.0047</span>
            </div>
            <div class="item">
                <i class="bi bi-person-badge"></i>
                <span><strong>PRODI:</strong> Teknik Informatika</span>
            </div>
            <div class="item">
                <i class="bi bi-mortarboard"></i>
                <span><strong>FAKULTAS:</strong> Fakultas Teknologi Informasi Komunikasi</span>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Wrapper full layar */
.home-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;

    /* WALLPAPER BARU */
    background: url('{{ asset('images/wp.jpg') }}') no-repeat center center;
    background-size: cover;

    padding: 20px;
}

/* Kartu utama */
.home-card {
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 50px 40px;
    text-align: center;
    color: #fff;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    animation: fadeIn 1s ease-in-out;
    max-width: 700px;
    width: 100%;
}

/* Logo / Gambar karakter */
.home-logo {
    width: 200px;
    height: 200px;
    margin-bottom: 25px;
    border-radius: 50%;
    box-shadow: 0 6px 20px rgba(0,0,0,0.5);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.home-logo:hover {
    transform: scale(1.15) rotate(-10deg);
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
}

/* Judul dan subtitle */
.home-card h1 {
    font-size: 2.5rem;
    color: #00ffcc;
    margin-bottom: 10px;
    text-shadow: 0 0 10px rgba(0, 255, 204, 0.7);
}

.subtitle {
    font-size: 1.1rem;
    color: #ccfffa;
    margin-bottom: 40px;
}

/* Identitas mahasiswa */
.identity .item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.12);
    padding: 10px 20px;
    border-radius: 10px;
    transition: transform 0.2s ease, background 0.3s ease;
    color: #ffffaa;
}

.identity .item:hover {
    transform: scale(1.05);
    background: rgba(255, 255, 255, 0.25);
}

.identity i {
    font-size: 1.5rem;
    color: #00ffcc;
    text-shadow: 0 0 8px rgba(0, 255, 204, 0.7);
}

/* Animasi fade in */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsif untuk layar kecil */
@media (max-width: 768px) {
    .home-card { padding: 40px 20px; }
    .identity { font-size: 1rem; }
    .home-logo { width: 150px; height: 150px; }
}
</style>
@endsection
