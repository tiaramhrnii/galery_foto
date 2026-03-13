<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() 
    {
        return view('auth.login');
    }

    // Proses Login dengan Pembagian Role
    public function postLogin(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        // Mencari user berdasarkan Username
        $user = UserModel::where('Username', $request->Username)->first();

        // Cek apakah user ada dan passwordnya cocok
        if ($user && Hash::check($request->Password, $user->Password)) {
            Auth::login($user); 

            if ($user->role == 'admin' || $user->Username == 'admin') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang Admin!');
            }

            return redirect()->intended('/dashboard')->with('success', 'Berhasil masuk!');
        }

        return back()->withErrors(['Username' => 'Username atau Password salah!'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function postRegister(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:user,Username',
            'Password' => 'required|min:5',
            'Email' => 'required|email|unique:user,Email',
            'NamaLengkap' => 'required',
            'Alamat' => 'required',
        ]);

        UserModel::create([
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
            'Email' => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'user', 
        ]);

        return redirect('/')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}