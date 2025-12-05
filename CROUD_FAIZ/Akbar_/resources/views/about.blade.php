@extends('layouts.app')

@section('title', 'Tentang Kami | Akbar')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, rgba(15,32,67,0.75), rgba(10,45,90,0.75)),
                url('{{ asset('images/wp.jpg') }}') center/cover fixed no-repeat;
    margin: 0;
    min-height: 100vh;
}

/* ====================== CONTAINER ===================== */
.container-about {
    max-width: 1100px;
    margin: 90px auto;
    padding: 60px 50px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(20px);
    border-radius: 28px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 20px 45px rgba(0, 150, 255, 0.25);
    animation: fadeIn 1s ease;
}

/* ====================== TITLE ===================== */
h1 {
    font-weight: 900;
    font-size: 3.2rem;
    background: linear-gradient(90deg, #00c6ff, #00eaff, #a8f3ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 35px rgba(0,200,255,0.35);
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.separator {
    width: 160px;
    height: 5px;
    background: linear-gradient(90deg, #009dff, #00c8ff, #9adbff);
    border-radius: 12px;
    margin: 15px auto 30px;
    box-shadow: 0 0 12px rgba(0,180,255,0.75);
}

/* ====================== GRID CARDS ===================== */
.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 35px;
    margin-top: 20px;
}

.card {
    background: rgba(255,255,255,0.08);
    border-radius: 20px;
    padding: 30px 25px;
    border: 1px solid rgba(255,255,255,0.22);
    transition: 0.35s ease;
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 25px rgba(0,140,255,0.15);
}

.card:hover {
    transform: translateY(-10px);
    border-color: #00e0ff;
    box-shadow: 0 18px 40px rgba(0,200,255,0.4);
}

.card i {
    font-size: 2.8rem;
    color: #00d0ff;
    text-shadow: 0 0 15px rgba(0,210,255,0.5);
}

.card h5 {
    color: #e9f4ff;
    margin-top: 18px;
    font-size: 1.25rem;
    font-weight: 700;
}

.card p {
    color: #d9e9ff;
    font-size: .95rem;
    margin-top: 10px;
    line-height: 1.6;
}

/* ====================== PROFILE CARD ===================== */
.profile-wrapper {
    display: flex;
    justify-content: center;
    margin: 40px 0 60px;
}

.profile-card {
    text-align: center;
    padding: 45px 50px;
    background: rgba(255,255,255,0.15);
    border-radius: 30px;
    border: 1px solid rgba(255,255,255,0.28);
    width: 390px;
    backdrop-filter: blur(18px);
    box-shadow: 0 15px 40px rgba(0,180,255,0.35);
    animation: fadeUp 1.1s ease;
}

.profile-card img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 5px solid #00d5ff;
    box-shadow: 0 0 22px rgba(0,210,255,0.55);
    object-fit: cover;
    margin-bottom: 18px;
}

.profile-card h5 {
    color: #e8f7ff;
    font-size: 1.5rem;
    font-weight: 800;
}

.profile-card p {
    color: #cfe7ff;
    font-size: 1rem;
    margin-top: 6px;
}

.profile-card i {
    color: #00d9ff;
}

/* ====================== ANIMATIONS ===================== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="container-about">
    <h1>Tentang Kami</h1>
    <div class="separator"></div>

    <p class="lead" style="font-size:1.15rem; color:#e0ecff; line-height:1.8; text-align:justify;">
        Halaman ini dibuat sebagai bagian dari praktikum <strong>Laravel 12</strong>,
        dirancang dengan tema biru maskulin modern yang memberikan kesan premium, fokus,
        dan profesional. Setiap elemen visual dibangun untuk memberikan pengalaman yang elegan
        tanpa mengurangi kenyamanan membaca dan eksplorasi.
    </p>

    <!-- PROFILE CARD -->
    <div class="profile-wrapper">
        <div class="profile-card">
            <img src="{{ asset('images/pp.jpg') }}" alt="Foto Akbar">
            <h5>Faiz Akbar</h5>
            <p><i class="bi bi-card-list"></i> NIM: G.211.23.0047</p>
            <p><i class="bi bi-mortarboard-fill"></i> Praktikum Laravel 12</p>
            <p><i class="bi bi-chat-right-quote"></i> Motto: “HIDUP SEPERTI LARRY!!!”</p>
        </div>
    </div>

    <!-- FEATURE CARDS -->
    <div class="cards-container">

        <div class="card">
            <i class="bi bi-brush"></i>
            <h5>Desain Maskulin</h5>
            <p>Gradasi biru gelap menciptakan suasana tegas, modern, dan profesional yang nyaman dilihat.</p>
        </div>

        <div class="card">
            <i class="bi bi-code-slash"></i>
            <h5>Kreativitas Coding</h5>
            <p><strong>Akbar:</strong> “Coding itu bukan hanya logika, tapi juga seni yang punya karakter.”</p>
        </div>

        <div class="card">
            <i class="bi bi-lightning-charge-fill"></i>
            <h5>Semangat Belajar</h5>
            <p>Skill itu tumbuh dari konsistensi. Sedikit demi sedikit, pasti menjadi besar.</p>
        </div>

        <div class="card">
            <i class="bi bi-lightbulb"></i>
            <h5>Inovasi</h5>
            <p>Berani mencoba hal baru adalah awal dari lahirnya ide dan karya bernilai tinggi.</p>
        </div>

        <div class="card">
            <i class="bi bi-gear-fill"></i>
            <h5>Problem Solving</h5>
            <p>Error bukan musuh — mereka hanyalah petunjuk menuju solusi yang tepat.</p>
        </div>

        <div class="card">
            <i class="bi bi-people-fill"></i>
            <h5>Kolaborasi</h5>
            <p>Berkolaborasi membuka perspektif baru yang membuat perkembangan semakin cepat.</p>
        </div>

    </div>

</div>
@endsection
