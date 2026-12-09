<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('nama_penerima', 150)->nullable()->after('atas_nama');
            $table->string('no_hp', 30)->nullable()->after('nama_penerima');
            $table->string('provinsi', 100)->nullable()->after('no_hp');
            $table->string('kota', 100)->nullable()->after('provinsi');
            $table->string('kecamatan', 100)->nullable()->after('kota');
            $table->string('kelurahan', 100)->nullable()->after('kecamatan');
            $table->string('kode_pos', 15)->nullable()->after('kelurahan');
            $table->text('alamat_lengkap')->nullable()->after('kode_pos');
            $table->string('patokan', 255)->nullable()->after('alamat_lengkap');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'nama_penerima',
                'no_hp',
                'provinsi',
                'kota',
                'kecamatan',
                'kelurahan',
                'kode_pos',
                'alamat_lengkap',
                'patokan',
            ]);
        });
    }
};
