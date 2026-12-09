<?php

namespace App\Models;

use App\Support\ImageHelper;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'toko_id',
        'nama_part',
        'kode_oem',
        'tahun_produksi',
        'kondisi_part',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'status_verif',
        'status_cek_nomor',
        'status_cek_fisik',
        'catatan_verifikasi',
        'verified_at',
    ];

    protected $casts = [
        'status_verif' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function toko() { return $this->belongsTo(Toko::class); }
    public function barangMasuks() { return $this->hasMany(BarangMasuk::class); }

    public function getThumbUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }
        $thumbRel = ImageHelper::thumbRelativePath($this->gambar);
        if ($thumbRel && is_file(public_path('storage/' . $thumbRel))) {
            return asset('storage/' . $thumbRel);
        }
        return asset('storage/' . $this->gambar);
    }

    public function getHdUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }
        $hdRel = ImageHelper::hdRelativePath($this->gambar);
        if ($hdRel && is_file(public_path('storage/' . $hdRel))) {
            return asset('storage/' . $hdRel);
        }
        return $this->thumb_url;
    }
}