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
    Schema::create('stock_transactions', function (Blueprint $table) {
        $table->id();
        // Menyambungkan transaksi dengan tabel materials
        $table->foreignId('material_id')->constrained()->cascadeOnDelete();
        // Jenis transaksi: masuk atau keluar
        $table->enum('type', ['masuk', 'keluar']);
        // Jumlah barangnya
        $table->integer('quantity');
        // Keterangan (misal: "Beli di pasar", atau "Tumpah")
        $table->string('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
