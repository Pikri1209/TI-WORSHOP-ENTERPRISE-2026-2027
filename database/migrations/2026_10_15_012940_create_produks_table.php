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
       Schema::create('produks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('toko_id')->constrained()->cascadeOnDelete();
    $table->string('nama_part');
    $table->string('kode_oem');
    $table->text('deskripsi')->nullable();
    $table->decimal('harga', 12, 2);
    $table->unsignedInteger('stok')->default(0);
    $table->string('gambar')->nullable();
    $table->boolean('status_verif')->default(false);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
