<?php

namespace Database\Seeders;

use App\Models\Honor;
use App\Models\Offer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HonorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        $honor = Honor::create([
            'title' => 'نسمع قصتك',
            
        ]);
        $honor = Honor::create([
            'title' => '
نشاركها باحترام',
            
        ]);
        $honor = Honor::create([
            'title' => 'تتحول إلى قيمة للآخرين',
            
        ]);
        
      
    }
}