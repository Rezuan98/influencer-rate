<?php

namespace App\Models;

use App\Models\Scopes\AgencyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deliverable extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new AgencyScope('influencer_rate_id', 'influencer_rates'));
    }

    protected $fillable = [
        'influencer_rate_id',
        'title',
        'type',
        'platform',
        'status',
        'due_date',
        'published_at',
        'content_url',
        'views',
        'reach',
        'likes',
        'comments',
        'shares',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'published_at' => 'datetime',
        'views' => 'integer',
        'reach' => 'integer',
        'likes' => 'integer',
        'comments' => 'integer',
        'shares' => 'integer',
    ];

    public function getEngagementAttribute(): int
    {
        return (int) $this->likes + (int) $this->comments + (int) $this->shares;
    }

    public function influencerRate(): BelongsTo
    {
        return $this->belongsTo(InfluencerRate::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOverdue($query)
    {
        return $query->whereDate('due_date', '<', now())
                     ->whereNotIn('status', ['published', 'rejected']);
    }
}
