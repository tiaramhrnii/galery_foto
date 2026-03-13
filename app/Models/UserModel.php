<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class UserModel extends Authenticatable
{
    protected $table = 'user'; 
    protected $primaryKey = 'UserID'; 
    public $timestamps = false;

    protected $fillable = ['Username', 'Password', 'Email', 'NamaLengkap', 'Alamat'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}