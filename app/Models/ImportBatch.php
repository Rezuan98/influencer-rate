<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportBatch extends Model
{
    use HasFactory;

    public const TYPE_CAMPAIGN_DATA = 'campaign_data';

    public const TYPE_SOCIAL_ACCOUNTS = 'social_accounts';

    protected $fillable = [
        'user_id',
        'agency_id',
        'type',
        'original_name',
        'path',
        'status',
        'row_count',
        'valid_row_count',
        'error_count',
        'summary',
        'committed_at',
    ];

    protected $casts = [
        'summary' => 'array',
        'committed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_SOCIAL_ACCOUNTS
            ? 'Influencer social accounts'
            : 'Campaign data';
    }
}
