<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if table is empty
        if (DB::table('posts')->count() == 0) {
            DB::table('posts')->insert([
            [
                'posts_id' => 12,
                'signup_id' => 10,
                'content' => null,
                'media_paths' => '"[\"posts\\\\\\/JedchV5iuIGui4EyOqiPiyvxjkEBdGyWsjcE8Kh2.png\",\"posts\\\\\\/UIup6996c1dxlZ4XtBMfOBNzcj0PIoESi4GuvxpF.png\",\"posts\\\\\\/eTc4mgHrmy97mt79pUaw5ruEgGQ3kAEcEtrxnsD7.png\",\"posts\\\\\\/OkUGAqyPfVr5HqufguXWyxlreMjvNZaX3ypZflZx.png\",\"posts\\\\\\/dBkMnZDDg8yhZrFdKTSzllQn56O5RHZ7RL7CV8JI.png\",\"posts\\\\\\/SF45eFcbwR508L2IuUiDENdoUstGmEINHJOoDrW4.png\"]"',
                'created_at' => '2025-06-14 23:22:09',
                'updated_at' => '2025-07-11 17:13:40'
            ],
            [
                'posts_id' => 13,
                'signup_id' => 10,
                'content' => 'sfghfljs',
                'media_paths' => '"[\"posts\\\\\\/Oa0k0GNBqnuCQLaCSMoH4pEdlJQpTIMtfqwWCof5.png\",\"posts\\\\\\/svanAAugLXIRdvSXXAjgb8H22TRAQsqAVrihyaxU.png\",\"posts\\\\\\/4XXDtrPCvIgr07DOIkEi8BXWCkBhyr2wTkaV6cCO.png\",\"posts\\\\\\/r72DHZQPfAnGiiyBRT4N14eIV78Tnriqo3jltBZn.png\",\"posts\\\\\\/weL5M09IxPrsfsxiSnY8GCZSjHUPhCFJSxStuk6f.png\"]"',
                'created_at' => '2025-06-16 17:44:40',
                'updated_at' => '2025-07-11 17:13:38'
            ],
            [
                'posts_id' => 14,
                'signup_id' => 11,
                'content' => 'gfhjkl',
                'media_paths' => '"[\"posts\\\\\\/R2gO3P5TNS0Cm3pS7ejWtG2InjFM7gCsLzBIAduA.png\",\"posts\\\\\\/lXbrQIZ4m8ZjdQmk8c37gFaiQOKf9mmts7Gf9WW5.png\",\"posts\\\\\\/kkO7VdRMeyt2dKkYhoKkE55Ef3sF8mLQifcG3RjU.png\",\"posts\\\\\\/NTD1P0Jg9QP0p6rKm3BfDhds913kmObNDawelWBR.png\",\"posts\\\\\\/uS6ym1xu3dVgjItYnHv44NC4weHBeSkvRjYP7xpV.png\",\"posts\\\\\\/CS3zevTC8IVaw7D7aYQtB1rPN11iYgeI9Eib93LG.png\"]"',
                'created_at' => '2025-06-16 17:45:36',
                'updated_at' => '2025-07-11 17:13:35'
            ],
            [
                'posts_id' => 15,
                'signup_id' => 10,
                'content' => 'hfksjef',
                'media_paths' => '"[\"posts\\\\\\/bGIl9xwTCrvnigCe64ct7mqDknWw5LvLeQ5aLwQo.jpg\",\"posts\\\\\\/zvxL3Go3a5Tsu4H1aGDrYx4FULbHp16ZUlMcMrdl.jpg\",\"posts\\\\\\/NXViw0ewYVNGRYZcXZIpT9IbELc3LTF6UQeJhIVQ.jpg\",\"posts\\\\\\/Y5sF41nEnZiI2UZTIJFOefxzbumDFHCKc8Mj9CqU.png\",\"posts\\\\\\/eVkQd8Q5ke9YcIwMKc6XYHENEOtFoPmixF1WpWll.png\"]"',
                'created_at' => '2025-06-18 18:01:20',
                'updated_at' => '2025-07-11 17:13:29'
            ],
            [
                'posts_id' => 16,
                'signup_id' => 10,
                'content' => 'afaf',
                'media_paths' => '"[]"',
                'created_at' => '2025-06-20 07:39:38',
                'updated_at' => '2025-07-11 17:13:32'
            ]
        ]);
        }
    }
}