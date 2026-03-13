<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $table = 'album';
    protected $primaryKey = 'AlbumID';
    
    // Matikan timestamps otomatis karena kamu menggunakan kolom TanggalDibuat secara manual
    public $timestamps = false;

    protected $fillable = [
        'NamaAlbum', 
        'Deskripsi', 
        'TanggalDibuat', 
        'UserID'
    ];

    /**
     * Relasi ke Foto (Plural)
     * Digunakan oleh withCount('fotos') di GalleryController
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'AlbumID', 'AlbumID');
    }

    /**
     * Alias Relasi (Singular)
     * Menjaga agar pemanggilan {{ $album->foto->count() }} di view tetap jalan
     */
    public function foto()
    {
        return $this->hasMany(Foto::class, 'AlbumID', 'AlbumID');
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }
}