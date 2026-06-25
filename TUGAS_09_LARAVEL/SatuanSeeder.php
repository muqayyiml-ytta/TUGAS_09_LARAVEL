<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Satuan;

class SatuanSeeder extends Seeder {
    public function run() {
        Satuan::insert([
            ['nama_satuan' => 'pcs', 'keterangan' => 'Pieces'],
            ['nama_satuan' => 'unit', 'keterangan' => 'Unit Barang'],
            ['nama_satuan' => 'buah', 'keterangan' => 'Per Buah'],
        ]);
    }
}