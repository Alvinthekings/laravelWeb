<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed regional data first (required for foreign keys)
        $this->call([
            RegionSeeder::class,
            ProvinceSeeder::class,
            MunicipalitySeeder::class,
        ]);

        // Seed user-related data
        $this->call([
            SignupSeeder::class,
            LoginSeeder::class,
            // UsersSeeder::class,
        ]);

        // Seed business-related data
        $this->call([
            BusinessOwnerAccountSeeder::class,
            NegosyoCenterSeeder::class,
        ]);

        // Seed forms and survey data
        $this->call([
            FormsSeeder::class,
            QuestionsSeeder::class,
            ChoicesSeeder::class,
        ]);

        // Seed certificate and events data
        $this->call([
            CertificateSeeder::class,
            EventsSeeder::class,
        ]);

        // Seed content data
        $this->call([
            PostsSeeder::class,
            ImportedFileSeeder::class,
        ]);

        // Optional: Create additional test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(\Database\Seeders\PhilippinesRegionProvinceMunicipalityBarangaySeeder::class);
    }
}
