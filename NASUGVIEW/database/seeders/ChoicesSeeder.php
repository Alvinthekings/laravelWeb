<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChoicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('choices')->count() == 0) {
            DB::table('choices')->insert([
            [
                'choice_id' => 20,
                'question_id' => 19,
                'choice_text' => 'Cash Flow Management',
                'position' => 1
            ],
            [
                'choice_id' => 21,
                'question_id' => 19,
                'choice_text' => 'Accessing Loans or Grants',
                'position' => 2
            ],
            [
                'choice_id' => 22,
                'question_id' => 19,
                'choice_text' => 'Budgeting & Expense Tracking',
                'position' => 3
            ],
            [
                'choice_id' => 23,
                'question_id' => 19,
                'choice_text' => 'Improving Creditworthiness',
                'position' => 4
            ]
        ]);
        }
    }
}