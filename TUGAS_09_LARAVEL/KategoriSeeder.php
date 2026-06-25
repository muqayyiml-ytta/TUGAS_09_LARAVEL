<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder {
    public function run() {
        Kategori::insert([
            ['nama_kategori' => 'Elektronik', 'keterangan' => 'Barang Elektronik'],
            ['nama_kategori' => 'Furniture', 'keterangan' => 'Perabotan'],
            ['nama_kategori' => 'Alat Kantor', 'keterangan' => 'ATK'],
        ]);
    }
}