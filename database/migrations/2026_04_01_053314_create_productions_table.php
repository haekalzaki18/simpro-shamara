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
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            
            $table->date('production_date');
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('quantity_product');
            
            // KITA GANTI BAGIAN INI:
            $table->json('materials'); // Kolom ajaib untuk menyimpan banyak bahan sekaligus
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
