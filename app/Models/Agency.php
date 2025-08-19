<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agency extends Model
{
   use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class, 'brand_agencies')
                    ->withTimestamps();
    }

    public function influencerRates(): HasMany
    {
        return $this->hasMany(InfluencerRate::class);
    }

    // Add these methods to get actual active relationships through influencer rates
    public function activeBrands()
    {
        return $this->belongsToMany(Brand::class, 'influencer_rates', 'agency_id', 'brand_id')
                    ->distinct();
    }

    public function activeBusinessUnits()
    {
        return $this->belongsToMany(BusinessUnit::class, 'influencer_rates', 'agency_id', 'business_unit_id')
                    ->distinct();
    }

    // Helper methods for counts
    public function getActiveBrandsCountAttribute()
    {
        return $this->activeBrands()->count();
    }

    public function getActiveBusinessUnitsCountAttribute()
    {
        return $this->activeBusinessUnits()->count();
    }

    public function getTotalBudgetAttribute()
    {
        return $this->influencerRates()->sum('total_amount');
    }
}