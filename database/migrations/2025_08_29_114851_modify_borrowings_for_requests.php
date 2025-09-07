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
        Schema::table('borrowings', function (Blueprint $table) {
            // Modify the status column to include 'pending' and 'rejected'
            $table->enum('status', ['pending', 'borrowed', 'rejected', 'returned', 'overdue'])
                  ->default('pending')->change();

            // Make issue_date and due_date nullable as they are set on approval
            $table->timestamp('issue_date')->nullable()->change();
            $table->timestamp('due_date')->nullable()->change();

            // Add a notes column for librarians to add rejection reasons
            $table->text('librarian_notes')->nullable()->after('late_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            // Revert status column to its original state
             $table->enum('status', ['borrowed', 'returned', 'overdue'])
                  ->default('borrowed')->change();

            // Revert issue_date and due_date to not be nullable
            $table->timestamp('issue_date')->nullable(false)->change();
            $table->timestamp('due_date')->nullable(false)->change();

            // Drop the notes column
            $table->dropColumn('librarian_notes');
        });
    }
};