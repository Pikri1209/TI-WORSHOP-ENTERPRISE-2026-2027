<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tokos', function (Blueprint $table) {
            $table->string('foto_ktp')->nullable()->after('foto_wajah')
                ->comment('Path foto KTP asli penjual di storage privat');
            $table->string('ktp_status', 40)->nullable()->after('foto_ktp')
                ->comment('Status hasil verifikasi keaslian KTP');
            $table->text('ktp_metadata')->nullable()->after('ktp_status')
                ->comment('Ringkasan metrik pengecekan KTP asli');
        });
    }

    public function down(): void
    {
        Schema::table('tokos', function (Blueprint $table) {
            $table->dropColumn(['foto_ktp', 'ktp_status', 'ktp_metadata']);
        });
    }
};
