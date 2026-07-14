<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE materials
            MODIFY stock DECIMAL(12,4) NOT NULL DEFAULT 0
        ");

        DB::statement("
            ALTER TABLE materials
            MODIFY min_stock DECIMAL(12,4) NOT NULL DEFAULT 5
        ");

        DB::statement("
            ALTER TABLE material_menu
            MODIFY quantity DECIMAL(12,4) NOT NULL DEFAULT 0
        ");

        DB::statement("
            ALTER TABLE stock_transactions
            MODIFY quantity DECIMAL(12,4) NOT NULL DEFAULT 0
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE materials
            MODIFY stock INT NOT NULL DEFAULT 0
        ");

        DB::statement("
            ALTER TABLE materials
            MODIFY min_stock INT NOT NULL DEFAULT 5
        ");

        DB::statement("
            ALTER TABLE material_menu
            MODIFY quantity DECIMAL(10,2) NOT NULL DEFAULT 0
        ");

        DB::statement("
            ALTER TABLE stock_transactions
            MODIFY quantity INT NOT NULL
        ");
    }
};