<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan_jasa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_jasa')->onDelete('cascade');
            $table->string('nama_pemesan');
            $table->string('kontak_pemesan')->nullable();
            $table->string('lokasi_alamat');
            $table->text('keterangan');
            $table->integer('estimasi_tarif')->default(50000);
            $table->string('status')->default('Menunggu Konfirmasi');
            $table->date('tanggal_pesanan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan_jasa');
    }
};
