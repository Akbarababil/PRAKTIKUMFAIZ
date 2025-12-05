@extends('layouts.app')

@section('content')
<div class="contact-page">

    {{-- Logo dan Judul --}}
    <div class="logo-section">
        <img src="{{ asset('images/pp.jpg') }}" alt="Logo">
        <h1>Faiz Akbar</h1>
        <p class="subtitle">Hubungi Kami</p>
    </div>

    {{-- Box Contact --}}
    <div class="contact-box">
        <h2>📞 Hubungi Kami</h2>
        <p>Silakan isi form di bawah ini untuk mengirimkan pesan atau saran 💼</p>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert-success animate__animated animate__fadeInDown">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form Contact --}}
        <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
            @csrf
            <input type="text" name="name" placeholder="Masukkan nama kamu" required>
            <input type="email" name="email" placeholder="Masukkan email aktif" required>
            <textarea name="message" rows="4" placeholder="Tulis pesan kamu di sini..." required></textarea>
            <button type="submit" class="btn-submit">✉️ Kirim Pesan</button>
        </form>

        {{-- Media Sosial --}}
        <div class="social-section">
            <h3> Media Sosial Kami</h3>
            <div class="social-icons">
                <a href="https://wa.me/62895320605478" target="_blank" title="WhatsApp">📱</a>
                <a href="https://instagram.com/yahidyaa" target="_blank" title="Instagram">📷</a>
                <a href="https://github.com/hidaya" target="_blank" title="GitHub">💻</a>
                <a href="https://facebook.com" target="_blank" title="Facebook">🔵</a>
                <a href="https://tiktok.com" target="_blank" title="TikTok">🎶</a>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer>
         © 2025 Faiz Akbar | Dibuat oleh: <b>Faiz Akbar(G.211.23.0047)</b>
    </footer>
</div>

{{-- STYLE --}}
<style>
/* Background animasi + overlay */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(45deg, rgba(0,123,255,0.4), rgba(0,200,255,0.4)),
                url('{{ asset('images/wp.jpg') }}') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    color: #fff;
    position: relative;
    overflow-x: hidden;
}
body::before {
    content: '';
    position: absolute;
    top:0; left:0; width:100%; height:100%;
    background: rgba(0,0,0,0.35);
    z-index:0;
}

/* Konten utama */
.contact-page {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 60px 20px;
}

/* Logo */
.logo-section {
    text-align: center;
    margin-bottom: 40px;
    animation: fadeIn 1.2s ease-in-out;
}
.logo-section img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 3px solid #0ea5b7;
    box-shadow: 0 0 30px rgba(0,200,255,0.8);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.logo-section img:hover {
    transform: scale(1.15) rotate(-5deg);
    box-shadow: 0 0 40px rgba(0,255,255,0.9);
}
.logo-section h1 {
    color: #0ea5b7;
    font-weight: 800;
    margin-top: 15px;
    text-shadow: 0 0 15px rgba(0,200,255,0.7);
}
.subtitle {
    color: #fff;
    background-color: rgba(0,123,255,0.5);
    display: inline-block;
    padding: 8px 18px;
    border-radius: 15px;
    margin-top: 8px;
    font-weight: 500;
}

/* Kotak Contact */
.contact-box {
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(20px);
    padding: 50px 45px;
    border-radius: 25px;
    box-shadow: 0 15px 50px rgba(0,123,255,0.5);
    max-width: 700px;
    width: 100%;
    text-align: center;
    animation: slideUp 1s ease-in-out;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.contact-box:hover {
    transform: translateY(-7px);
    box-shadow: 0 20px 60px rgba(0,200,255,0.7);
}

/* Input Form */
.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 14px;
    margin: 14px 0;
    border-radius: 12px;
    border: 1px solid #0ea5b7;
    background-color: rgba(255,255,255,0.15);
    color: #e2e8f0;
    font-size: 15px;
    transition: all 0.3s ease, box-shadow 0.3s ease;
}
.contact-form input:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: #22d3ee;
    box-shadow: 0 0 15px rgba(0,255,255,0.6);
}

/* Tombol */
.btn-submit {
    background: linear-gradient(90deg,#0ea5b7,#22d3ee);
    color: white;
    border: none;
    padding: 14px 38px;
    border-radius: 25px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 25px rgba(0,123,255,0.5);
}
.btn-submit:hover {
    transform: translateY(-5px) scale(1.1);
    background: linear-gradient(90deg,#22d3ee,#0ea5b7);
    box-shadow: 0 8px 30px rgba(0,255,255,0.7);
}

/* Alert sukses */
.alert-success {
    background: rgba(255,255,255,0.9);
    border-left: 6px solid #4CAF50;
    color: #155724;
    padding: 14px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Ikon Sosmed */
.social-section {
    margin-top: 30px;
}
.social-section h3 {
    color: #0ea5b7;
    margin-bottom: 15px;
    font-weight: 700;
}
.social-icons a {
    font-size: 2rem;
    margin: 0 12px;
    transition: transform 0.4s ease, color 0.4s ease;
    text-decoration: none;
}
.social-icons a:hover {
    transform: scale(1.4) rotate(10deg);
    color: #22d3ee;
}

/* Footer */
footer {
    margin-top: 50px;
    color: white;
    background-color: rgba(0,123,255,0.45);
    padding: 12px 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,123,255,0.5);
    font-weight: bold;
}

/* Animasi */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsif */
@media (max-width: 768px) {
    .contact-box {
        padding: 30px;
    }
    .logo-section img {
        width: 100px;
        height: 100px;
    }
}
</style>
@endsection
