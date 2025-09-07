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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('phone_number', 20)->after('email');
            $table->text('address')->nullable()->after('phone_number');
            $table->boolean('can_borrow')->default(true)->after('address');
            $table->string('state')->nullable()->after('can_borrow');
            $table->string('city')->nullable()->after('state');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn(['phone_number', 'address', 'can_borrow', 'state', 'city']);
        });
    }
};
