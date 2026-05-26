<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Halaman index - tampil semua data + pencarian
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $query = Mahasiswa::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        $mahasiswa_list = $query->get();

        return view('mahasiswa.index', compact('mahasiswa_list', 'search'));
    }

    // Halaman form tambah
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Proses simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'           => 'required|string|unique:mahasiswas,nim',
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:mahasiswas,email',
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'program_studi' => 'required|string',
            'angkatan'      => 'required|integer',
            'agama'         => 'required|string',
            'status'        => 'required|string',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    // Halaman detail
    public function show($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    // Halaman form edit
    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Proses update data
    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'jenis_kelamin' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'program_studi' => 'required|string',
            'angkatan'      => 'required|integer',
            'agama'         => 'required|string',
            'status'        => 'required|string',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    // Proses hapus data
    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.index')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}