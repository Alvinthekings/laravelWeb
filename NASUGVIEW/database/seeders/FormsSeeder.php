<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FormsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('forms')->count() == 0) {
            DB::table('forms')->insert([
            [
                'form_id' => 16,
                'title' => 'Financial Literacy for MSMEs: Managing Cash Flow & Accessing Capital',
                'description' => 'This webinar is designed to equip micro, small, and medium enterprises (MSMEs) with essential financial literacy skills to ensure business stability and growth. Participants will gain practical insights on effective cash flow management, budgeting, and expense tracking, as well as learn about different financing options available for MSMEs. The session will also cover strategies for preparing financial documents, improving creditworthiness, and accessing loans or grants from government and private institutions.

By the end of this webinar, MSME owners and managers will be more confident in making sound financial decisions that will help sustain and expand their businesses.',
                'created_at' => '2025-08-31 14:46:29',
                'updated_at' => '2025-08-31 14:46:29'
            ]
        ]);
        }
    }
}