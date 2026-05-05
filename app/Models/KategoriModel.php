<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriModel extends Model
{
    protected $table = 'm_kategori';
    protected $primaryKey = 'kategori_id';

    // TAMBAHKAN INI: Agar kolom bisa diisi (Mass Assignment)
    protected $fillable = ['kategori_kode', 'kategori_nama'];
}