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
    Schema::table('productions', function (Blueprint $table) {
        $table->integer('target_porsi')->default(0)->after('quantity_product');
        $table->integer('realisasi_porsi')->nullable()->after('target_porsi');
        $table->decimal('toleransi_persen', 5, 2)->default(2)->after('realisasi_porsi');
        $table->text('catatan_waste')->nullable()->after('toleransi_persen');
    });
}

   public function down(): void
{
    Schema::table('productions', function (Blueprint $table) {
        $table->dropColumn(['target_porsi', 'realisasi_porsi', 'toleransi_persen', 'catatan_waste']);
    });
}
};