<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tabel Menu Minuman
        Schema::create('kopis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->integer('harga');
            $table->text('deskripsi');
            $table->timestamps();
        });

        // Tabel Data Transaksi Pesanan
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('meja');
            $table->text('detail_pesanan'); // Format string JSON
            $table->integer('total_harga');
            $table->string('metode_pembayaran');
            $table->string('status')->default('Belum Bayar');
            $table->string('snap_token')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('kopis');
    }
};
