<?php

namespace Database\Seeders;

use App\Models\HonorSystem;
use Illuminate\Database\Seeder;

class HonorSystemSeeder extends Seeder
{
    public function run(): void
    {
        HonorSystem::query()->delete();

        HonorSystem::create([
            'title' => 'الاعتراف الفردي',
            'description' => 'استقبال قصة الشخص|التواصل باحترام|توثيق التجربة بلغة إنسانية|النشر أو الحفظ حسب رغبته',
        ]);

        HonorSystem::create([
            'title' => 'التقدير المجتمعي',
            'description' => 'إبراز قصص مختارة|ربط التجربة بفائدة عامة|فتح نقاش حولها',
        ]);

        HonorSystem::create([
            'title' => 'الاعتراف المؤسسي',
            'description' => 'برامج رسمية|شراكات|تقارير أثر|شهادات تقدير',
        ]);
    }
}
