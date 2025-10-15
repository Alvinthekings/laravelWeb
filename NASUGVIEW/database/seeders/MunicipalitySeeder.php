<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('municipality')->count() == 0) {
            // Adding municipalities that are referenced in the negosyo_center table
            DB::table('municipality')->insert([
            ['municipality_id' => 1356, 'province_id' => 1, 'municipality_name' => 'Caloocan City'],
            ['municipality_id' => 1357, 'province_id' => 1, 'municipality_name' => 'Las Piñas City'],
            ['municipality_id' => 1358, 'province_id' => 1, 'municipality_name' => 'Makati City'],
            ['municipality_id' => 1359, 'province_id' => 1, 'municipality_name' => 'Manila City'],
            ['municipality_id' => 1360, 'province_id' => 1, 'municipality_name' => 'Quezon City']
        ]);
        }
    }
}