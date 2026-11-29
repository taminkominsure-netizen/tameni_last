<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * إنشاء حسابات Admin
     * يجب تعيين كلمات المرور في .env:
     * ADMIN_SUPER_PASSWORD, ADMIN_MANAGER_PASSWORD, ADMIN_VIEWER_PASSWORD
     */
    public function run(): void
    {
        $superPassword = env('ADMIN_SUPER_PASSWORD');
        $managerPassword = env('ADMIN_MANAGER_PASSWORD');
        $viewerPassword = env('ADMIN_VIEWER_PASSWORD');

        if (
            ! is_string($superPassword) || trim($superPassword) === ''
            || ! is_string($managerPassword) || trim($managerPassword) === ''
            || ! is_string($viewerPassword) || trim($viewerPassword) === ''
        ) {
            throw new RuntimeException(
                'Set ADMIN_SUPER_PASSWORD, ADMIN_MANAGER_PASSWORD, and ADMIN_VIEWER_PASSWORD before seeding admin accounts.'
            );
        }

        // Super Admin Account
        User::updateOrCreate(
            ['email' => 'admin@tamin.sa'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($superPassword),
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Regular Admin Account
        User::updateOrCreate(
            ['email' => 'manager@tamin.sa'],
            [
                'name' => 'Admin Manager',
                'password' => Hash::make($managerPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Viewer Account (Read-only)
        User::updateOrCreate(
            ['email' => 'viewer@tamin.sa'],
            [
                'name' => 'Dashboard Viewer',
                'password' => Hash::make($viewerPassword),
                'role' => 'viewer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin users created/updated successfully!');
        $this->command->table(
            ['Email', 'Role'],
            [
                ['admin@tamin.sa', 'super_admin'],
                ['manager@tamin.sa', 'admin'],
                ['viewer@tamin.sa', 'viewer'],
            ]
        );
        $this->command->warn('⚠️  Set passwords in .env: ADMIN_SUPER_PASSWORD, ADMIN_MANAGER_PASSWORD, ADMIN_VIEWER_PASSWORD');
    }
}
