<?php

namespace App\Models;

use App\Models\Scopes\AgencyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new AgencyScope('influencer_rate_id', 'influencer_rates'));
    }

    protected $fillable = [
        'influencer_rate_id',
        'amount',
        'status',
        'method',
        'reference',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'date',
    ];

    public function influencerRate(): BelongsTo
    {
        return $this->belongsTo(InfluencerRate::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}
