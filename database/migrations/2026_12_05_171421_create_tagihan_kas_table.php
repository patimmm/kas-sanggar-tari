<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tagihan_kas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('periode', 7);
            $table->unsignedBigInteger('nominal');
            $table->enum('status', ['Belum bayar', 'Menunggu verifikasi', 'Lunas'])->default('Belum bayar');
            $table->enum('metode_pembayaran', ['Transfer Bank', 'QRIS', 'Virtual Account'])->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_kas');
    }
};