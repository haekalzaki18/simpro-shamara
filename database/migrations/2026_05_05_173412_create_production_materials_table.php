<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_materials', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel productions
            $table->foreignId('production_id')->constrained()->cascadeOnDelete();
            // Menghubungkan ke tabel materials
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            // Kolom untuk menyimpan jumlah yang digunakan
            $table->decimal('quantity', 15, 4); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_materials');
    }
};