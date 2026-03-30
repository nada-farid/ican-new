<?php

namespace Database\Factories;

use App\Models\Story;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StoryFactory extends Factory
{
    protected $model = Story::class;

    public function definition(): array
    {
        return [
            'title' => 'أميرة، 32 سنة، قررت تسيب شغلها علشان تتفرغ لرعاية والدتها بعد إصابتها بجلطة. في البداية كانت بتقول لنفسها:',   
            'description' => 'أعلنت الجمعية الخيرية لتحفيظ القرآن الكريم اليوم عن إطلاق مبادرتها الجديدة الرائدة "نور الأجيال"، التي تهدف إلى توفير فرص حفظ ومراجعة القرآن الكريم عن بعد باستخدام أحدث التقنيات التعليمية.

تستهدف المبادرة جميع الفئات العمرية داخل وخارج المملكة، مع التركيز على المناطق التي تفتقر إلى مراكز تحفيظ تقليدية. توفر المبادرة منصة إلكترونية متكاملة مع معلمين مؤهلين، وجدول زمني مرن، ومستويات مختلفة للمبتدئين والمتقدمين، بالإضافة إلى برامج إجازة بالسند المتصل.

من المتوقع أن تساهم هذه المبادرة في خدمة آلاف الطلاب وتعزيز اللغة العربية، ويدعو القائمون على المبادرة جميع المهتمين للتسجيل والمشاركة.',
           'type'=>'Story'
           
        ];
    }

    public function withMedia(): Factory
    {
        return $this->afterCreating(function (Story $story) {
            // استخدام صورة من StoryImage01.png إلى StoryImage05.png بشكل دوري
            $imageNumber = (($story->id - 1) % 5) + 1;
            $sourcePath = public_path("frontend/assets/images/home-stories0{$imageNumber}.png");
            
            if (file_exists($sourcePath)) {
                $destinationPath = public_path("frontend/assets/images/home-stories0-{$story->id}-temp.png");
                copy($sourcePath, $destinationPath);
            }
            
            if (file_exists($sourcePath) && file_exists($destinationPath)) {
                $story->addMedia($destinationPath)->toMediaCollection('story_image');
            }
            
            // صورة داخلية للتفاصيل
            $sourcePath2 = public_path("frontend/assets/images/forWho-bg.png");
            if (file_exists($sourcePath2)) {
                $destinationPath2 = public_path("frontend/assets/images/forWho-bg.png-temp.jpg");
                copy($sourcePath2, $destinationPath2);
            }
            if (file_exists($sourcePath2) && file_exists($destinationPath2)) {
                $story->addMedia($destinationPath2)->toMediaCollection('inside_image');
            }
        });
    }
}

