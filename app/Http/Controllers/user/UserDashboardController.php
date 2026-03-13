<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Foto;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $totalAlbum = Album::where('UserID', Auth::id())->count();
        $totalFoto = Foto::where('UserID', Auth::id())->count();

        $fotos = Foto::with(['album', 'user', 'likes'])
                     ->where('UserID', Auth::id())
                     ->latest()
                     ->get();

        $albums = Album::where('UserID', Auth::id())->get();
        
        return view('dashboard', compact('totalAlbum', 'totalFoto', 'fotos', 'albums'));
    }
}