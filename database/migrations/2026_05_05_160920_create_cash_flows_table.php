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
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis', ['Pemasukan', 'Pengeluaran']); // Kunci untuk memisah uang masuk & keluar
            $table->string('keterangan'); // Misal: "Bayar Listrik", "DP Pesanan Roti Agung"
            $table->decimal('nominal', 15, 2); // Kapasitas angka besar sampai triliunan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
    }
};
