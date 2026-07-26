<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@zhengkyc.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->call([
            SettingSeeder::class,
            CategorySeeder::class,
            CountrySeeder::class,
            ServiceSeeder::class,
            DocumentTemplateSeeder::class,
            BuyRequestSeeder::class,
            ReviewSeeder::class,
            LeadSeeder::class,
            PageSeeder::class,
        ]);
    }
}
