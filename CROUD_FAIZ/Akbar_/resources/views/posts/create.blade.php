@extends('layouts.app')

@section('title', 'Buat Postingan Baru - Faiz Akbar')

@section('content')
<style>
    body {
        background: url('{{ asset('images/wp.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Poppins', sans-serif;
    }

    .card-create {
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        padding: 40px;
        margin: 60px auto;
        width: 90%;
        max-width: 700px;
        border: 1px solid #1e293b;
        box-shadow: 0 10px 40px rgba(0,0,0,0.7);
    }

    h1 {
        color: #38bdf8;
        text-align: center;
        font-weight: bold;
        margin-bottom: 30px;
    }

    label {
        color: #cbd5e1;
        font-weight: 600;
    }

    input, textarea, select {
        width: 100%;
        background: rgba(2,6,23,0.9);
        border: 1.5px solid #1e293b;
        border-radius: 12px;
        padding: 12px;
        margin-top: 6px;
        margin-bottom: 20px;
        outline: none;
        transition: 0.3s;
        color: #e2e8f0;
    }

    input::placeholder, textarea::placeholder {
        color: #64748b;
    }

    input:focus, textarea:focus, select:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 8px rgba(56, 189, 248, 0.6);
    }

    select option {
        background: #020617;
        color: white;
    }

    .btn-group {
        display: flex;
        justify-content: space-between;
        margin-top: 25px;
    }

    .btn-back {
        text-decoration: none;
        background: #111827;
        color: #94a3b8;
        border: 1px solid #1e293b;
        border-radius: 14px;
        padding: 10px 26px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #1e293b;
        color: #38bdf8;
        transform: scale(1.05);
    }

    .btn-submit {
        background: linear-gradient(135deg, #0ea5e9, #1e40af);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 10px 28px;
        font-weight: 600;
        transition: 0.3s;
        cursor: pointer;
        box-shadow: 0 0 8px #0ea5e9;
    }

    .btn-submit:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px #38bdf8;
    }

</style>

<div class="card-create">
    <h1>⚡ Buat Postingan Baru – Faiz Akbar</h1>

    <form action="{{ route('post.store') }}" method="POST">
        @csrf

        <label>Judul</label>
        <input type="text" name="title" placeholder="Masukkan judul postingan..." value="{{ old('title') }}">

        <label>Konten</label>
        <textarea name="content" rows="5" placeholder="Tulis konten di sini...">{{ old('content') }}</textarea>

        <label>Kategori</label>
        <select name="category_id">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <div class="btn-group">
            <a href="{{ route('post.index') }}" class="btn-back">🔙 Kembali</a>
            <button type="submit" class="btn-submit">✅ Tambah Postingan</button>
        </div>
    </form>
</div>
@endsection
