<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;
use App\Models\KomentarFoto;
use App\Models\LikeFoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class FotoController extends Controller
{
    /**
     * Dashboard User: Menampilkan galeri pribadi DAN foto dari Admin.
     */
    public function userIndex()
    {
        $fotos = Foto::with(['album', 'user'])
                    ->where('UserID', Auth::user()->UserID)
                    ->orWhereHas('user', function($query) {
                        $query->where('role', 'admin');
                    })
                    ->latest()
                    ->get();
        
        return view('dashboard_user', compact('fotos'));
    }

    /**
     * Dashboard Admin: Menampilkan Panel Management.
     */
    public function adminIndex()
    {
        $fotos = Foto::with(['album', 'user'])->latest()->get();
        $totalAlbum = Album::count();
        $totalFoto = $fotos->count();
        $totalUser = \App\Models\User::count();

        return view('admin.index', compact('fotos', 'totalAlbum', 'totalFoto', 'totalUser'));
    }

    /**
     * Menampilkan Form Tambah Foto.
     */
    public function create()
    {
        $albums = Album::all(); 
        return view('foto.create', compact('albums'));
    }

    /**
     * Menyimpan Foto Baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'JudulFoto'     => 'required',
            'DeskripsiFoto' => 'required',
            'AlbumID'       => 'required',
            'image'         => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $file = $request->file('image');
        $namaFile = time() . "_" . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $namaFile);

        Foto::create([
            'JudulFoto'     => $request->JudulFoto,
            'DeskripsiFoto' => $request->DeskripsiFoto,
            'TanggalUnggah' => now(),
            'LokasiFile'    => $namaFile,
            'AlbumID'       => $request->AlbumID,
            'UserID'        => Auth::user()->UserID
        ]);

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Foto berhasil diunggah oleh Admin!');
        }
        return redirect()->route('user.dashboard')->with('success', 'Foto berhasil ditambahkan ke koleksimu!');
    }

    /**
     * Menampilkan Detail Foto (Halaman Show).
     */
    public function show($id)
    {
        // Memuat relasi komentars dan user-nya untuk sistem reply
        $foto = Foto::with(['user', 'album', 'komentars.user', 'likes'])->findOrFail($id);
        return view('foto.show', compact('foto'));
    }

    /**
     * Fungsi: Menyimpan Komentar & Balasan (Reply).
     */
    public function storeKomentar(Request $request)
    {
        $request->validate([
            'FotoID'      => 'required',
            'IsiKomentar' => 'required|string|max:255',
            'parent_id'   => 'nullable|exists:komentarfoto,KomentarID', // Validasi parent_id jika ada
        ]);

        KomentarFoto::create([
            'FotoID'          => $request->FotoID,
            'UserID'          => Auth::user()->UserID,
            'IsiKomentar'     => $request->IsiKomentar,
            'parent_id'       => $request->parent_id, // Menyimpan ID komentar yang dibalas
            'TanggalKomentar' => now(),
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil dikirim!');
    }

    public function storeLike(Request $request)
    {
        $fotoId = $request->FotoID;
        $userId = Auth::user()->UserID;

        $like = LikeFoto::where('FotoID', $fotoId)->where('UserID', $userId)->first();

        if ($like) {
            $like->delete(); 
            return redirect()->back();
        }

        LikeFoto::create([
            'FotoID'      => $fotoId,
            'UserID'      => $userId,
            'TanggalLike' => now(),
        ]);

        return redirect()->back();
    }

    public function edit($id)
    {
        $foto = Foto::findOrFail($id);
        if ($foto->UserID !== Auth::user()->UserID && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }
        $albums = Album::all(); 
        return view('foto.edit', compact('foto', 'albums'));
    }

    /**
     * Update Foto.
     */
    public function update(Request $request, $id)
    {
        $foto = Foto::findOrFail($id);
        $request->validate([
            'JudulFoto'     => 'required',
            'DeskripsiFoto' => 'required',
            'AlbumID'       => 'required'
        ]);

        $foto->JudulFoto = $request->JudulFoto;
        $foto->DeskripsiFoto = $request->DeskripsiFoto;
        $foto->AlbumID = $request->AlbumID;

        if ($request->hasFile('image')) {
            $pathLama = public_path('uploads/' . $foto->LokasiFile);
            if (File::exists($pathLama)) { File::delete($pathLama); }
            $file = $request->file('image');
            $namaFile = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $namaFile);
            $foto->LokasiFile = $namaFile;
        }

        $foto->save();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Perubahan foto disimpan!');
        }
        return redirect()->route('user.dashboard')->with('success', 'Foto kamu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Hanya Admin yang boleh menghapus foto.');
        }

        $foto = Foto::findOrFail($id);
        $pathFile = public_path('uploads/' . $foto->LokasiFile);
        if (File::exists($pathFile)) { File::delete($pathFile); }
        $foto->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Foto berhasil dihapus.');
    }
}