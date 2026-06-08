<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@sneakers.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Create regular test user
        User::create([
            'name' => 'Test User',
            'email' => 'user@sneakers.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // Run seeders
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
