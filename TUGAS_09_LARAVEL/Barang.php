<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';
    protected $guarded = ['id'];

    public function kategori() {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
    public function satuan() {
        return $this->belongsTo(Satuan::class, 'id_satuan');
    }
    public function lokasi() {
        return $this->belongsTo(Lokasi::class, 'id_lokasi');
    }
}