<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('bukti_transfer')->nullable()->after('atas_nama')
                ->comment('Path file foto bukti transfer DP / pelunasan di storage privat');
            $table->timestamp('bukti_uploaded_at')->nullable()->after('bukti_transfer');
            $table->timestamp('payment_verified_at')->nullable()->after('bukti_uploaded_at');
            $table->string('verified_by_role', 20)->nullable()->after('payment_verified_at');
            $table->string('verified_by_name', 120)->nullable()->after('verified_by_role');
            $table->string('catatan_pembayaran', 255)->nullable()->after('verified_by_name');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'bukti_transfer',
                'bukti_uploaded_at',
                'payment_verified_at',
                'verified_by_role',
                'verified_by_name',
                'catatan_pembayaran',
            ]);
        });
    }
};
