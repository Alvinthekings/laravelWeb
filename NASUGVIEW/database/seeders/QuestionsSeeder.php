<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('questions')->count() == 0) {
            DB::table('questions')->insert([
            [
                'question_id' => 18,
                'form_id' => 16,
                'question_text' => 'What is your biggest challenge in managing your business finances?',
                'question_type' => 'text',
                'position' => 1
            ],
            [
                'question_id' => 19,
                'form_id' => 16,
                'question_text' => 'Which financial topic are you most interested in learning more about?',
                'question_type' => 'multiple_choice',
                'position' => 2
            ]
        ]);
        }
    }
}