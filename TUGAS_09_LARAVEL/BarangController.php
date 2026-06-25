<?php
namespace App\Http\Controllers;
use App\Models\Barang;

class BarangController extends Controller {
    public function index() {
        // Mengambil data barang beserta relasinya
        $data = Barang::with(['kategori', 'satuan', 'lokasi'])->get();
        return view('barang.index', compact('data'));
    }
}