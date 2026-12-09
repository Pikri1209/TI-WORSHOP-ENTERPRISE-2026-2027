<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id',
        'tgl_pesan',
        'total_bayar',
        'metode_pembayaran',
        'nominal_dp',
        'sisa_bayar',
        'status_pembayaran',
        'bank_tujuan',
        'nomor_rekening',
        'atas_nama',
        'bukti_transfer',
        'bukti_uploaded_at',
        'payment_verified_at',
        'verified_by_role',
        'verified_by_name',
        'catatan_pembayaran',
        'nama_penerima',
        'no_hp',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'alamat_lengkap',
        'patokan',
        'catatan',
    ];

    protected $casts = [
        'bukti_uploaded_at' => 'datetime',
        'payment_verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    /**
     * Label metode pembayaran ramah pengguna
     */
    public function getMetodeLabelAttribute(): string
    {
        return match($this->metode_pembayaran) {
            'cod' => 'COD (Bayar di Tempat)',
            'cod_dp' => 'COD dengan DP 40%',
            default => 'Bayar Dahulu (Transfer Rekening)',
        };
    }

    /**
     * Daftar opsi status pembayaran/pengiriman yang didukung sistem.
     */
    public const STATUS_OPTIONS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_dp'         => 'Menunggu Transfer DP',
        'dp_dibayar'          => 'DP Terverifikasi (Sisa COD)',
        'menunggu_kurir'      => 'Siap Dikirim (COD Kurir)',
        'dikirim'             => 'Sedang Dikirim',
        'lunas'               => 'Lunas',
        'selesai'             => 'Selesai & Diterima',
    ];

    /**
     * Label status pembayaran
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_OPTIONS[$this->status_pembayaran] ?? 'Menunggu Pembayaran';
    }

    /**
     * Kelas badge Bootstrap untuk status transaksi agar konsisten di semua view.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status_pembayaran) {
            'lunas', 'selesai'     => 'bg-success-subtle text-success border border-success-subtle',
            'dikirim', 'dp_dibayar' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'menunggu_kurir'       => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            default                => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
        };
    }

    public function needsTransferProof(): bool
    {
        return in_array($this->metode_pembayaran, ['cod_dp', 'transfer'], true);
    }

    public function hasUploadedProof(): bool
    {
        return ! empty($this->bukti_transfer);
    }

    public function isPaymentVerified(): bool
    {
        return ! is_null($this->payment_verified_at);
    }

    /**
     * Ringkasan wilayah (Kecamatan, Kota/Kab, Provinsi, Kode Pos)
     */
    public function getWilayahRingkasAttribute(): string
    {
        $parts = array_filter([
            $this->kelurahan ? 'Kel. ' . $this->kelurahan : null,
            $this->kecamatan ? 'Kec. ' . $this->kecamatan : null,
            $this->kota,
            $this->provinsi,
        ]);

        $text = implode(', ', $parts);
        if ($this->kode_pos) {
            $text .= ($text ? ' ' : '') . $this->kode_pos;
        }
        return $text;
    }

    /**
     * Alamat pengiriman lengkap siap dibaca penjual & kurir
     */
    public function getAlamatTerformatAttribute(): string
    {
        if (! $this->alamat_lengkap && ! $this->kota) {
            return $this->catatan ?: 'Alamat standar terdaftar di akun';
        }

        $segments = array_filter([
            $this->alamat_lengkap,
            $this->wilayah_ringkas,
            $this->patokan ? 'Patokan: ' . $this->patokan : null,
        ]);

        return implode(' | ', $segments);
    }

    /**
     * Teks label paket siap salin (copy-paste) untuk penjual saat mengirim via ekspedisi
     */
    public function getLabelPengirimanAttribute(): string
    {
        $penerima = $this->nama_penerima ?: ($this->user->name ?? 'Pembeli');
        $lines = [
            'Penerima: ' . $penerima,
            'No. HP/WA: ' . ($this->no_hp ?: '-'),
            'Alamat: ' . ($this->alamat_lengkap ?: ($this->catatan ?: '-')),
        ];
        if ($this->wilayah_ringkas) {
            $lines[] = 'Wilayah: ' . $this->wilayah_ringkas;
        }
        if ($this->patokan) {
            $lines[] = 'Patokan: ' . $this->patokan;
        }
        if ($this->catatan) {
            $lines[] = 'Catatan: ' . $this->catatan;
        }
        return implode("\n", $lines);
    }
}