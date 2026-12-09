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
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('metode_pembayaran')->default('transfer')->after('total_bayar'); // 'transfer' atau 'cod_dp'
            $table->decimal('nominal_dp', 12, 2)->default(0)->after('metode_pembayaran');
            $table->decimal('sisa_bayar', 12, 2)->default(0)->after('nominal_dp');
            $table->string('status_pembayaran')->default('menunggu_pembayaran')->after('sisa_bayar'); // 'menunggu_pembayaran', 'menunggu_dp', 'dp_dibayar', 'lunas'
            $table->string('bank_tujuan')->nullable()->after('status_pembayaran'); // BCA, MANDIRI, BRI
            $table->string('nomor_rekening')->nullable()->after('bank_tujuan');
            $table->string('atas_nama')->nullable()->after('nomor_rekening');
            $table->text('catatan')->nullable()->after('atas_nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'nominal_dp',
                'sisa_bayar',
                'status_pembayaran',
                'bank_tujuan',
                'nomor_rekening',
                'atas_nama',
                'catatan'
            ]);
        });
    }
};
