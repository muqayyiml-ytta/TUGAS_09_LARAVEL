<?php
namespace App\Http\Controllers;
use App\Models\Lokasi;

class LokasiController extends Controller {
    public function index() {
        $data = Lokasi::all();
        return view('lokasi.index', compact('data'));
    }
}