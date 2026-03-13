<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like; 
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Menyimpan data like baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
        'FotoID' => 'required|exists:foto,FotoID',
        ]);

        $existingLike = Like::where('FotoID', $request->FotoID)
                            ->where('UserID', Auth::id())
                            ->first();

        if ($existingLike) {
            $existingLike->delete();
            return redirect()->back()->with('success', 'Batal menyukai foto.');
        }

        Like::create([
            'FotoID' => $request->FotoID,
            'UserID' => Auth::id(),
            'TanggalLike' => now(),
        ]);

        return redirect()->back()->with('success', 'Foto disukai!');
    }
}