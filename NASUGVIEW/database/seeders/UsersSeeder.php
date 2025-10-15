<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use updateOrInsert to avoid duplicate key errors
        DB::table('users')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'Negosyo Center Caloocan',
                'email' => 'matalograymond56@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('password123'),
                'remember_token' => null,
                'created_at' => '2025-09-16 12:16:28',
                'updated_at' => '2025-09-16 12:16:28'
            ]
        );
        
        DB::table('users')->updateOrInsert(
            ['id' => 3],
            [
                'name' => 'Negosyo Center Las Pinas',
                'email' => 'tampisjaztin07@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('password123'),
                'remember_token' => null,
                'created_at' => '2025-09-21 19:47:24',
                'updated_at' => '2025-09-21 19:47:24'
            ]
        );
    }
}