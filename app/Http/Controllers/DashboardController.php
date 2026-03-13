<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;  
use App\Models\Album; 

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan data foto dan album.
     */
    public function index()
    {
        // 1. Mengambil semua data foto beserta relasi album dan usernya
        // Menggunakan with() agar lebih cepat saat loading data relasi
        $fotos = Foto::with(['album', 'user', 'likes'])->latest()->get();

        // 2. Mengambil semua data album untuk statistik atau dropdown modal
        $albums = Album::all();

        // 3. Mengirimkan variabel $fotos dan $albums ke view dashboard.blade.php
        return view('dashboard', compact('fotos', 'albums'));
    }

    /**
     * Fungsi tambahan jika kamu ingin menyimpan album langsung dari dashboard
     */
    public function storeAlbum(Request $request)
    {
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required',
        ]);

        Album::create([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
            'TanggalDibuat' => now(),
            'UserID' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Album berhasil dibuat!');
    }
}