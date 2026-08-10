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
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('influencer_id')->constrained()->onDelete('cascade');
            $table->string('platform'); // instagram, tiktok, youtube, facebook, x
            $table->string('handle');
            $table->string('url')->nullable();
            $table->unsignedBigInteger('followers')->default(0);
            $table->decimal('engagement_rate', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['influencer_id', 'platform', 'handle']);
            $table->index('platform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
