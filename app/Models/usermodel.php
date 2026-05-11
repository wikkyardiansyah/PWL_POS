<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Import ini
use Illuminate\Notifications\Notifiable;

class UserModel extends Authenticatable // Ubah extends-nya di sini
{
    use Notifiable;

    protected $table = 'm_user'; // Nama tabel di database kamu
    protected $primaryKey = 'user_id'; // Nama primary key tabel kamu

    // Tambahkan field yang boleh diisi (mass assignable)
    protected $fillable = ['level_id', 'username', 'nama', 'password'];

    // Sembunyikan password saat data dipanggil
    protected $hidden = ['password'];
}