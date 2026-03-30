<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    
        $Offer = Offer::create([
            'title' => 'الاعتراف بالتجربة',
            'description' => 'نسمع قصتك ونوثّقها باحترام.',
        ]);
        
        $sourcePath = public_path('frontend/assets/images/our-offers-icon01.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/our-offers-icon01-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $Offer->addMedia($destinationPath)->toMediaCollection('offer_icon');
        }


        $Offer = Offer::create([
           'title' => 'المعرفة من التجربة',
            'description' => 'تعلّم من أشخاص مرّوا بنفس الطريق.',
        ]);
        $sourcePath = public_path('frontend/assets/images/our-offers-icon02.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/our-offers-icon02-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $Offer->addMedia($destinationPath)->toMediaCollection('offer_icon');
        }

        $Offer = Offer::create([
            'title' => ' مجتمع داعم',
            'description' =>  'مساحة آمنة للمشاركة والدعم بدون أحكام.',
 
 
         ]);
 
        
        $sourcePath = public_path('frontend/assets/images/our-offers-icon03.png');
        if(file_exists($sourcePath)){
            $destinationPath = public_path('frontend/assets/images/our-offers-icon03-temp.png');
            copy($sourcePath, $destinationPath);
        } 
        if(file_exists($sourcePath) && file_exists($destinationPath)){
            $Offer->addMedia($destinationPath)->toMediaCollection('offer_icon');
        }
    }
}