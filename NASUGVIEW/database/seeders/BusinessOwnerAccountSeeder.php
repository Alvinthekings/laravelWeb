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
                ],
                [
                    'business_id' => 22,
                    'business_name' => 'Tindahan ni Aling Nena',
                    'business_type' => 'sari-sari store',
                    'business_address' => 'Barangay 7',
                    'email' => 'nena.store@gmail.com'
                ],
                [
                    'business_id' => 23,
                    'business_name' => 'Juan’s Carinderia',
                    'business_type' => 'carinderia',
                    'business_address' => 'Barangay 8',
                    'email' => 'juan.carinderia@gmail.com'
                ],
                [
                    'business_id' => 24,
                    'business_name' => 'Pedro’s Printing',
                    'business_type' => 'printing shop',
                    'business_address' => 'Barangay 9',
                    'email' => 'pedro.printing@gmail.com'
                ],
                [
                    'business_id' => 25,
                    'business_name' => 'Maria’s Eatery',
                    'business_type' => 'eatery',
                    'business_address' => 'Barangay 10',
                    'email' => 'maria.eatery@gmail.com'
                ],
                [
                    'business_id' => 26,
                    'business_name' => 'Luna’s Laundry',
                    'business_type' => 'laundry shop',
                    'business_address' => 'Barangay 11',
                    'email' => 'luna.laundry@gmail.com'
                ]
            ]);
        }
    }
}