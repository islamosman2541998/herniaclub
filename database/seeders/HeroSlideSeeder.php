<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

/** The home hero slides. Runs only when there are no slides yet, so it never overwrites dashboard edits. */
class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        if (HeroSlide::exists()) {
            return;
        }

        // 1) The club's own operating-room photo.
        HeroSlide::create([
            'image' => 'assets/media/2022/10/WhatsApp-Image-2022-10-18-at-1.09.12-PM.jpeg',
            'focus' => 'top',
            'overlay' => 65,
            'title' => ['ar' => 'نادي جدة لجراحة الفتق', 'en' => 'Jeddah Hernia Club'],
            'text' => [
                'ar' => 'ملتقى متخصص بكل ما له علاقة بعلاج وجراحة الفتق وترميم جدار البطن. نناقش المواضيع ذات الصلة، ونجيب على أسئلة الجمهور، ونستعين بأصحاب الخبرة.',
                'en' => 'A specialist community for everything about hernia treatment, hernia surgery and abdominal wall reconstruction. We discuss the topics that matter, answer your questions and draw on experienced surgeons.',
            ],
            'button_label' => ['ar' => 'من نحن', 'en' => 'About us'],
            'button_url' => '/about-us/',
            'button2_label' => ['ar' => 'المواضيع الطبية', 'en' => 'Medical topics'],
            'button2_url' => '/topics/',
            'sort' => 0,
            'is_active' => true,
        ]);

        // 2) Photo: National Cancer Institute on Unsplash (free under the Unsplash License).
        HeroSlide::create([
            'image' => 'assets/media/hero/surgical-team.jpg',
            'focus' => 'top',
            'overlay' => 65,
            'title' => ['ar' => 'اقرأ عن الفتق وعلاجه', 'en' => 'Read about hernia and its treatment'],
            'text' => [
                'ar' => 'مواضيع طبية يكتبها أعضاء النادي من الجراحين عن أنواع الفتق وطرق علاجه وجراحته وترميم جدار البطن.',
                'en' => "Medical topics written by the club's surgeons on the types of hernia, how they are treated and operated on, and abdominal wall reconstruction.",
            ],
            'button_label' => ['ar' => 'المواضيع الطبية', 'en' => 'Medical topics'],
            'button_url' => '/topics/',
            'button2_label' => ['ar' => 'الأعضاء', 'en' => 'Members'],
            'button2_url' => '/members/',
            'sort' => 1,
            'is_active' => true,
        ]);
    }
}
