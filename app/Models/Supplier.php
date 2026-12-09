<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['nama_mitra', 'kontak_hp', 'alamat_gudang'];

    public function barangMasuks() { return $this->hasMany(BarangMasuk::class); }
}