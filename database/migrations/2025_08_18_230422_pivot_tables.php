<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create bu_brands pivot table (Business Units <-> Brands)
        Schema::create('bu_brands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_unit_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['business_unit_id', 'brand_id']);
        });

        // Create brand_agencies pivot table (Brands <-> Agencies)
        Schema::create('brand_agencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['brand_id', 'agency_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('brand_agencies');
        Schema::dropIfExists('bu_brands');
    }
};