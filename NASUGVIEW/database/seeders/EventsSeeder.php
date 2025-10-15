<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('events')->count() == 0) {
            DB::table('events')->insert([
            [
                'event_id' => 1,
                'signup_id' => 3,
                'title' => 'sample',
                'certificate_id' => 7,
                'category' => 'sample',
                'mode' => 'On-site',
                'venue' => 'sample',
                'meeting_link' => '',
                'start_at' => '2025-10-12 23:04:00',
                'end_at' => '2025-10-18 23:04:00',
                'resource_speaker' => 'sample',
                'target_audience' => 'sample',
                'budget' => 1000.00,
                'funding_source' => 'sample',
                'description' => 'sample',
                'event_code' => 'VVCDD7TA',
                'status' => 'Implementation',
                'created_at' => '2025-10-12 07:06:55',
                'updated_at' => '2025-10-12 07:06:55'
            ]
        ]);
        }
    }
}