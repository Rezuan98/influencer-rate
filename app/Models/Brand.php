<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function businessUnits(): BelongsToMany
    {
        return $this->belongsToMany(BusinessUnit::class, 'bu_brands')
                    ->withTimestamps();
    }

    public function agencies(): BelongsToMany
    {
        return $this->belongsToMany(Agency::class, 'brand_agencies')
                    ->withTimestamps();
    }

    public function influencerRates(): HasMany
    {
        return $this->hasMany(InfluencerRate::class);
    }

    // Add these methods to get actual active relationships through influencer rates
    public function activeBusinessUnits()
    {
        return $this->belongsToMany(BusinessUnit::class, 'influencer_rates', 'brand_id', 'business_unit_id')
                    ->distinct();
    }

    public function activeAgencies()
    {
        return $this->belongsToMany(Agency::class, 'influencer_rates', 'brand_id', 'agency_id')
                    ->distinct();
    }

    // Helper methods for counts
    public function getActiveBusinessUnitsCountAttribute()
    {
        return $this->activeBusinessUnits()->count();
    }

    public function getActiveAgenciesCountAttribute()
    {
        return $this->activeAgencies()->count();
    }

    public function getTotalBudgetAttribute()
    {
        return $this->influencerRates()->sum('total_amount');
    }
}