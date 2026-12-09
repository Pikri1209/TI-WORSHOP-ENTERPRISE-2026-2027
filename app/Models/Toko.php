<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    protected $fillable = [
        'user_id',
        'nama_toko',
        'foto_wajah',
        'foto_ktp',
        'ktp_status',
        'ktp_metadata',
        'status_verif',
    ];

    protected $casts = [
        'status_verif' => 'boolean',
        'ktp_metadata' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function produks() { return $this->hasMany(Produk::class); }
}