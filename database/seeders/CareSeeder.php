<?php

namespace Database\Seeders;

use App\Models\Care;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        $care = Care::create([
            'title' => 'الاعتراف بالتجربة',
            'description' => 'مقدمو الرعاية كثيرًا ما يشعرون بالانفصال عن العالم، حتى عن الأسرة والأصدقاء. لا يجدون من يفهم تحدياتهم اليومية، فيعيشون شعورًا بالوحدة المستمرة.',
          
        ]);
        
        $sourcePath = public_path('frontend/assets/images/home-service01.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/home-service01-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $care->addMedia($destinationPath)->toMediaCollection('care_icon');
        }


        $care = Care::create([
            'title' => ' الإرهاق النفسي ',
            'description' => 'مقدمو الرعاية كثيرًا ما يشعرون بالانفصال عن العالم، حتى عن الأسرة والأصدقاء. لا يجدون من يفهم تحدياتهم اليومية، فيعيشون شعورًا بالوحدة المستمرة.',
        ]);
        $sourcePath = public_path('frontend/assets/images/home-service02.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/home-service02-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $care->addMedia($destinationPath)->toMediaCollection('care_icon');
        }

        $care = Care::create([
            'title' => 'غياب التقدير',
            'description' =>  'مقدمو الرعاية كثيرًا ما يشعرون بالانفصال عن العالم، حتى عن الأسرة والأصدقاء. لا يجدون من يفهم تحدياتهم اليومية، فيعيشون شعورًا بالوحدة المستمرة.',
 
         ]);
 
        
        $sourcePath = public_path('frontend/assets/images/home-service03.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/home-service03-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $care->addMedia($destinationPath)->toMediaCollection('care_icon');
        }
    }
}