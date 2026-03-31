<?php

namespace Database\Seeders;

use App\Models\HonorObjective;
use Illuminate\Database\Seeder;

class HonorObjectiveSeeder extends Seeder
{
    public function run(): void
    {
        HonorObjective::query()->delete();

        HonorObjective::create([
            'title' => 'هدف إنساني',
            'description' => 'تقليل الإحساس بعدم التقدير|كسر العزلة|الاعتراف بالتجربة دون أحكام',
        ]);

        HonorObjective::create([
            'title' => 'هدف معرفي',
            'description' => 'تحويل التجربة إلى معرفة|توثيق حلول واقعية|بناء محتوى لا يمكن نسخه',
        ]);

        HonorObjective::create([
            'title' => 'هدف استراتيجي',
            'description' => 'خلق أصل محتوى حقيقي|بناء مصداقية|تجهيز المنصة لمرحلة الشراكات لاحقًا',
        ]);
    }
}
