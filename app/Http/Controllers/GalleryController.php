<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Foto;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    /**
     * Dashboard Utama (Otomatis Cek Role)
     */
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            return $this->adminIndex();
        }
        // Mengambil foto yang diupload oleh user dengan role 'admin'
        $fotos = Foto::with(['user', 'album'])
                    ->whereHas('user', function($query) {
                        $query->where('role', 'admin');
                    })
                    ->latest('TanggalUnggah')
                    ->get();

        return view('user.index', compact('fotos'));
    }

    /**
     * Dashboard Khusus Admin
     */
    public function adminIndex()
    {
        $totalUser = User::count();
        $totalAlbum = Album::count();
        $totalFoto = Foto::count();
        
        $fotos = Foto::with(['album', 'user'])
                    ->where('UserID', Auth::user()->UserID)
                    ->latest('TanggalUnggah')
                    ->get();

        return view('admin.index', compact('totalUser', 'totalAlbum', 'totalFoto', 'fotos'));
    }

    /**
     * Menampilkan Form untuk Tambah Foto (Khusus Admin)
     */
    public function create()
    {
        $albums = Album::where('UserID', Auth::user()->UserID)->get();
        return view('foto.create', compact('albums'));
    }

    /**
     * ==========================================
     * FITUR ALBUM (Khusus Admin)
     * ==========================================
     */

    public function indexAlbum()
    {
        $albums = Album::withCount('fotos')->where('UserID', Auth::user()->UserID)->get();
        return view('album.index', compact('albums'));
    }

    public function showAlbum($id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)->findOrFail($id);
        $fotos = Foto::where('AlbumID', $id)->latest('TanggalUnggah')->get();
        
        return view('album.show', compact('album', 'fotos'));
    }

    public function storeAlbum(Request $request)
    {
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
        ]);

        Album::create([
            'NamaAlbum'     => $request->NamaAlbum,
            'Deskripsi'     => $request->Deskripsi,
            'TanggalDibuat' => now(),
            'UserID'        => Auth::user()->UserID,
        ]);

        return back()->with('success', 'Album baru berhasil dibuat!');
    }

    public function editAlbum($id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)->findOrFail($id);
        return view('album.edit', compact('album'));
    }

    public function updateAlbum(Request $request, $id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)->findOrFail($id);
        
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
        ]);

        $album->update([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
        ]);

        return redirect('/album')->with('success', 'Album berhasil diperbarui!');
    }

    public function destroyAlbum($id)
    {
        $album = Album::where('UserID', Auth::user()->UserID)->findOrFail($id);
        $fotos = Foto::where('AlbumID', $id)->get();

        foreach ($fotos as $foto) {
            $path = public_path('img/' . $foto->LokasiFile);
            if (File::exists($path)) {
                File::delete($path);
            }
            $foto->delete(); 
        }

        $album->delete();
        return redirect('/album')->with('success', 'Album dan semua foto berhasil dihapus.');
    }


    /**
     * ==========================================
     * FITUR FOTO (Upload, Edit, Hapus - Khusus Admin)
     * ==========================================
     */

    public function store(Request $request)
    {
        $request->validate([
            'JudulFoto'     => 'required|string|max:255',
            'DeskripsiFoto' => 'required|string',
            'LokasiFile'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'AlbumID'       => 'required',
        ]);

        $file = $request->file('LokasiFile');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img'), $namaFile);

        Foto::create([
            'JudulFoto'     => $request->JudulFoto,
            'DeskripsiFoto' => $request->DeskripsiFoto,
            'TanggalUnggah' => now(),
            'LokasiFile'    => $namaFile,
            'AlbumID'       => $request->AlbumID,
            'UserID'        => Auth::user()->UserID,
        ]);

        return redirect('/dashboard')->with('success', 'Foto berhasil diunggah!');
    }

    public function edit($id)
    {
        $foto = Foto::where('UserID', Auth::user()->UserID)->findOrFail($id);
        $albums = Album::where('UserID', Auth::user()->UserID)->get();
        return view('foto.edit', compact('foto', 'albums'));
    }

    public function update(Request $request, $id)
    {
        $foto = Foto::where('UserID', Auth::user()->UserID)->findOrFail($id);
        
        $request->validate([
            'JudulFoto'     => 'required|string|max:255',
            'DeskripsiFoto' => 'required|string',
            'AlbumID'       => 'required',
        ]);

        if ($request->hasFile('LokasiFile')) {
            $oldPath = public_path('img/' . $foto->LokasiFile);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $file = $request->file('LokasiFile');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $namaFile);
            $foto->LokasiFile = $namaFile;
        }

        $foto->update([
            'JudulFoto'     => $request->JudulFoto,
            'DeskripsiFoto' => $request->DeskripsiFoto,
            'AlbumID'       => $request->AlbumID,
            'LokasiFile'    => $foto->LokasiFile,
        ]);

        return redirect('/dashboard')->with('success', 'Data foto berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $foto = Foto::where('UserID', Auth::user()->UserID)->findOrFail($id);
        
        $path = public_path('img/' . $foto->LokasiFile);
        if (File::exists($path)) {
            File::delete($path);
        }

        $foto->delete();
        return back()->with('success', 'Foto telah berhasil dihapus.');
    }

    /**
     * Menampilkan Detail Foto (Bisa diakses User & Admin)
     */
    public function show($id)
    {
        $foto = Foto::with(['user', 'album'])->findOrFail($id);
        return view('foto.show', compact('foto'));
    }
}