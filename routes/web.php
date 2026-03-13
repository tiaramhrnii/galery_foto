<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - GalleryKu Estetik
|--------------------------------------------------------------------------
*/

// --- AKSES PUBLIK (GUEST) ---
Route::middleware(['guest'])->group(function () {
    // Menampilkan Halaman Login
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    
    // TAMBAHAN: Menangani POST ke root (/) agar tidak error 405
    Route::post('/', [AuthController::class, 'postLogin']);
    
    // Proses Login - Menambahkan name agar bisa dipanggil route('login.post')
    Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');
    
    // Menampilkan Halaman Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    
    // Proses Register - Menambahkan name agar bisa dipanggil route('register.post')
    Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');
});

// --- AKSES TERPROTEKSI (HARUS LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- DASHBOARD USER ---
    // Mengarah ke userIndex di FotoController agar tampil galeri estetik pribadi
    Route::get('/dashboard', [FotoController::class, 'userIndex'])->name('user.dashboard');

    // --- DASHBOARD ADMIN ---
    // Halaman Panel Administrator untuk kelola semua data (termasuk tombol hapus)
    Route::get('/admin/dashboard', [FotoController::class, 'adminIndex'])->name('admin.dashboard');

    // --- FITUR ALBUM ---
    Route::controller(AlbumController::class)->group(function () {
        Route::get('/album', 'index')->name('album.index'); 
        Route::get('/album/{id}', 'show')->name('album.show'); 
        
        // Simpan, Edit, Update, Delete Album
        Route::post('/album/simpan', 'store')->name('album.store');
        
        // Baris @php sudah dihapus agar tidak Error 500
        Route::get('/album/edit/{id}', 'edit')->name('album.edit'); 
        Route::put('/album/update/{id}', 'update')->name('album.update'); 
        Route::delete('/album/delete/{id}', 'destroy')->name('album.delete'); 
    });

    // --- FITUR FOTO ---
    Route::controller(FotoController::class)->group(function () {
        // Tambah & Simpan (Bisa User & Admin)
        Route::get('/foto/create', 'create')->name('foto.create');
        // Gunakan store (Pastikan method ini ada di FotoController)
        Route::post('/foto/simpan', 'store')->name('foto.store');
        
        // Detail, Edit, Update Foto
        Route::get('/foto/{id}', 'show')->name('foto.show');
        Route::get('/foto/edit/{id}', 'edit')->name('foto.edit');
        Route::put('/foto/update/{id}', 'update')->name('foto.update');
        
        // Hapus Foto
        Route::delete('/foto/delete/{id}', 'destroy')->name('foto.destroy');
        
        // Fitur Komentar
        Route::post('/komentar', 'storeKomentar')->name('komentar.store');

        // Fitur Like
        Route::post('/like', 'storeLike')->name('like.store');
    });
});