<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';      // sesuaikan dengan nama tabel
    protected $primaryKey = 'NIK';  // sesuaikan
    public $incrementing = false;   // jika NIK bukan auto-increment
    protected $keyType = 'string';  // atau 'int' sesuai kolom

    protected $fillable = [
        'NIK','Nama_Lengkap','Email','Password',
        'Foto_KTP','Foto_Profil','Status_Akun','Kode_OTP'
    ];

    protected $hidden = ['Password','Kode_OTP'];
}
