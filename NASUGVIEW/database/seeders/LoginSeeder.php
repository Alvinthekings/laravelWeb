<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('login')->count() == 0) {
            DB::table('login')->insert([
            ['login_id' => 2, 'signup_id' => 2],
            ['login_id' => 3, 'signup_id' => 3],
            ['login_id' => 4, 'signup_id' => 16],
            ['login_id' => 9, 'signup_id' => 21],
            ['login_id' => 11, 'signup_id' => 23],
            ['login_id' => 12, 'signup_id' => 24]
        ]);
        }
    }
}