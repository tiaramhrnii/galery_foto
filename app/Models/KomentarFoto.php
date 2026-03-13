<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Foto;
use App\Models\User;

class KomentarFoto extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'komentarfoto';

    /**
     * Primary Key
     */
    protected $primaryKey = 'KomentarID';

    /**
     * Karena tidak memakai created_at dan updated_at
     */
    public $timestamps = false;

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'FotoID',
        'UserID',
        'IsiKomentar',
        'TanggalKomentar'
    ];

    /**
     * Casting format kolom ke Carbon agar bisa menggunakan diffForHumans()
     * Ini solusi untuk error yang tadi muncul di halaman detail.
     */
    protected $casts = [
        'TanggalKomentar' => 'datetime',
    ];

    /**
     * Relasi ke Foto
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}