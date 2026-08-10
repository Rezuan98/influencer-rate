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
        Schema::table('deliverables', function (Blueprint $table) {
            $table->string('platform')->nullable()->after('type'); // facebook, instagram, tiktok, youtube
            $table->unsignedBigInteger('views')->nullable()->after('content_url');
            $table->unsignedBigInteger('reach')->nullable()->after('views');
            $table->unsignedBigInteger('likes')->nullable()->after('reach');
            $table->unsignedBigInteger('comments')->nullable()->after('likes');
            $table->unsignedBigInteger('shares')->nullable()->after('comments');

            $table->index('platform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliverables', function (Blueprint $table) {
            $table->dropIndex(['platform']);
            $table->dropColumn(['platform', 'views', 'reach', 'likes', 'comments', 'shares']);
        });
    }
};
