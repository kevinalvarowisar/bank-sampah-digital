<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoTransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $this->call([
            DemoUserSeeder::class,
            WasteCategorySeeder::class,
            RewardItemSeeder::class,
        ]);

        DB::transaction(function (): void {
            $customer = User::query()
                ->where('email', 'sari.demo@sampahku.test')
                ->where('role', 'nasabah')
                ->lockForUpdate()
                ->firstOrFail();

            $hasDeposits = Deposit::query()->where('user_id', $customer->id)->exists();
            $hasRedemptions = Redemption::query()->where('user_id', $customer->id)->exists();

            if ($hasDeposits || $hasRedemptions || (int) $customer->points_balance !== 0) {
                $this->command?->warn('Data transaksi demo dilewati karena akun Bu Sari sudah memiliki riwayat atau saldo.');

                return;
            }

            $category = WasteCategory::query()
                ->where('name', 'Botol PET bersih')
                ->where('unit', 'kg')
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $item = RewardItem::query()
                ->where('name', 'Beras 1 kg')
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $depositQuantity = 5;
            $depositPoints = $depositQuantity * $category->points_per_unit;
            $redeemedPoints = (int) $item->points_cost;

            if ($item->stock < 1 || $depositPoints < $redeemedPoints) {
                throw new RuntimeException('Stok atau tarif katalog saat ini tidak mendukung skenario transaksi demo.');
            }

            Deposit::create([
                'user_id' => $customer->id,
                'waste_category_id' => $category->id,
                'waste_category_name' => $category->name,
                'unit' => $category->unit,
                'quantity' => $depositQuantity,
                'points_per_unit' => $category->points_per_unit,
                'total_points' => $depositPoints,
            ]);

            Redemption::create([
                'user_id' => $customer->id,
                'reward_item_id' => $item->id,
                'reward_item_name' => $item->name,
                'points_cost' => $redeemedPoints,
                'quantity' => 1,
                'total_points' => $redeemedPoints,
            ]);

            $customer->increment('points_balance', $depositPoints - $redeemedPoints);
            $item->decrement('stock', 1);
        }, 3);
    }
}