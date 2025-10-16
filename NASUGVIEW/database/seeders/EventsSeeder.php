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
            // Ensure a certificate with certificate_id=1 exists for FK constraint
            if (DB::table('certificate')->where('certificate_id', 1)->count() == 0) {
                DB::table('certificate')->insert([
                    [
                        'certificate_id' => 1,
                        'signup_id' => null,
                        'title_main' => 'CERTIFICATE',
                        'title_sub' => 'OF PARTICIPATION',
                        'presented' => 'This certificate is awarded to',
                        'issue_date' => null,
                        'color' => '#000000',
                        'gold' => '#d4af37',
                        'border' => 'double',
                        'font' => 'f-georgia',
                        'logo_left' => null,
                        'logo_right' => null,
                        'sig1_img' => null,
                        'sig1_name' => null,
                        'sig1_title' => null,
                        'sig2_img' => null,
                        'sig2_name' => null,
                        'sig2_title' => null,
                        'pdf_path' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                ]);
            }
            DB::table('events')->insert([
                [
                    'event_id' => 3,
                    'signup_id' => 3,
                    'title' => 'Financial Literacy for MSMEs',
                    'certificate_id' => 1,
                    'category' => 'Seminar',
                    'mode' => 'On-site',
                    'venue' => 'Negosyo Center Nasugbu, Batangas',
                    'meeting_link' => '',
                    'start_at' => '2025-10-15 23:55:00',
                    'end_at' => '2025-10-18 23:55:00',
                    'resource_speaker' => 'Mr. John Dela Cruz',
                    'target_audience' => 'Local Entrepreneurs, Micro Businesses',
                    'budget' => 15000.00,
                    'funding_source' => 'DTI Batangas',
                    'description' => 'A seminar on managing finances, savings, and smart investments for small businesses.',
                    'event_code' => 'GBYJA9SJ',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 07:58:06',
                    'updated_at' => '2025-10-15 07:58:06'
                ],
                [
                    'event_id' => 4,
                    'signup_id' => 3,
                    'title' => 'Digital Marketing Bootcamp',
                    'certificate_id' => 1,
                    'category' => 'Workshop',
                    'mode' => 'Online',
                    'venue' => null,
                    'meeting_link' => 'https://zoom.us/j/84567832109',
                    'start_at' => '2025-10-15 23:59:00',
                    'end_at' => '2025-10-16 00:00:00',
                    'resource_speaker' => 'Ms. Erika Santos',
                    'target_audience' => 'Online Sellers, MSMEs',
                    'budget' => 8000.00,
                    'funding_source' => 'DTI Central Office',
                    'description' => 'Learn how to effectively market your business using social media and e-commerce platforms.',
                    'event_code' => 'B9QOZWLO',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 08:00:52',
                    'updated_at' => '2025-10-15 08:00:52'
                ],
                [
                    'event_id' => 5,
                    'signup_id' => 3,
                    'title' => 'Product Packaging and Labelling',
                    'certificate_id' => 1,
                    'category' => 'Training',
                    'mode' => 'On-site',
                    'venue' => 'Batangas City Convention Center',
                    'meeting_link' => '',
                    'start_at' => '2025-10-16 00:07:00',
                    'end_at' => '2025-10-18 00:08:00',
                    'resource_speaker' => 'Engr. Alvin Ramos',
                    'target_audience' => 'Food and Craft Producers',
                    'budget' => 100000.00,
                    'funding_source' => 'Negosyo Center',
                    'description' => 'Improve your product’s market appeal through effective packaging and compliant labeling.',
                    'event_code' => 'GEIA11RB',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 08:10:01',
                    'updated_at' => '2025-10-15 08:10:01'
                ],
                [
                    'event_id' => 6,
                    'signup_id' => 3,
                    'title' => 'Start-up 101 Orientation',
                    'certificate_id' => 1,
                    'category' => 'Seminar',
                    'mode' => 'On-site',
                    'venue' => 'Balayan Negosyo Hub',
                    'meeting_link' => '',
                    'start_at' => '2025-10-16 00:11:00',
                    'end_at' => '2025-10-30 00:11:00',
                    'resource_speaker' => 'Ms. Lorna Garcia',
                    'target_audience' => 'Aspiring Entrepreneurs',
                    'budget' => 5000.00,
                    'funding_source' => 'LGU Balayan',
                    'description' => 'Orientation for new business registrants on startup basics and DTI assistance programs.',
                    'event_code' => 'HRNGVXVR',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 08:12:03',
                    'updated_at' => '2025-10-15 08:12:03'
                ],
                [
                    'event_id' => 7,
                    'signup_id' => 3,
                    'title' => 'E-Commerce Essentials',
                    'certificate_id' => 1,
                    'category' => 'Workshop',
                    'mode' => 'Online',
                    'venue' => null,
                    'meeting_link' => 'https://meet.google.com/xdb-yqtn-hps',
                    'start_at' => '2025-10-25 00:12:00',
                    'end_at' => '2025-11-06 00:12:00',
                    'resource_speaker' => 'Mr. Carlo Lim',
                    'target_audience' => 'Small Business Owners',
                    'budget' => 7000.00,
                    'funding_source' => 'DTI Region IV-A',
                    'description' => 'Workshop on setting up online shops, managing orders, and using e-wallets for payments.',
                    'event_code' => 'IKRGXBIW',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 08:13:33',
                    'updated_at' => '2025-10-15 08:13:33'
                ],
                [
                    'event_id' => 8,
                    'signup_id' => 3,
                    'title' => 'Branding for Success',
                    'certificate_id' => 1,
                    'category' => 'Seminar',
                    'mode' => 'On-site',
                    'venue' => 'Lipa City Hall Conference Room',
                    'meeting_link' => '',
                    'start_at' => '2025-10-16 00:14:00',
                    'end_at' => '2025-10-16 00:14:00',
                    'resource_speaker' => 'Ms. Bea Castillo',
                    'target_audience' => 'Entrepreneurs, Students',
                    'budget' => 12000.00,
                    'funding_source' => 'Batangas State University',
                    'description' => 'Learn the fundamentals of brand building and creating a strong business identity.',
                    'event_code' => 'TOAC3IOT',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 08:15:35',
                    'updated_at' => '2025-10-15 08:15:35'
                ],
                [
                    'event_id' => 9,
                    'signup_id' => 3,
                    'title' => 'Food Safety and Handling',
                    'certificate_id' => 1,
                    'category' => 'Training',
                    'mode' => 'On-site',
                    'venue' => 'Taal Cultural Center',
                    'meeting_link' => '',
                    'start_at' => '2025-10-15 00:56:00',
                    'end_at' => '2025-10-15 00:56:00',
                    'resource_speaker' => 'Ms. Ana Rivera',
                    'target_audience' => 'Food Manufacturers',
                    'budget' => 20000.00,
                    'funding_source' => 'DTI GAD Fund',
                    'description' => 'A detailed training on proper food handling, sanitation, and safety protocols.',
                    'event_code' => 'D0WQVUNR',
                    'status' => 'Implemented',
                    'created_at' => '2025-10-15 08:57:53',
                    'updated_at' => '2025-10-16 01:45:05'
                ],
                [
                    'event_id' => 10,
                    'signup_id' => 3,
                    'title' => 'Business Continuity Planning',
                    'certificate_id' => 1,
                    'category' => 'Seminar',
                    'mode' => 'On-site',
                    'venue' => 'Rosario Negosyo Center',
                    'meeting_link' => '',
                    'start_at' => '2025-10-24 01:17:00',
                    'end_at' => '2025-10-31 01:17:00',
                    'resource_speaker' => 'Ms. Clarisse Mendoza',
                    'target_audience' => 'MSME Owners',
                    'budget' => 9000.00,
                    'funding_source' => 'DTI Batangas',
                    'description' => 'Seminar on developing contingency and crisis management plans for small businesses.',
                    'event_code' => 'CHNJQVKJ',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 09:17:50',
                    'updated_at' => '2025-10-15 09:17:50'
                ],
                [
                    'event_id' => 11,
                    'signup_id' => 3,
                    'title' => 'sample',
                    'certificate_id' => 1,
                    'category' => 'Seminar',
                    'mode' => 'On-site',
                    'venue' => 'Rosario Negosyo Center',
                    'meeting_link' => '',
                    'start_at' => '2025-10-16 02:59:00',
                    'end_at' => '2025-10-24 02:59:00',
                    'resource_speaker' => 'Ms. Clarisse Mendoza',
                    'target_audience' => 'MSME Owners',
                    'budget' => 9000.00,
                    'funding_source' => 'DTI Batangas',
                    'description' => 'sample',
                    'event_code' => 'ESGHRADY',
                    'status' => 'Implementation',
                    'created_at' => '2025-10-15 10:59:51',
                    'updated_at' => '2025-10-15 10:59:51'
                ]
            ]);
        }
    }
}