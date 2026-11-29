<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * يجب تعيين SEED_USER_PASSWORD في .env
     */
    public function run(): void
    {
        $password = env('SEED_USER_PASSWORD');

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException('Set SEED_USER_PASSWORD before running this seeder.');
        }

        User::updateOrCreate(
            ['email' => 'Banihani.admin@tameni.com'],
            [
                'name' => 'Mohamed Emad',
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ User seeded: Banihani.admin@tameni.com');
        $this->command->warn('⚠️  Set SEED_USER_PASSWORD in .env');
    }
}
