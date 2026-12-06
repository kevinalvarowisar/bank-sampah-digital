<?php

namespace Database\Seeders;

use App\Models\RewardItem;
use Illuminate\Database\Seeder;

class RewardItemSeeder extends Seeder
{
    public function run(): void
    {
        RewardItem::firstOrCreate(
            ['name' => 'Beras 1 kg'],
            [
                'points_cost' => 140,
                'stock' => 20,
                'is_active' => true,
            ],
        );
    }
}