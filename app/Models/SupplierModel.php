<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierModel extends Model
{
    protected $table = 'm_supplier'; // Sesuaikan dengan nama tabel di database Anda
    protected $primaryKey = 'supplier_id'; // WAJIB karena primary key Anda bukan 'id'

    protected $fillable = [
        'supplier_kode',
        'supplier_nama',
        'supplier_alamat'
    ];
}