<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('influencer_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_unit_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('influencer_id')->constrained()->onDelete('cascade');
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
           
            $table->text('content_overview');
             $table->decimal('total_amount', 12, 2);
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('business_unit_id');
            $table->index('brand_id');
            $table->index('agency_id');
            $table->index('influencer_id');
            $table->index('campaign_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('influencer_rates');
    }
};