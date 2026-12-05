<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Botol PET bersih', 'material_group' => 'Plastik', 'unit' => 'kg', 'points_per_unit' => 30],
            ['name' => 'Gelas plastik PP', 'material_group' => 'Plastik', 'unit' => 'kg', 'points_per_unit' => 25],
            ['name' => 'Kardus', 'material_group' => 'Kertas', 'unit' => 'kg', 'points_per_unit' => 15],
            ['name' => 'HVS / kertas putih', 'material_group' => 'Kertas', 'unit' => 'kg', 'points_per_unit' => 20],
            ['name' => 'Kaleng aluminium', 'material_group' => 'Logam', 'unit' => 'kg', 'points_per_unit' => 100],
            ['name' => 'Botol kaca utuh', 'material_group' => 'Kaca', 'unit' => 'pcs', 'points_per_unit' => 3],
        ];

        foreach ($categories as $category) {
            WasteCategory::firstOrCreate(
                ['name' => $category['name']],
                $category,
            );
        }
    }
}