<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create([]);

        User::factory(10000)->create([
            'phone_number' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'last_login_at' => fake()->dateTime(),
            'is_active' => fake()->boolean(),
            'intrduction' => fake()->text(200),
        ]);
            
    }
}
