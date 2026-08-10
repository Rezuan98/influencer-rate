<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('agency')->after('email'); // admin, agency
            $table->foreignId('agency_id')->nullable()->after('role')->constrained()->nullOnDelete();

            $table->index('role');
        });

        // Everyone who existed before agency accounts were introduced is an admin.
        DB::table('users')->update(['role' => 'admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'agency_id']);
        });
    }
};
