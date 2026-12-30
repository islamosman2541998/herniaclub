<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Content for the home sliders and topic cards:
 * - a title (ar/en) and a cover image for each activities video,
 * - a title (ar/en) under each gallery photo,
 * - a real photo for each medical topic (Unsplash License, free to use).
 * Only empty fields are filled, so anything already set in the dashboard stays as it is.
 * Matching is by file / slug, so a database where the ids differ is still safe.
 */
return new class extends Migration
{
    public function up(): void
    {
        $json = fn (string $ar, string $en) => json_encode(['ar' => $ar, 'en' => $en], JSON_UNESCAPED_UNICODE);
        $empty = fn ($value) => $value === null || $value === '' || $value === '[]' || $value === '{}'
            || (is_string($value) && ($d = json_decode($value, true)) !== null && is_array($d) && ! array_filter($d, fn ($v) => trim((string) $v) !== ''));

        // src => [ar, en, poster]
        $videos = [
            'assets/media/2023/05/WhatsApp-Video-2023-05-16-at-13.55.41.mp4' => ['لقاء نادي جدة لجراحة الفتق: الفتق حول الفغرة', 'Jeddah Hernia Club meeting: parastomal hernia', 'assets/media/videos/event-video-1.jpg'],
            'assets/media/2023/04/VIDEO-2023-04-04-22-22-29.mp4' => ['أمسية علمية للنادي بالتعاون مع الجمعية السعودية للجراحة العامة', 'A club scientific evening with the Saudi Society of General Surgery', 'assets/media/videos/event-video-2.jpg'],
            'assets/media/2023/05/WhatsApp-Video-2023-05-16-at-13.54.56.mp4' => ['اللقاء الثاني للنادي: إصلاح الفتق الإربي بالجراحة المفتوحة أو المنظار', 'The club’s 2nd meeting: open versus laparoscopic inguinal hernia repair', 'assets/media/videos/event-video-3.jpg'],
            'assets/media/2023/10/WhatsApp-Video-2023-10-16-at-19.09.48_24821c77.mp4' => ['لقاء «الجدل في رعاية مرضى جراحة الفتق» – أكتوبر 2023', '“Controversies on the care of hernia surgery patients” – October 2023', 'assets/media/videos/event-video-4.jpg'],
            'Is8yFEmZ1VI' => ['المؤتمر الخامس عشر للجمعية السعودية للجراحة العامة', 'The 15th Saudi General Surgery Society Congress', null],
            'assets/media/2024/03/whatsapp-1.mp4' => ['لقطات من المؤتمر الخامس عشر للجمعية السعودية للجراحة العامة', 'Highlights from the 15th SGSS Congress', 'assets/media/videos/event-video-6.jpg'],
            'g5yyzxO_8mw' => ['جراحة الفتق الروبوتية بالتعاون مع الجمعية السعودية للجراحة العامة', 'Robotic hernia surgery, with the Saudi Society of General Surgery', null],
        ];
        foreach ($videos as $src => [$ar, $en, $poster]) {
            foreach (DB::table('videos')->where('src', $src)->get() as $row) {
                $set = [];
                if ($empty($row->title)) {
                    $set['title'] = $json($ar, $en);
                }
                if ($poster && empty($row->poster) && is_file(public_path($poster))) {
                    $set['poster'] = $poster;
                }
                if ($set) {
                    DB::table('videos')->where('id', $row->id)->update($set + ['updated_at' => now()]);
                }
            }
        }

        $gallery = [
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.03.40.jpeg' => ['الندوة الأولى للارتجاع المعدي المريئي – جدة، يونيو 2023', 'The First GERD Symposium – Jeddah, June 2023'],
            'assets/media/2023/09/WhatsApp-Image-2023-09-18-at-16.01.36.jpg' => ['لقاء النادي مع الجمعية السعودية للجراحة العامة: الجدل في رعاية مرضى الفتق', 'Club meeting with SGSS: controversies on the care of hernia patients'],
            'assets/media/2023/09/WhatsApp-Image-2023-09-18-at-16.01.35.jpg' => ['برنامج لقاء 12 أكتوبر 2023 والمتحدثون', 'Programme and speakers of the 12 October 2023 meeting'],
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.09.22.jpeg' => ['لقاء النادي: تقنية الغرز الصغيرة والتئام الجروح', 'Club meeting: small-bites suturing and wound healing'],
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.09.22-1.jpeg' => ['صورة جماعية لأعضاء نادي جدة لجراحة الفتق', 'Group photo of the Jeddah Hernia Club members'],
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.07.25.jpeg' => ['لقاء MonoMax لنادي جدة لجراحة الفتق', 'Jeddah Hernia Club MonoMax meeting'],
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.06.27.jpeg' => ['درع شكر وتقدير من الجمعية السعودية للجراحة العامة', 'Appreciation award from the Saudi Society of General Surgery'],
            'assets/media/2023/05/WhatsApp-Image-2023-05-16-at-14.04.40.jpeg' => ['ورشة عمل LINX العملية مع الخبراء', 'Hands-on LINX workshop: meet the experts'],
        ];
        foreach ($gallery as $image => [$ar, $en]) {
            foreach (DB::table('gallery_images')->where('image', $image)->get() as $row) {
                if ($empty($row->caption)) {
                    DB::table('gallery_images')->where('id', $row->id)->update(['caption' => $json($ar, $en), 'updated_at' => now()]);
                }
            }
        }

        $topics = [
            'ahmed-burakan' => 'why-hernia-repairs-fail',
            'hernia-and-pregnancy' => 'hernia-and-pregnancy',
            'inguinal-hernia' => 'inguinal-hernia',
            'inguinal-hernia-how-and-when' => 'inguinal-hernia-how-and-when',
            'sports-hernia' => 'sports-hernia',
            'الفتق-الداخلي' => 'internal-hernia',
            'abdominal-wall' => 'abdominal-wall-reconstruction',
            'surgical-nets' => 'surgical-mesh',
            'hernia-repair-and-bariatric-surgery' => 'hernia-and-bariatric-surgery',
            'how-to-treat-hernia-resulting-from-surgeries' => 'incisional-hernia',
            'inguinal-hernia-in-children' => 'inguinal-hernia-in-children',
            'herniaa' => 'anastomotic-hernia',
            'gastroesophageal-reflux' => 'linx-reflux',
            'inguinal-hernia-repair' => 'inguinal-hernia-repair',
            'hiatal-hiatal-hernia' => 'hiatal-hernia',
            'علاج-الفتق' => 'hernia-treatment',
            'جراحة-الفتق' => 'hernia-surgery',
            'hernia-in-jeddah' => 'what-is-inguinal-hernia',
        ];
        foreach ($topics as $slug => $file) {
            $path = 'assets/media/topics/'.$file.'.jpg';
            if (is_file(public_path($path))) {
                DB::table('posts')->where('slug', $slug)->where(fn ($q) => $q->whereNull('featured_image')->orWhere('featured_image', ''))
                    ->update(['featured_image' => $path, 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        // content only; nothing to undo in the schema
    }
};
