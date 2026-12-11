<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kas_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_organisasi')->default('Sanggar Tari Sekar Budaya');
            $table->unsignedBigInteger('nominal_bulanan')->default(35000);
            $table->string('info_rekening')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_settings');
    }
};