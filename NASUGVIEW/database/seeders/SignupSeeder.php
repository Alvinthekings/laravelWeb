<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('signup')->count() == 0) {
            DB::table('signup')->insert([
            [
                'signup_id' => 2,
                'email' => 'Admin@gmail.com',
                'username' => 'System Administator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'profile_pic' => ''
            ],
            [
                'signup_id' => 3,
                'email' => 'Negosyo@gmail.com',
                'username' => 'Negosyo Center',
                'password' => Hash::make('negosyo123'),
                'role' => 'negosyo',
                'profile_pic' => ''
            ],
            [
                'signup_id' => 10,
                'email' => 'matalograymond56@gmail.com',
                'username' => 'raymond matalog',
                'password' => Hash::make('raymond123'),
                'role' => 'consumer',
                'profile_pic' => 'https://lh3.googleusercontent.com/a/ACg8ocISgM0vZOClu2f8o_kBS6eH0ze-m0zRdFV97fo0ZrG1gXddDg=s96-c'
            ],
            [
                'signup_id' => 11,
                'email' => 'haroldnikko.salanguit.9@gmail.com',
                'username' => 'Harold Salanguit',
                'password' => Hash::make('harold123'),
                'role' => 'consumer',
                'profile_pic' => 'https://lh3.googleusercontent.com/a/ACg8ocKHMiQ0CvyZ_tqo3OVaMSYYtCNQJWApbQdiqE_G5YtROhKvcQ=s96-c'
            ],
            [
                'signup_id' => 12,
                'email' => 'Xylex@gmail.com',
                'username' => 'Xylex',
                'password' => Hash::make('xylex123'),
                'role' => 'consumer',
                'profile_pic' => 'default.png'
            ],
            [
                'signup_id' => 16,
                'email' => 'barbershop@gmail.com',
                'username' => 'Barber Shop',
                'password' => Hash::make('barber123'),
                'role' => 'business owner',
                'profile_pic' => 'default.png'
            ],
            [
                'signup_id' => 21,
                'email' => 'negosyocentercaloocan@gmail.com',
                'username' => 'Raymond',
                'password' => Hash::make('raymond123'),
                'role' => 'negosyo',
                'profile_pic' => 'default.png'
            ],
            [
                'signup_id' => 23,
                'email' => 'negosyocentercaloocan@gmail.com2',
                'username' => 'Raymond2',
                'password' => Hash::make('raymond123'),
                'role' => 'negosyo',
                'profile_pic' => 'default.png'
            ],
            [
                'signup_id' => 24,
                'email' => 'negosyocentercaloocan@gmail.com3',
                'username' => 'Raymond3',
                'password' => Hash::make('raymond123'),
                'role' => 'negosyo',
                'profile_pic' => 'default.png'
            ]
        ]);
        }
    }
}