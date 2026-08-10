<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function influencerRates(): HasMany
    {
        return $this->hasMany(InfluencerRate::class);
    }

    public function deliverables(): HasManyThrough
    {
        return $this->hasManyThrough(Deliverable::class, InfluencerRate::class);
    }

    public function influencers()
    {
        return $this->belongsToMany(Influencer::class, 'influencer_rates')
                    ->withPivot(['total_amount', 'content_overview']);
    }
}

