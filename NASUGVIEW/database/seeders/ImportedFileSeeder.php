<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportedFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('imported_file')->insert([
            [
                'imported_id' => 32,
                'filename' => '1756815892_raymond.csv'
            ],
            [
                'imported_id' => 33,
                'filename' => '1756816323_raymond.csv'
            ]
        ]);
    }
}