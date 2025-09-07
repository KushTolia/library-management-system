<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This SQL command modifies the 'status' column to include all necessary options.
        // It ensures both 'pending' and 'reserved' are valid.
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('pending', 'reserved', 'borrowed', 'rejected', 'returned', 'overdue') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This reverts the column to its previous state if you ever need to roll back.
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('reserved', 'borrowed', 'rejected', 'returned', 'overdue') NOT NULL DEFAULT 'reserved'");
    }
};