<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Story;

class DataSeeder extends Seeder
{
    public function run()
    {
       
        Story::factory(7)->withMedia()->create();
    }
}