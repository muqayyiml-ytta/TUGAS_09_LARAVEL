<?php
namespace App\Http\Controllers;
use App\Models\Satuan;

class SatuanController extends Controller {
    public function index() {
        $data = Satuan::all();
        return view('satuan.index', compact('data'));
    }
}