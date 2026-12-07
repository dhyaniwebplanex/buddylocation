<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@buddylocation.com'],
            [
                'name' => 'Super Admin',
                'phone' => '+1234567890',
                'password' => 'admin123', // Automatically bcrypt hashed by 'password' => 'hashed' cast
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );
    }
}
