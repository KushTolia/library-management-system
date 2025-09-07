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
        // STEP 1: Widen the ENUM to temporarily allow BOTH 'pending' and 'reserved'.
        // This makes 'reserved' a valid option for the upcoming update.
        Schema::table('borrowings', function (Blueprint $table) {
            $table->enum('status', ['pending', 'reserved', 'borrowed', 'rejected', 'returned', 'overdue'])
                  ->change();
        });

        // STEP 2: Now that 'reserved' is a valid option, update the existing data.
        DB::table('borrowings')
            ->where('status', 'pending')
            ->update(['status' => 'reserved']);

        // STEP 3: Finally, change the column to its final state, removing 'pending'.
        Schema::table('borrowings', function (Blueprint $table) {
            $table->enum('status', ['reserved', 'borrowed', 'rejected', 'returned', 'overdue'])
                  ->default('reserved')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // To reverse, we do the same process in the opposite order.

        // STEP 1: Widen the ENUM to allow both 'pending' and 'reserved' again.
        Schema::table('borrowings', function (Blueprint $table) {
            $table->enum('status', ['pending', 'reserved', 'borrowed', 'rejected', 'returned', 'overdue'])
                  ->change();
        });

        // STEP 2: Now update the data from 'reserved' back to 'pending'.
        DB::table('borrowings')
            ->where('status', 'reserved')
            ->update(['status' => 'pending']);
        
        // STEP 3: Revert the column to its original state, removing 'reserved'.
        Schema::table('borrowings', function (Blueprint $table) {
            $table->enum('status', ['pending', 'borrowed', 'rejected', 'returned', 'overdue'])
                  ->default('pending')->change();
        });
    }
};