@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<!-- BACKGROUND IMAGE -->
<div class="bg-img"></div>

<style>
    .bg-img {
        position: fixed;
        inset: 0;
        background: url('{{ asset('images/wp.jpg') }}') no-repeat center center fixed;
        background-size: cover;
        z-index: -1;
    }

    .card {
        max-width: 1100px;
        margin: 60px auto;
        background: rgba(15, 23, 42, 0.92);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,.8);
        color: #e2e8f0;
    }

    h2 {
        text-align: center;
        color: #22d3ee;
        margin-bottom: 25px;
        font-size: 28px;
        letter-spacing: 1px;
    }

    .top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-add {
        background: #22d3ee;
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        color: black;
        font-weight: bold;
        transition: .3s ease;
    }

    .btn-add:hover {
        background: #0ea5b7;
        color: white;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 14px;
        text-align: center;
    }

    th {
        background: rgba(34, 211, 238, 0.2);
        font-size: 15px;
    }

    tr:nth-child(even) {
        background: rgba(255, 255, 255, 0.03);
    }

    .empty {
        text-align: center;
        padding: 35px;
        color: #94a3b8;
        font-size: 16px;
    }

    .btn-edit {
        background: #16a34a;
        padding: 6px 14px;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-delete {
        background: #dc2626;
        padding: 6px 14px;
        border-radius: 8px;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .alert-success {
        background: #14532d;
        padding: 12px;
        border-radius: 12px;
        color: white;
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="card">

    <h2>📚 Data Mahasiswa - Faiz App</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="top">
        <p>Total Data: <strong>{{ $mahasiswa->count() }}</strong></p>
        <a href="{{ route('mahasiswa.create') }}" class="btn-add">+ Tambah Data</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Fakultas</th>
                <th>Angkatan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($mahasiswa as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->fakultas }}</td>
                    <td>{{ $item->angkatan }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $item->id) }}" class="btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('mahasiswa.destroy', $item->id) }}" 
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">
                        🚫 Data Mahasiswa Masih Kosong
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
