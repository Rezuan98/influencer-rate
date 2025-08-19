<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class, 'bu_brands')
                    ->withTimestamps();
    }

    public function influencerRates(): HasMany
    {
        return $this->hasMany(InfluencerRate::class);
    }

    // Add this method to get brands through influencer rates
    public function activeBrands()
    {
        return $this->belongsToMany(Brand::class, 'influencer_rates', 'business_unit_id', 'brand_id')
                    ->distinct();
    }

    // Helper method to get active brand count
    public function getActiveBrandsCountAttribute()
    {
        return $this->activeBrands()->count();
    }

    // Helper method to get total budget
    public function getTotalBudgetAttribute()
    {
        return $this->influencerRates()->sum('total_amount');
    }
}