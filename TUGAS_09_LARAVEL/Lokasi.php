<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasis';
    protected $guarded = ['id'];

    public function barangs() {
        return $this->hasMany(Barang::class, 'id_lokasi');
    }
}