<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty  
        if (DB::table('province')->count() == 0) {
            // Adding key provinces including Metro Manila and others mentioned in the database
            $now = now();
            DB::table('province')->insert([
            ['province_id' => 1, 'region_id' => 1, 'province_name' => 'Metro Manila', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 2, 'region_id' => 3, 'province_name' => 'Ilocos Norte', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 3, 'region_id' => 3, 'province_name' => 'Ilocos Sur', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 4, 'region_id' => 3, 'province_name' => 'La Union', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 5, 'region_id' => 3, 'province_name' => 'Pangasinan', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 11, 'region_id' => 5, 'province_name' => 'Bataan', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 12, 'region_id' => 5, 'province_name' => 'Bulacan', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 18, 'region_id' => 6, 'province_name' => 'Batangas', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 19, 'region_id' => 6, 'province_name' => 'Cavite', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 20, 'region_id' => 6, 'province_name' => 'Laguna', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 21, 'region_id' => 6, 'province_name' => 'Quezon', 'created_at' => $now, 'updated_at' => $now],
            ['province_id' => 22, 'region_id' => 6, 'province_name' => 'Rizal', 'created_at' => $now, 'updated_at' => $now]
        ]);
        }
    }
}