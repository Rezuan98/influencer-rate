<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Influencer extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function influencerRates(): HasMany
    {
        return $this->hasMany(InfluencerRate::class);
    }

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'influencer_rates')
                    ->withPivot(['total_amount', 'content_overview']);
    }
}