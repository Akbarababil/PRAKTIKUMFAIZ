@extends('layouts.app')

@section('content')
<style>
.page-wrapper {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: rgba(15, 23, 42, 0.9);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,.7);
    color: #e2e8f0;
    text-align: center;
    animation: fadeIn 0.7s ease;
}

.logo-section img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid #0ea5b7;
    margin-bottom: 15px;
    box-shadow: 0 0 15px rgba(14,165,183,0.5);
}

.logo-section h1 {
    font-size: 24px;
    font-weight: 700;
    color: #38bdf8;
    margin-bottom: 20px;
}

h2 {
    color: #22d3ee;
    margin-bottom: 10px;
}

p {
    margin-bottom: 20px;
    color: #cbd5e1;
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    margin-bottom: 15px;
    border-radius: 12px;
    border: 1px solid #334155;
    background: rgba(255,255,255,0.05);
    color: #e2e8f0;
}

.form-control:focus {
    border-color: #22d3ee;
    background: rgba(255,255,255,0.08);
    color: #fff;
    box-shadow: 0 0 5px #22d3ee;
}

.btn-pink {
    background: #22d3ee;
    color: black;
    padding: 10px 20px;
    border-radius: 12px;
    border: none;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
}

.btn-pink:hover {
    background: #0ea5b7;
    color: white;
}

.alert-success {
    background: #14532d;
    color: white;
    padding: 10px;
    border-radius: 12px;
    margin-bottom: 15px;
    text-align: center;
}

@keyframes fadeIn {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<div class="page-wrapper">

    <div class="logo-section">
        <img src="{{ asset('images/PP_male.jpg') }}" alt="Logo">
        <h1>Faiz Akbar</h1>
    </div>

    <h2> Hubungi Kami</h2>
    <p>Isi form di bawah atau hubungi kami melalui media sosial </p>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.send') }}" method="POST">
        @csrf
        <input type="text" name="name" required class="form-control" placeholder="Nama lengkap">
        <input type="email" name="email" required class="form-control" placeholder="Alamat email">
        <textarea name="message" rows="4" required class="form-control" placeholder="Pesan kamu..."></textarea>
        <button type="submit" class="btn-pink"> Kirim Pesan</button>
    </form>

</div>
@endsection
