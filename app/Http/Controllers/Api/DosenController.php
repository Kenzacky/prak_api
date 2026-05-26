<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen; // Ini sudah bener
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Tampilkan semua data dosen
     */
    public function index()
    {
        $dosen = Dosen::all();
        return response()->json([
            'success' => true,
            'data'    => $dosen
        ], 200);
    }

    /**
     * Simpan data dosen baru
     */
    public function store(Request $request)
    {
        // 1. Validasi input (biar data nggak asal masuk)
        $request->validate([
            'nidn'   => 'required|unique:dosens',
            'nama'   => 'required',
            'matkul' => 'required'
        ]);

        // 2. Simpan ke database
        $dosen = Dosen::create([
            'nidn'   => $request->nidn,
            'nama'   => $request->nama,
            'matkul' => $request->matkul,
        ]);

        // 3. Kasih respon balik ke Postman
        return response()->json([
            'success' => true,
            'message' => 'Mantap! Data Dosen Berhasil Disimpan',
            'data'    => $dosen
        ], 201);
    }
}