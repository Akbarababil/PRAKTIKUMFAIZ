<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan daftar mahasiswa.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::latest()->get(); 
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Tampilkan form tambah.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'nim'       => 'required|string|max:20|unique:mahasiswas,nim',
            'fakultas'  => 'required|string|max:100',
            'angkatan'  => 'required|integer|min:2000|max:2100',
            'alamat'    => 'required|string'
        ]);

        Mahasiswa::create($request->only([
            'nama','nim','fakultas','angkatan','alamat'
        ]));

        return redirect()->route('mahasiswa.index')
                         ->with('success','✅ Data berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update data.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nama'      => 'required|string|max:255',
            'nim'       => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'fakultas'  => 'required|string|max:100',
            'angkatan'  => 'required|integer|min:2000|max:2100',
            'alamat'    => 'required|string'
        ]);

        $mahasiswa->update($request->only([
            'nama','nim','fakultas','angkatan','alamat'
        ]));

        return redirect()->route('mahasiswa.index')
                         ->with('success','✅ Data berhasil diupdate!');
    }

    /**
     * Hapus data.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                         ->with('success','✅ Data berhasil dihapus!');
    }
}
