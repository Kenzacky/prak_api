<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%");
        }

        $data = $query->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'nim'          => 'required|string|unique:mahasiswas,nim',
            'email'        => 'required|email|unique:mahasiswas,email',
            'jenis_kelamin'=> 'required|string',
            'tanggal_lahir'=> 'required|date',
            'alamat'       => 'required|string',
            'program_studi'=> 'required|string',
            'angkatan'     => 'required|integer',
            'agama'        => 'required|string',
            'status'       => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::create($validated);
        return response()->json($mahasiswa, 201);
    }

    public function show($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        return response()->json($mahasiswa);
    }

    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'email'        => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'jenis_kelamin'=> 'required|string',
            'tanggal_lahir'=> 'required|date',
            'alamat'       => 'required|string',
            'program_studi'=> 'required|string',
            'angkatan'     => 'required|integer',
            'agama'        => 'required|string',
            'status'       => 'required|string',
        ]);

        $mahasiswa->update($validated);
        return response()->json($mahasiswa);
    }

    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->first();
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $mahasiswa->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}