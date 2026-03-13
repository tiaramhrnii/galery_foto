<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';
    protected $primaryKey = 'FotoID';

    /**
     * Matikan timestamps karena TanggalUnggah biasanya diisi manual 
     * atau menggunakan tipe data DATE/DATETIME di database.
     */
    public $timestamps = false;

    /**
     * Field yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'JudulFoto',
        'DeskripsiFoto',
        'TanggalUnggah',
        'LokasiFile',
        'AlbumID',
        'UserID'
    ];

    function album()
    {
        return $this->belongsTo(Album::class, 'AlbumID', 'AlbumID');
    }

    public function user()
    {
        return $this->belongsTo(UserModel::class, 'UserID', 'UserID');
    }

    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'FotoID', 'FotoID');
    }

    public function komentars()
    {
        return $this->hasMany(Komentarfoto::class, 'FotoID', 'FotoID');
    }
}