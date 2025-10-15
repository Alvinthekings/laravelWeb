<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessOwnerAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('businessowneraccount')->count() == 0) {
            DB::table('businessowneraccount')->insert([
            [
                'business_id' => 21,
                'business_name' => 'Barber Shop',
                'business_type' => 'barbero',
                'business_address' => 'Barangay 6',
                'email' => 'matalograymond56@gmail.com'
            ]
        ]);
        }
    }
}