<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->string('tahun_produksi')->nullable()->after('kode_oem');
            $table->string('kondisi_part')->nullable()->after('tahun_produksi');
            $table->string('status_cek_nomor')->nullable()->after('status_verif');
            $table->string('status_cek_fisik')->nullable()->after('status_cek_nomor');
            $table->text('catatan_verifikasi')->nullable()->after('status_cek_fisik');
            $table->timestamp('verified_at')->nullable()->after('catatan_verifikasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn([
                'tahun_produksi',
                'kondisi_part',
                'status_cek_nomor',
                'status_cek_fisik',
                'catatan_verifikasi',
                'verified_at',
            ]);
        });
    }
};
