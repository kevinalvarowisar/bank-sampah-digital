<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WasteCategory extends Model
{
    protected $fillable = [
        'name',
        'material_group',
        'unit',
        'points_per_unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'points_per_unit' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}