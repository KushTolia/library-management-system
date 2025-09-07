<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This will make the 'issued_by' column nullable.
     */
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            // Allow the 'issued_by' column to be NULL
            $table->unsignedBigInteger('issued_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     * This will revert the column to its original state.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            // Revert 'issued_by' to not being nullable
            $table->unsignedBigInteger('issued_by')->nullable(false)->change();
        });
    }
};