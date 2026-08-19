<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Ali Hamza',
            'email' => 'ali.hamza3108@gmail.com',
            'phone' => '0310-6820272',
            'is_admin' => true,
            'password' => 'Hamza123'
        ]);
    }
}
