<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        $slider = Slider::create([
            'title' => '    ICan… دعمٌ نفسي لمقدّمي الرعاية.   ',
            'description' => 'نعزّز صحتك النفسية لتواصل رسالتك الإنسانية بثبات ووعي. ',
            'button_1_text'=>'تعرف علينا',
            'button_2_text'=>'انضم إلي مجتمعنا'
        ]);
        
        $sourcePath = public_path('frontend/assets/images/hero01.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/hero01-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $slider->addMedia($destinationPath)->toMediaCollection('slider_image');
        }


        $slider = Slider::create([
            'title' => '   لأن من يعتني بالجميع… يحتاج من يعتني به. ',
            'description' => 'نحن هنا لدعمك نفسيًا، لنمشي معك الطريق بقوة وطمأنينة.',
            'button_1_text'=>'تعرف علينا',
            'button_2_text'=>'انضم إلي مجتمعنا'
        ]);
        $sourcePath = public_path('frontend/assets/images/hero02.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/hero02-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $slider->addMedia($destinationPath)->toMediaCollection('slider_image');
        }

        $slider = Slider::create([
            'title' => 'أنت لست وحدك',
            'description' =>  ' نمد لك يد العون لتستمر في العطاء ... دون ان تفقد نفسك',
            'button_1_text'=>'تعرف علينا',
            'button_2_text'=>'انضم إلي مجتمعنا'
 
         ]);
 
        
        $sourcePath = public_path('frontend/assets/images/hero03.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/hero03-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $slider->addMedia($destinationPath)->toMediaCollection('slider_image');
        }
    }
}