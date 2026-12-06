<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@flipplay.com'],
            [
                'name' => 'Admin FlipPlay',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@flipplay.com'],
            [
                'name' => 'User FlipPlay',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
