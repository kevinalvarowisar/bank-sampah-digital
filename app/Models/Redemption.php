<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Redemption extends Model
{
    protected $fillable = [
        'user_id',
        'reward_item_id',
        'reward_item_name',
        'points_cost',
        'quantity',
        'total_points',
    ];

    protected function casts(): array
    {
        return [
            'points_cost' => 'integer',
            'quantity' => 'integer',
            'total_points' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rewardItem(): BelongsTo
    {
        return $this->belongsTo(RewardItem::class);
    }
}