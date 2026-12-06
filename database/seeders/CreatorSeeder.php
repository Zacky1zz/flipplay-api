<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $creator = User::updateOrCreate(
            ['email' => 'creator@flipplay.com'],
            [
                'name' => 'Creator FlipPlay',
                'password' => 'password123',
            ]
        );

        $creator->role = 'creator';
        $creator->save();
    }
}
