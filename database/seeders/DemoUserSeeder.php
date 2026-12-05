<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $accounts = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin.demo@sampahku.test',
                'phone' => '081200000001',
                'customer_code' => null,
                'password' => 'AdminDemo123!',
            ],
            [
                'name' => 'Bu Sari',
                'email' => 'sari.demo@sampahku.test',
                'phone' => '081200000002',
                'customer_code' => 'SK-DEMO',
                'password' => 'SariDemo123!',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);

            if ($user->exists) {
                continue;
            }

            $account['password'] = Hash::make($account['password']);
            $user->forceFill($account)->save();
        }
    }
}