<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Create one admin user and 10 fake users.
     */
    public function run(): void
    {
        // Start with an empty users table
        User::truncate();

        $faker = \Faker\Factory::create();

        // Hash the password once (bcrypt) and reuse it for every user
        $password = Hash::make('password');

        User::create([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'password' => $password,
        ]);

        for ($i = 0; $i < 10; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => $password,
            ]);
        }
    }
}
