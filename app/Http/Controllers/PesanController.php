<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesan; // Panggil model Pesan

class PesanController extends Controller
{
    public function simpan(Request $request)
    {
        // 1. Validasi biar data tidak boleh kosong (Dosen suka fitur ini!)
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'isi_pesan' => 'required'
        ]);

        // 2. Simpan ke database
        Pesan::create($request->all());

        // 3. Kembalikan ke halaman awal dengan pesan sukses
        return back()->with('sukses', 'Pesan kamu berhasil dikirim ke tim DigiSix!');
    }
}