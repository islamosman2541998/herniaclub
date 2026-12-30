# Jeddah Hernia Club — herniaclub.com

Laravel rebuild of the old WordPress site (Elementor + Phlox), with an admin dashboard that follows the drtjteam dashboard.

- **Laravel site + dashboard:** this folder (`C:\laragon\www\herniaclub`)
- **Static design (HTML):** `C:\laragon\www\herniaclub-frontend`. The Blade views were converted from it.

## Run locally

```powershell
composer install
copy .env.example .env    # then set DB_*, APP_URL, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate
php artisan migrate:fresh
php artisan wp:import-users C:\path\to\ju3na_users.sql --admin=1
php artisan db:seed
php artisan serve --port=8090
```

- **Site:** `/`. English lives under `/en/`.
- **Dashboard:** `/admin`. The path comes from `ADMIN_PATH` in `.env`.
- **Laragon:** after **Reload** the site is also served at `http://herniaclub.test`.

## Content and URLs

All of these share the site root, `/{slug}/`, exactly like the WordPress site. Some slugs are Arabic. The dashboard refuses a slug that is already taken by any of them.

| Type | What it is | Old WP equivalent |
|------|------------|-------------------|
| Page | about-us, management, members, topics, activities, اتصل-بنا, privacy-policy. The `template` field picks the layout. | pages |
| Member | Doctor profile pages. The president is shown on the management page. | member pages |
| Post | Medical topics. All of them appear in the activities blog (`/activities/page/N/`); `show_in_topics` adds them to the topics page. | posts |
| News | News items with a photo gallery and videos | news pages |

### Legacy URLs

- `?p=ID` and `?page_id=ID` redirect to the matching item through its WordPress ID.
- `/wp-content/uploads/*` redirects with a 301 to `/assets/media/*`.
- Extra rules live in **Dashboard → Redirects**.

## Users and passwords

`wp:import-users` copies the WordPress users with their existing password hashes.

- Supported hash formats: phpass `$P$` and WP 6.8 `$wp$2y$`.
- On a user's first successful login, `AuthController` checks the password with `App\Support\WordPressHash`, then re-hashes it with bcrypt.
- Users: drGaber (WP ID 1) is admin; everyone else is an editor.
- The admin account from `.env` is created by `AdminSeeder`.

The SQL dump contains password hashes and emails. Keep it out of the project and out of git.

## Dashboard

| Section | Controller |
|---------|------------|
| Topics, News, Members, Pages | `Admin\PostController`, `NewsController`, `MemberController`, `PageController` |
| Videos and photo gallery (home page activities section) | `VideoController`, `GalleryImageController` |
| Contact messages (from the contact form, with statuses and Excel export) | `MessageController` |
| Menus, Social links, Users, Redirects | matching controllers |
| Settings tabs: general, contact, home, login, SEO, tracking, performance | `SettingsController` |

Every section extends `Admin\CrudController`. A section is defined by `columns()`, `fields()` and `rules()`. Field types added for this site:

- `gallery`: several images, drag to reorder.
- `lines`: one value per line, stored as a JSON array.

## Notes

- Front assets are in `public/assets/css/app.css` and `public/assets/js/app.js`. Fonts (Hacen Tunisia), Tabler icons and Swiper load from CDNs.
- Media files downloaded from the old site are in `public/assets/media/YYYY/MM/`.
- Seed content is in `database/data/content.json`.
- Any save in the dashboard clears the page cache, through `SiteCache::flush()`.
- Loading screen between pages: `resources/views/front/partials/loader.blade.php` (logo `public/assets/img/logo-mark.png`, styles at the end of `app.css`). It is configured in **Settings → Loading screen**.
- Home hero: slides live in the `hero_slides` table and are managed from **Hero slider** in the dashboard. Each slide has its own photo and an optional phone photo, title, text, two buttons with their style, text position and colour, the part of the photo that stays in view, and the layer's colour, strength and style. **Settings → Home → Hero** holds what applies to the whole slider: height on desktop and phone, title size, autoplay, time per slide, transition type and speed, looping, pause on hover, arrows, dots, zoom, text animation and the red lines. One slide shows as a still photo; two or more become a Swiper slider. The first slide is the club's own operating-room photo. The second, `public/assets/media/hero/surgical-team.jpg`, is by the National Cancer Institute on Unsplash and is free to use under the Unsplash License.
- Home activities: the videos and the photos are two sliders (Swiper: arrows, drag, dots, autoplay that stops once a visitor plays a video). **Settings → Home → Video and photo sliders** holds, for each one: on/off, heading (ar/en), cards shown on large screens, autoplay and its interval, looping and the title under each card. Each card's title is the video's *Title* (Videos & photos → Videos) or the photo's *Caption* (→ Photo gallery). An uploaded video with a *Poster* image shows that image and loads the file only when played. The migration `2026_12_30_000001_fill_activity_titles_and_topic_images` filled the titles, the covers (frames taken from the videos, in `public/assets/media/videos/`) and the topic photos, only where they were empty.
- Medical topic cards show the topic's *Featured image* across the top; a topic without one keeps the icon from Settings. The photos in `public/assets/media/topics/` are from Unsplash, free to use under the Unsplash License.
- Inner page hero: photo, layer colour and strength are set in **Settings → General → Page look**.
- Animations: as visitors scroll, sections and cards animate in, and cards in a row come in one after another. Section-title lines draw themselves, photos open behind a red curtain, topic icons pop in, and the inner page hero title rises. Cards also have hover effects: a red line and a glow that follows the mouse. The code is the `Animations` block in `app.css` and the reveal part of `app.js`. Everything is set in **Settings → General → Animations**: on/off, style (rise, fade, zoom, slide, flip), on phones, speed, delay between cards, photo curtain and card effects. Nothing plays behind the loading screen, and visitors who ask their system for reduced motion see none.
- All 19 medical topics and all 5 news items have English titles and bodies (stored in `database/data/content.json` and editable in the dashboard).

### الفوتر
- الإعدادات ← تاب «الفوتر»: شريط الدعوة للتواصل (عنوان، نص، زر ورابطه، زر الاتصال)، نبذة تحت اللوجو، عناوين الأعمدة، عمود أحدث المواضيع وعدده، عمود بيانات التواصل، والشعار الباهت في الخلفية.
- روابط عمود «روابط سريعة» بتتعدل من القوائم (مكان: الفوتر). الهاتف والبريد والمدينة من تاب «التواصل»، وحقوق النشر من تاب «عام».
- عنوان فاضي في لغة = العنوان الافتراضي المترجم للغة دي.

### SEO والإعلانات
- الأحداث: «Lead» عند إرسال نموذج التواصل بنجاح، و«Contact» عند الضغط على رابط اتصال أو بريد أو واتساب في أي صفحة (public/assets/js/app.js ← window.dtTrack). بتتبعت لكل منصة مفعّلة في تاب «الإعلانات والتتبع».
- الإعدادات متخزنة في الكاش (`php artisan config:cache`) علشان Laragon على ويندوز مايخلطش بين .env بتاع المشاريع. بعد أي تعديل في .env أو config شغّل `php artisan config:cache` تاني.
- أول أدمن: ADMIN_EMAIL و ADMIN_PASSWORD في .env (بيتقروا من config/app.php). الـ seeder بيرفض يعمل الحساب لو الباسورد فاضي.

