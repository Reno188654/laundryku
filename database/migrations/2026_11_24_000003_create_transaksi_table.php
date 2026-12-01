<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('id_transaksi');
            $table->string('no_nota', 20)->unique();
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_layanan');
            $table->unsignedInteger('id_user')->nullable();
            $table->date('tgl_masuk');
            $table->decimal('jumlah', 6, 1);
            $table->integer('total_harga');
            $table->enum('antar_jemput', ['Tidak', 'Ya'])->default('Tidak');
            $table->enum('status_cucian', ['Proses', 'Selesai', 'Diambil'])->default('Proses');
            $table->enum('status_bayar', ['Belum', 'Lunas'])->default('Belum');
            $table->string('catatan', 100)->nullable();
            $table->timestamps();

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->onDelete('cascade');
            $table->foreign('id_layanan')->references('id_layanan')->on('layanan')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
