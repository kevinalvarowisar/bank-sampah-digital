<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deposit extends Model
{
    protected $fillable = [
        'user_id',
        'waste_category_id',
        'waste_category_name',
        'unit',
        'quantity',
        'points_per_unit',
        'total_points',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'points_per_unit' => 'integer',
            'total_points' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wasteCategory(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class);
    }
}