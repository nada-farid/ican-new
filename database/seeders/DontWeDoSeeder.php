<?php

namespace Database\Seeders;

use App\Models\DontWeDo;
use Illuminate\Database\Seeder;

class DontWeDoSeeder extends Seeder
{
    public function run(): void
    {
        DontWeDo::query()->delete();

        DontWeDo::create([
            'title' => 'لا "بطل الشهر"',
        ]);

        DontWeDo::create([
            'title' => 'لا مسابقات',
        ]);

        DontWeDo::create([
            'title' => 'لا تصويت',
        ]);

        DontWeDo::create([
            'title' => 'لا مقارنة بين الناس',
        ]);
    }
}
