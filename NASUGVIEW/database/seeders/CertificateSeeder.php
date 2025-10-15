<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('certificate')->count() == 0) {
            DB::table('certificate')->insert([
            [
                'certificate_id' => 7,
                'signup_id' => 3,
                'title_main' => 'CERTIFICATE',
                'title_sub' => 'OF PARTICIPATION',
                'presented' => 'This certificate is awarded to',
                'issue_date' => null,
                'color' => '#000000',
                'gold' => '#d4af37',
                'border' => 'double',
                'font' => 'f-georgia',
                'logo_left' => 'storage/certificates/assets/logoL-20251012_140214-XqImW72B.jpg',
                'logo_right' => null,
                'signatories_json' => '"[{\"img\":\"storage\\\\\\/certificates\\\\\\/assets\\\\\\/sig1-20251012_140214-FmOoweTm.jpg\",\"name\":\"sample\",\"title\":\"sample\"}]"',
                'sig1_img' => null,
                'sig1_name' => null,
                'sig1_title' => null,
                'sig2_img' => null,
                'sig2_name' => null,
                'sig2_title' => null,
                'pdf_path' => 'certificates/certificate-20251012_140214-kyy3QH.pdf',
                'created_at' => '2025-10-12 06:02:14',
                'updated_at' => '2025-10-12 06:02:14'
            ]
        ]);
        }
    }
}