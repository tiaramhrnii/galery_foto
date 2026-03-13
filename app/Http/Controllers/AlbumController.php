<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where('UserID', Auth::user()->UserID)->latest()->get();
        return view('album.index', compact('albums'));
    }

    public function create()
    {
        return view('album.create');
    }

    public function store(Request $request)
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

        return redirect()->route('album.index')->with('success', 'Album baru berhasil dibuat!');
    }

    public function edit($id)
    {
        $album = Album::findOrFail($id);
        
        if ($album->UserID !== Auth::user()->UserID) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        return view('album.edit', compact('album'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'NamaAlbum' => 'required|string|max:255',
            'Deskripsi' => 'required|string',
        ]);

        $album = Album::findOrFail($id);

        if ($album->UserID !== Auth::user()->UserID) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $album->update([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
        ]);

        return redirect()->route('album.index')->with('success', 'Album berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $album = Album::findOrFail($id);
    
        if ($album->UserID !== Auth::user()->UserID) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        $album->delete();
        return redirect()->route('album.index')->with('success', 'Album berhasil dihapus.');
    }
}