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
        Schema::create('deliverables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('influencer_rate_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('type'); // post, reel, story, video, live
            $table->string('status')->default('pending'); // pending, in_progress, submitted, published, rejected
            $table->date('due_date')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('content_url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliverables');
    }
};
