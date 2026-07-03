<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create initial admin user
        User::updateOrCreate(
            ['email' => 'admin@vms.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ]
        );

        // Create initial test user
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('Test@123'),
                'role' => 'user',
            ]
        );

        // Create manager user
        User::updateOrCreate(
            ['email' => 'manager@vms.com'],
            [
                'name' => 'Workshop Manager',
                'password' => Hash::make('Manager@123'),
                'role' => 'manager',
            ]
        );

        // Create technician user
        User::updateOrCreate(
            ['email' => 'technician@vms.com'],
            [
                'name' => 'Lead Technician',
                'password' => Hash::make('Tech@123'),
                'role' => 'technician',
            ]
        );
    }
}
