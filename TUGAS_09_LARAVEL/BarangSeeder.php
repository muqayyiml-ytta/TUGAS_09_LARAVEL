<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder {
    public function run() {
        Barang::insert([
            ['kode_barang' => 'BRG001', 'nama_barang' => 'Laptop', 'id_kategori' => 1, 'id_satuan' => 2, 'id_lokasi' => 1, 'jumlah' => 5],
            ['kode_barang' => 'BRG002', 'nama_barang' => 'Meja', 'id_kategori' => 2, 'id_satuan' => 2, 'id_lokasi' => 2, 'jumlah' => 10],
            ['kode_barang' => 'BRG003', 'nama_barang' => 'Printer', 'id_kategori' => 3, 'id_satuan' => 3, 'id_lokasi' => 3, 'jumlah' => 2],
        ]);
    }
}