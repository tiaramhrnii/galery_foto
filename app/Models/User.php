<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database (karena bukan 'users')
     */
    protected $table = 'user';

    /**
     * Nama primary key (karena bukan 'id')
     */
    protected $primaryKey = 'UserID';

    /**
     * Atribut yang dapat diisi secara massal.
     * Sesuaikan dengan kolom di tabel user kamu (Username, role, dll)
     */
    protected $fillable = [
        'Username',
        'Password',
        'Email',
        'NamaLengkap',
        'Alamat',
        'role', 
    ];

    /**
     * Atribut yang harus disembunyikan.
     */
    protected $hidden = [
        'Password',
        'remember_token',
    ];

    /**
     * Laravel mencari kolom 'password' secara default untuk login.
     * Jika nama kolom di tabel kamu adalah 'Password' (P besar), kita arahkan ke sana.
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    /**
     * Relasi: User memiliki banyak Foto
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'UserID', 'UserID');
    }

    /**
     * Relasi: User memiliki banyak Album
     */
    public function albums()
    {
        return $this->hasMany(Album::class, 'UserID', 'UserID');
    }
}