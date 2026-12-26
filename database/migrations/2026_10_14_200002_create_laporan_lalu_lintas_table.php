<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporan_lalu_lintas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_lalu_lintas')->onDelete('cascade');
            $table->string('nama_pelapor');
            $table->string('kontak_pelapor')->nullable();
            $table->string('lokasi_jalan');
            $table->text('keterangan');
            $table->integer('tingkat_kepadatan')->default(50);
            $table->string('status')->default('Menunggu Verifikasi');
            $table->date('tanggal_laporan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_lalu_lintas');
    }
};
