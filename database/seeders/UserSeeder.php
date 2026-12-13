<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $prod = app()->environment('production');
        $adminPass = env('ADMIN_PASSWORD') ?: ($prod ? null : 'password123');

        if (! $adminPass) {
            $this->command->warn('Production: set ADMIN_PASSWORD di .env. Seeder dilewati.');
            return;
        }

        $admin = User::firstOrNew(['username' => env('ADMIN_USERNAME', 'admin')]);
        $admin->forceFill([
            'name' => 'Admin Bersemint', 'email' => env('ADMIN_EMAIL', 'admin@bersemint.test'),
            'password' => Hash::make($adminPass), 'role' => User::ROLE_ADMIN,
        ])->save();

        if (! $prod) {   // customer contoh hanya untuk lokal/staging
            $c = User::firstOrNew(['username' => 'customer']);
            $c->forceFill([
                'name' => 'Customer Contoh', 'email' => 'customer@bersemint.test',
                'password' => Hash::make('password123'), 'role' => User::ROLE_CUSTOMER,
            ])->save();
        }
    }
}
