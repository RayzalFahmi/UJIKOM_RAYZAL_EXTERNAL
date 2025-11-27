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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin')->constrained('users')->onDelete('cascade');
            $table->foreignId('nama_barang')->constrained('barangs')->onDelete('cascade');
            $table->integer('harga');
            $table->integer('jumlah');
            $table->decimal('total', 10, 2);
            $table->date('tanggal');
            $table->decimal('diskon', 5, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
              // Menambahkan kolom metode_pembayaran
            $table->enum('metode_pembayaran', ['transfer_bank', 'transfer_ewallet', 'tunai']); // Opsi metode pembayaran
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
