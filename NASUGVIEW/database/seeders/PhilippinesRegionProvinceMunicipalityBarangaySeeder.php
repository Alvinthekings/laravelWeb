<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhilippinesRegionProvinceMunicipalityBarangaySeeder extends Seeder
{
    public function run(): void
    {
        // Seed table_region
        DB::unprepared("INSERT INTO table_region (region_id, region_name, region_description) VALUES
(1, 'NCR', 'National Capital Region'),
(2, 'CAR', 'Cordillera Administrative Region'),
(3, 'Region I', 'Ilocos Region'),
(4, 'Region II', 'Cagayan Valley'),
(5, 'Region III', 'Central Luzon'),
(6, 'Region IV-A', 'CALABARZON'),
(7, 'Region IV-B', 'MIMAROPA'),
(8, 'Region V', 'Bicol Region'),
(9, 'Region VI', 'Western Visayas'),
(10, 'Region VII', 'Central Visayas'),
(11, 'Region VIII', 'Eastern Visayas'),
(12, 'Region IX', 'Zamboanga Peninsula'),
(13, 'Region X', 'Northern Mindanao'),
(14, 'Region XI', 'Davao Region'),
(15, 'Region XII', 'SOCCSKSARGEN'),
(16, 'Region XIII', 'Caraga'),
(17, 'BARMM', 'Bangsamoro Autonomous Region in Muslim Mindanao');");

        // Seed table_province (sample only, add more as needed)
        DB::unprepared("INSERT INTO table_province (province_id, region_id, province_name) VALUES
(1, 1, 'Metro Manila'),
(67, 2, 'Abra'),
(72, 2, 'Apayao'),
(68, 2, 'Benguet'),
(69, 2, 'Ifugao'),
(70, 2, 'Kalinga'),
(71, 2, 'Mountain Province'),
(2, 3, 'Ilocos Norte'),
(3, 3, 'Ilocos Sur'),
(4, 3, 'La Union');");

        // Seed table_municipality (sample only, add more as needed)
        DB::unprepared("INSERT INTO table_municipality (municipality_id, province_id, municipality_name) VALUES
(1356, 1, 'Caloocan City'),
(1360, 1, 'Las Piñas City'),
(1361, 1, 'Makati City'),
(1357, 1, 'Malabon City'),
(1351, 1, 'Mandaluyong City'),
(1350, 1, 'Manila'),
(1352, 1, 'Marikina City'),
(1362, 1, 'Muntinlupa City'),
(1358, 1, 'Navotas City'),
(1363, 1, 'Parañaque City');");

        // Seed table_barangay (sample only, add more as needed)
        DB::unprepared("INSERT INTO table_barangay (barangay_id, municipality_id, barangay_name) VALUES
(1, 1, 'Adams (Pob.)'),
(2, 2, 'Bani'),
(3, 2, 'Buyon'),
(4, 2, 'Cabaruan'),
(5, 2, 'Cabulalaan'),
(6, 2, 'Cabusligan'),
(7, 2, 'Cadaratan'),
(8, 2, 'Calioet-Libong'),
(9, 2, 'Casilian'),
(10, 2, 'Corocor');");
    }
}
