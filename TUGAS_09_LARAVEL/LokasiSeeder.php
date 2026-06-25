<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder {
    public function run() {
        Lokasi::insert([
            ['nama_lokasi' => 'Gudang Utama', 'keterangan' => 'Gudang Pusat'],
            ['nama_lokasi' => 'Ruang Lab', 'keterangan' => 'Laboratorium'],
            ['nama_lokasi' => 'Kantor', 'keterangan' => 'Ruang Administrasi'],
        ]);
    }
}