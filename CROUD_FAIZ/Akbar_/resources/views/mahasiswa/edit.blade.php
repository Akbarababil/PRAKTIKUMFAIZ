@extends('layouts.app')

@section('title', 'Edit Mahasiswa | Faiz')

@section('content')

<!-- BACKGROUND IMAGE -->
<div class="bg-img"></div>
<div class="overlay"></div>

<style>
    .bg-img {
        position: fixed;
        inset: 0;
        background: url('{{ asset('images/wp.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        z-index: -2;
    }

    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.65);
        z-index: -1;
    }

    .page-wrap {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 15px;
    }

    .form-wrapper {
        width: 100%;
        max-width: 650px;
    }

    .glass-card {
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(15px);
        border-radius: 22px;
        padding: 35px 30px;
        box-shadow: 0 15px 40px rgba(0,0,0,.9);
        color: #e2e8f0;
        animation: fadeIn .7s ease;
    }

    h2 {
        text-align: center;
        color: #22d3ee;
        margin-bottom: 30px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 600;
        color: #cbd5e1;
    }

    .form-control {
        width: 100%;
        padding: 14px 16px;
        border-radius: 14px;
        border: 1px solid #334155;
        background: rgba(255,255,255,0.05);
        color: #fff;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-control:focus {
        background: rgba(255,255,255,0.1);
        border-color: #22d3ee;
        box-shadow: 0 0 8px #22d3ee;
        outline: none;
    }

    .btn-area {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 35px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: #22d3ee;
        color: #021321;
        padding: 12px 28px;
        border-radius: 14px;
        border: none;
        font-weight: bold;
        transition: 0.3s;
        min-width: 160px;
    }

    .btn-save:hover {
        background: #0ea5b7;
        color: white;
        transform: translateY(-1px);
    }

    .btn-back {
        background: #334155;
        padding: 12px 28px;
        border-radius: 14px;
        color: white;
        text-decoration: none;
        font-weight: 600;
        min-width: 160px;
        text-align: center;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #1e293b;
        color: #22d3ee;
    }

    .alert-danger {
        border-radius: 14px;
        padding: 15px;
        background: #7f1d1d;
        color: #fff;
        margin-bottom: 20px;
    }

    @keyframes fadeIn {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<div class="page-wrap">
    <div class="form-wrapper">
        <div class="glass-card">

            <h2>✏️ Edit Data Mahasiswa</h2>

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control"
                        value="{{ old('nama', $mahasiswa->nama) }}" required>
                </div>

                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control"
                        value="{{ old('nim', $mahasiswa->nim) }}" required>
                </div>

                <div class="form-group">
                    <label>Fakultas</label>
                    <input type="text" name="fakultas" class="form-control"
                        value="{{ old('fakultas', $mahasiswa->fakultas) }}" required>
                </div>

                <div class="form-group">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan" class="form-control"
                        value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                </div>

                <div class="btn-area">
                    <button type="submit" class="btn-save">
                        💾 Simpan Perubahan
                    </button>

                    <a href="{{ route('mahasiswa.index') }}" class="btn-back">
                        ⬅️ Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
