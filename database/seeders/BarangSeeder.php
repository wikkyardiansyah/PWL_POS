<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barang = [
            ['barang_kode' => 'B001', 'barang_nama' => 'Beras Premium 5kg', 'harga_beli' => 60000, 'harga_jual' => 65000, 'kategori_id' => 1],
            ['barang_kode' => 'B002', 'barang_nama' => 'Gula Pasir 1kg', 'harga_beli' => 14000, 'harga_jual' => 16000, 'kategori_id' => 1],
            ['barang_kode' => 'B003', 'barang_nama' => 'Minyak Goreng 2L', 'harga_beli' => 32000, 'harga_jual' => 35000, 'kategori_id' => 1],
            ['barang_kode' => 'B004', 'barang_nama' => 'Telur Ayam 1kg', 'harga_beli' => 24000, 'harga_jual' => 27000, 'kategori_id' => 1],
            ['barang_kode' => 'B005', 'barang_nama' => 'Mie Instan Goreng', 'harga_beli' => 2800, 'harga_jual' => 3500, 'kategori_id' => 1],
            ['barang_kode' => 'B006', 'barang_nama' => 'Kopi Bubuk 165gr', 'harga_beli' => 10000, 'harga_jual' => 12500, 'kategori_id' => 1],
            ['barang_kode' => 'B007', 'barang_nama' => 'Teh Celup Kotak', 'harga_beli' => 5000, 'harga_jual' => 6500, 'kategori_id' => 1],
            ['barang_kode' => 'B008', 'barang_nama' => 'Susu Kental Manis', 'harga_beli' => 11000, 'harga_jual' => 13000, 'kategori_id' => 1],
            ['barang_kode' => 'B009', 'barang_nama' => 'Garam Dapur', 'harga_beli' => 2000, 'harga_jual' => 3000, 'kategori_id' => 1],
            ['barang_kode' => 'B010', 'barang_nama' => 'Sabun Mandi Batang', 'harga_beli' => 4000, 'harga_jual' => 5500, 'kategori_id' => 1],
            ['barang_kode' => 'B011', 'barang_nama' => 'Shampoo Sachet', 'harga_beli' => 1000, 'harga_jual' => 1500, 'kategori_id' => 1],
            ['barang_kode' => 'B012', 'barang_nama' => 'Pasta Gigi 190gr', 'harga_beli' => 12000, 'harga_jual' => 15000, 'kategori_id' => 1],
            ['barang_kode' => 'B013', 'barang_nama' => 'Deterjen Bubuk 800gr', 'harga_beli' => 18000, 'harga_jual' => 21000, 'kategori_id' => 1],
            ['barang_kode' => 'B014', 'barang_nama' => 'Pembersih Lantai', 'harga_beli' => 15000, 'harga_jual' => 18000, 'kategori_id' => 1],
            ['barang_kode' => 'B015', 'barang_nama' => 'Kecap Manis Botol', 'harga_beli' => 9000, 'harga_jual' => 11000, 'kategori_id' => 1],
        ];

        DB::table('m_barang')->insert($barang);
    }
}