<?php

namespace Database\Seeders;

use App\Models\Fq;

use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run()
    {
        Fq::create([
            'question' => 'ما هو ICan؟',
            'answer' => 'منصة مجتمعية لتحويل التجارب الإنسانية إلى معرفة ملهمة.',
        ]);
        Fq::create([
            'question' => 'كيف أنشر تجربتي؟',
            'answer' => 'بعد التسجيل يمكنك مشاركة قصتك وسيتم مراجعتها قبل النشر.',
        ]);
        Fq::create([
            'question' => 'ما هو التكريم؟',
            'answer' => 'آلية تعترف بالتجربة وتحولها لقيمة معرفية داخل المجتمع.',
        ]);
    }       
}