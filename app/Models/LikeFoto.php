<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    protected $table = 'likefoto'; 
    
    protected $primaryKey = 'LikeID';
    
    public $timestamps = false;

    protected $fillable = [
        'FotoID',
        'UserID',
        'TanggalLike'
    ];

    /**
     * Relasi balik ke model Foto
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'FotoID', 'FotoID');
    }

    /**
     * Relasi ke model User (Siapa yang memberikan like)
     */
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'UserID', 'UserID');
    }
}