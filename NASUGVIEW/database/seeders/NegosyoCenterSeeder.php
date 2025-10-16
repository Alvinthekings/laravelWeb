<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NegosyoCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('negosyo_center')->count() == 0) {
            DB::table('negosyo_center')->insert([
            [
                'negosyo_center_id' => 16,
                'municipality_id' => 1356,
                'center_name' => 'Negosyo Center Caloocan',
                'address' => '123 Mabini Street, Barangay 78, Grace Park West, Caloocan City, Metro Manila',
                'contact_person' => 'Raymond',
                'contact_number' => '09916876788',
                'email_address' => 'matalograymond56@gmail.com'
            ],
            [
                'negosyo_center_id' => 18,
                'municipality_id' => 1356,
                'center_name' => 'Negosyo Center Caloocan',
                'address' => '123 Mabini Street, Barangay 78, Grace Park West, Caloocan City, Metro Manila',
                'contact_person' => 'Raymond',
                'contact_number' => '09916876788',
                'email_address' => 'tampisjaztin07@gmail.com'
            ],
            [
                'negosyo_center_id' => 19,
                'municipality_id' => 1356,
                'center_name' => 'Negosyo Center Caloocan',
                'address' => '123 Mabini Street, Barangay 78, Grace Park West, Caloocan City, Metro Manila',
                'contact_person' => 'Raymond',
                'contact_number' => '09916876788',
                'email_address' => 'tampisjaztin07@gmail.com'
            ]
        ]);
        }
    }
}