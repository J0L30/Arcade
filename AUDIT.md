# تقرير الفحص العميق لمشروع Arcade (CloudArcade CMS)

التاريخ: 2026-12-15
النطاق: كل ملفات PHP في المستودع (56 ملف).
طريقة التحقق: فحص بالقراءة سطراً بسطر + فحص صياغة PHP 8.5 لكل الملفات + 14 اختباراً للدوال الخالصة.

---

## 1. الملفات الناقصة: قائمة دقيقة وما يمكن إعادة كتابته

المستودع ناقص. القائمة أدناه مبنية على قراءة مواضع الاستدعاء في الكود الحالي فقط، لا على تخمين المحتوى الأصلي.

### 1.1 الملفات الستة المطلوبة

| الملف الناقص | من يطلبه | ما يجب أن يوفره (مؤكد من الكود) | هل يمكن إعادة كتابته من الكود الموجود؟ |
|---|---|---|---|
| `includes/version.php` | `config.php:13` | الثابت `VERSION`. يستخدم في 25 موضعاً: رقم الكاش `?v=VERSION`، إرسال `v=VERSION` إلى `api.cloudarcade.net`، فحص تحديث القالب والإضافة، والمقارنة `to_numeric_version(VERSION)`. | **لا.** الهيكل بسيط (تعريف ثابت واحد) لكن قيمة الإصدار غير موجودة في أي ملف بالمستودع، والتخمين يكسر فحص التحديثات. تجلب القيمة من الحزمة الرسمية. |
| `includes/sub-folder.php` | `includes/load-settings.php:5` | الثابت `SUB_FOLDER`. القيمة من الكود إما `''` للتركيب على الجذر أو `'folder/'` (بشرطة مائلة في النهاية): `DOMAIN = '.../' . SUB_FOLDER`، و`index.php:42-43` يحذف `/` ويقارن بأول جزء من الرابط. | **نعم، بأمان نسبي.** ثابت واحد فقط ويمكن تحديد قيمته من مسار التركيب. الأصل قد يحتوي كشفاً تلقائياً غير معروف، لكن القيمة الفعلية هي نفسها. |
| `includes/sessions.php` | `init.php:17` (كل طلب يحمّل `init.php`) | (1) الثابت `USER_ADMIN` غير المعرّف في أي ملف آخر، وتستخدمه فحوص الصلاحية في `admin/admin-functions.php:5` و`admin/request.php:16` و`admin/dashboard.php:15` و`sitemap.php:18` وغيرها. (2) المتغير العام `$login_user` (كائن `User` أو null) غير المعطى في أي ملف آخر، وتستخدمه القوالب و`api.php` و`comment.php`. (3) مصدر الجلسة هو `$_SESSION['username']` (يضبطه `Auth.php:8` عند استرجاع كوكي الدخول). الدوال المتاحة: `User::getByUsername()` و`is_user_admin()` و`str_encrypt()` و`CA_Auth::insert()`. | **جزئياً.** الحد الأدنى المضمون يمكن كتابته: تعريف `USER_ADMIN` من دور `$login_user`، وتحميل `$login_user` من `$_SESSION['username']`. لكن **معالج تسجيل الدخول غير موجود في أي ملف بالمستودع** (لا كود يكتب `$_SESSION['username']` غير `Auth.php`)، وجداولا `loginlogs` و`login_history` موجودان في `db/tables.sql` بلا مستخدم. فلا نعرف هل كانت الجلسة تسجل الدخول أو السجلات أو تمديد الجلسة. |
| `includes/page-login.php` | `admin.php:13` (عند غياب `$_SESSION['username']`)، ومسار `viewpage=login` في `index.php`، و`admin/dashboard.php:11` يحوّل إليه | صفحة دخول تنشئ `$_SESSION['username']` وتتحقق من كلمة السر (`password_verify`) وتستدعي `CA_Auth::insert(str_encrypt($username,'f'))` حسب ما يظهر من `Auth.php` و`commons.php`. تنسيقات `.login-form` و`.login-container` موجودة في `admin/style/admin.css`. | **لا كاستعادة.** يمكن كتابة بديل آمن جديد (نموذج + تحقق + جلسة + توكن)، لكن الشكل والحقول والرسائل والتحويلات وسلوك CSRF غير معروفة. هذا كود جديد لا إعادة كتابة من كود موجود. |
| `content/themes/theme-functions.php` | `index.php:167` (ويحل محل `includes/game_list.php` منذ 1.6.4 حسب تعليق الملف) | الدوال التي يناديها القالب ولا وجود لتعريفها في أي ملف: `fetch_games_by_type($type,$amount,$page=0,$count=false)` ويعيد مصفوفة فيها `['results']`؛ `fetch_all_categories()`؛ `fetch_similar_games($game,$amount)`؛ `render_pagination($total_page,$cur_page,8,'category',$slug)`؛ `render_game_comments($game_id)`؛ `can_show_leaderboard()`؛ `get_page_title()`؛ `the_canonical_link()`؛ `the_html_attrs()`. | **جزئياً.** الأسماء والتوقيعات مؤكدة من مواضع الاستدعاء، والتنفيذ غير معروف. يمكن كتابة البديهيات من دوال موجودة (`get_game_list()` في `game_list.php`، `get_all_categories()` في `commons.php`)، لكن محتوى HTML للترقيم والتعليقات ورابط canonical وشرط لوحة الصدارة غير معروف. لا تعد استعادة مطابقة. |
| `vendor/HTMLPurifier/HTMLPurifier.auto.php` | `includes/commons.php:154` داخل `html_purify()`، وتستدعيها `admin/request.php` (11 موضعاً) و`includes/cron.php:81-82` عند حفظ الوصف والتعليمات والمحتوى | مكتبة HTMLPurifier كاملة (ومجلد `vendor/` كله غير موجود). | **لا.** مكتبة خارجية لا يعاد كتابتها يدوياً. تجلب من المصدر الرسمي أو الحزمة الأصلية. بدونها يتوقف حفظ اللعبة أو الصفحة في لوحة الإدارة بخطأ فادح. |

### 1.2 ملفات ناقصة أخرى يطلبها الكود (ليست في القائمة الستة)

| الملف الناقص | من يطلبه | ما يوفره (مؤكد من الكود) | إعادة الكتابة |
|---|---|---|---|
| `includes/plugin.php` | `index.php:19` و`admin.php:7` و`sitemap.php:9` و`admin/dashboard.php:21` و`admin/request.php:1100` (بلا شرط) | `load_plugins('index')` و`load_plugin_headers()` و`load_plugin_footers()` و`is_plugin_exist()` و`get_plugin_info()` (تُرجع مفاتيح `name` و`version` و`website` و`author` و`description` و`dir_name` و`path` و`documentation`) والثابت `PLUGIN_PATH` والمتغير `$plugin_list`. | **لا بأمان.** واجهة الدوال معروفة من النداءات، لكن آلية الخطافات (hooks) وصيغة معلومات الإضافة غير معروفتين. |
| `includes/page-homepage.php` و`page-game.php` وبقية الصفحات | `index.php:174-185` (المسارات في `admin/request.php:917`: game, category, page, search, tag, login, register, user, post, full, splash) | الموجود فقط: `page-404.php` و`page-archive.php` و`page-category.php`. القالب فيه `home.php` و`game.php` فقط. | صفحات `page-*` غلاف رقيق للقالب، لكن صفحات search/tag/user/register/post/full/splash غير موجودة في `includes/` ولا في القالب، فلا يعرف محتواها. |
| `content/themes/dark-grid/parts/navigation-top.php` و`navigation-categories.php` و`sidebar.php` | `includes/header.php` و`game.php` في القالب | أجزاء واجهة القالب (ومجلدا `style/` و`js/` في القالب و`locales/` غير موجودة كذلك). | لا. محتواها غير موجود. |

### 1.3 ملفات ليست ناقصة

`connect.php` ينشئه `install.php` من `connect-sample.php`. و`admin/rf_execute.php` ملف مؤقت يُكتب ثم يحذف. و`index_static.php` و`options.php` في القالب و`posts/Post.php` في الإضافة كلها مشروطة بـ`file_exists` فهي اختيارية.

النتيجة: أي طلب إلى `index.php` يتوقف بخطأ فادح (Fatal error). لا يمكن «تشغيل» الموقع قبل إعادة هذه الملفات من الحزمة الأصلية.

---

## 2. العيوب الأمنية

| # | الخطورة | المكان | المشكلة | الحالة |
|---|---|---|---|---|
| 1 | حرجة | `includes/api.php` (`get_scoreboard`) | قيمة `amount` تأتي من `POST` وتلصق مباشرة في `LIMIT` = حقن SQL بلا تسجيل دخول | أُصلح |
| 2 | حرجة | `classes/Game.php` | قيمة `$sort` تلصق مباشرة في `ORDER BY` = حقن SQL | أُصلح بقائمة سماح `safe_order()` |
| 3 | عالية | `includes/commons.php` | `esc_url()` كانت تعيد النص كما هو = XSS | أُصلح |
| 4 | عالية | `config.php` | `display_errors=1` وطباعة الاستثناء = تسريب مسارات وبيانات | أُصلح |
| 5 | عالية | `classes/Auth.php` | كوكي الدخول بلا `HttpOnly` و`SameSite`، وتوليد رمز ضعيف، ومسح الكوكي خطأ | أُصلح |
| 6 | عالية | `includes/captcha.php` | `session_start` بعد الإخراج، `rand()` ضعيف، حجم خط 30 غير صالح | أُصلح |
| 7 | عالية | `.htaccess` | `db/tables.sql` و`connect.php` و`classes/` متاحة للويب | أُصلح |
| 8 | متوسطة | `install.php` | كلمة سر قاعدة البيانات تكتب بلا هروب، حقل كلمة السر نص ظاهر، حد 6 أحرف | أُصلح |
| 9 | متوسطة | `classes/Game.php::delete()` | حذف مجلد خارج `games/` إذا كانت قيمة `url` سيئة | أُصلح |
| 10 | متوسطة | كل النماذج والمعالجات | لا حماية CSRF | أضفت `csrf_token/field/verify`، والتوصيل يحتاج تعديل واجهة الإدارة |
| 11 | متوسطة | `classes/Auth.php::decrypt()` | مفتاح `'f'` و IV ثابت في الكود | لم أعدله: الطرف المشفر في `sessions.php` الناقص |
| 12 | متوسطة | `includes/comment.php` | النص يخزن بلا هروب ويعاد داخل JSON | يحتاج قراراً في القالب |

---

## 3. عيوب منطقية (أُصلحت)

1. `Game::getDraftList()` كان يعد كل الألعاب بدل المسودات.
2. `Game::getListByTag()` كان يعد كل الألعاب بدل ألعاب الوسم.
3. `Game::searchGame()` كان يعد المسودات مع المنشور.
4. `Game::getListBySource()` كان يعد غير المنشور.
5. `Game::update()` ينهار إذا لم يكن اسم التصنيف موجوداً (`Category::getByName` يعيد null).
6. `includes/comment.php` كان يكتب الشهر مكان الدقيقة: `date('Y-m-d H:m:s')`.
7. `User::array_id_exist()` شرط `||` كان خطأ، صُحح إلى `&&`.
8. `includes/api.php` كان ينهار إذا كان اللاعب أو اللعبة محذوفاً.

---

## 4. ما تحقق منه فعلاً

- فحص صياغة PHP 8.5: 56 ملفاً، صفر أخطاء.
- 14 اختباراً للدوال الخالصة: كلها ناجحة (قائمة سماح الترتيب، `esc_url`، CSRF).
- لم أشغل الموقع: لا PHP ولا MySQL في الجهاز، والملفات الناقصة في القسم 1 تمنع ذلك.
- لم أفتح أي صفحة في متصفح.

---

## 5. صفحات ومزايا أقترحها (مرتبة)

الأولوية للملفات الناقصة أولاً، ثم الأمن، ثم المزايا:

1. استعادة الملفات الناقصة (شرط للتشغيل).
2. CSRF في `admin/request.php` و`includes/api.php` و`includes/comment.php` مع إرسال الرمز من `js/api.js`.
3. صفحة `/tag/{slug}` (وسم): الكود موجود في `Game::getListByTag` ولا توجد صفحة له.
4. صفحة `/random` لإطلاق لعبة عشوائية.
5. صفحة `/leaderboard` لكل الألعاب (الكود موجود في `get_scoreboard`).
6. صفحة `/collections` تعرض كل المجموعات.
7. خريطة موقع ديناميكية + `robots.txt`.
8. صفحة إعدادات حساب للاعب: تغيير كلمة السر والصورة.
9. صفحة `/pwa` أو manifest لتشغيل الموقع كتطبيق.
10. حماية تسجيل الدخول: `session_regenerate_id()` بعد الدخول.

---

## 6. جواب الأسئلة الأربعة قبل إعادة صياغة الطلب

**(1) ما يفعله المحترف ولا تطلبه أنت:**
- لا يطلب «فحص كل شيء». يحدد سطح الهجوم: نقاط الدخول غير الموثقة، المدخلات التي تصل إلى SQL أو HTML أو الملفات.
- يبدأ بميزانية أمنية: ما البيانات التي تُسرق لو اخترق الموقع؟
- يترك أثراً قابلاً للتراجع: فرع، تغيير صغير لكل عيب، دليل قبل/بعد.
- يفرق بين «لا يعمل» و«غير آمن». الناقص أولاً.

**(2) المادة الخام التي يبدأ منها:**
- المستودع نفسه على الفرع الحقيقي، وليس ملخصاً ولا «قائمة عيوب» جاهزة.
- سجل Git، وملف schema (`db/tables.sql`)، وسياسة الخادم (`.htaccess`).
- سجلات الخطأ، وحركة HTTP الحقيقية (Burp/ZAP)، وتقارير الاعتماد (composer audit).

**(3) الطرق والأدوات:**
- `php -l` على كل ملف (فحص صياغة).
- PHPStan أو Psalm (تحليل ساكن)، وSemgrep أو CodeQL (أنماط أمنية).
- OWASP Top 10 Checklist، وتتبع تدفق البيانات: `$_POST → SQL → HTML`.
- اختبارات PHPUnit للدوال الخالصة، ثم اختبار متصفح (Playwright) بعد استعادة التشغيل.

**(4) ما يثبت النتيجة غيري وغيرك:**
- فحص صياغة ناجح + اختبارات ناجحة على الدوال.
- تقرير أداة مستقلة (Semgrep/PHPStan) بلا تحذيرات عالية.
- طلب على السيرفر الحقيقي يعيد 200 ويطبع النتيجة المتوقعة.
- مراجعة ثانية من شخص آخر (diff review) على كل تغيير.

### إعادة صياغة الطلب (استخدم هذه)

> في مستودع Arcade:
> 1. أولاً، أكد أن الموقع يعمل: شغّل `php -l` على كل الملفات، واذكر كل الملفات المطلوبة وغير الموجودة. لا تخترع محتواها.
> 2. اعمل على فرع منفصل. لا تعدل أكثر من 30 سطراً في كل تغيير.
> 3. افحص فقط المدخلات التي تأتي من المستخدم وتصل إلى SQL أو HTML أو نظام الملفات. لكل عيب: الملف، السطر، الدليل، والخطورة.
> 4. أصلح العيوب الحرجة والعالية فقط. لكل إصلاح: أصغر تعديل ممكن، دون كسر الواجهة.
> 5. أضف اختباراً لكل دالة خالصة أصلحتها، وشغّله.
> 6. اكتب تقريراً في `AUDIT.md`: ما أصلح، ما لم يصلح ولماذا، وما تحقق منه فعلاً.
> 7. لا تشغل ما لا يمكن تشغيله. اذكر بوضوح ما لم تجربه.

---

## 7. قائمة التغييرات

| الملف | التغيير |
|---|---|
| `classes/Game.php` | `safe_order()`، حدود `LIMIT`، إصلاح العدّ، حارس التصنيف، حذف آمن للملفات |
| `classes/Auth.php` | رمز عشوائي قوي، كوكي HttpOnly/SameSite/Secure، مسح صحيح للكوكي |
| `classes/User.php` | تصحيح شرط `array_id_exist` |
| `includes/commons.php` | `esc_url()` حقيقي، `esc_attr`، `esc_html`، دوال CSRF |
| `includes/captcha.php` | ترتيب الجلسة، `random_int`، خط صالح، رؤوس منع التخزين |
| `includes/api.php` | تقييد `amount`، حماية null، تحقق من النقاط |
| `includes/comment.php` | تصحيح صيغة الوقت |
| `config.php` | إخفاء الأخطاء إلا عند `CLOUDARCADE_DEBUG=1` |
| `install.php` | حقل كلمة سر، حد 8، هروب كلمة سر القاعدة، `chmod 0640` |
| `.htaccess` | منع الوصول إلى `db/` و`classes/` و`connect.php` والملفات الحساسة |

---

## 8. Runtime verification (2026-12-15)

The site was installed and run locally with PHP 8.4.6 and MariaDB 11.4.5. Both runtimes live in `/tmp` and are not part of the repository.

Verified with HTTP requests and a real browser:

- Installer: database connection, table creation, admin account.
- Admin login, logout, remember-me cookie and session restore.
- Front-end routes: home, game, category, search, tag, user, login, register, full, splash, 404.
- Registration with captcha, duplicate checks, login with a wrong password.
- Comments: post, reply, load, delete. Votes and favorites.
- Profile edit: email, birth date, gender, avatar, bio, optional password.
- Admin: game add (zip upload), edit, page add/edit/delete, category add/edit, collection add/edit, settings save, dashboard statistics chart.
- Static assets, theme CSS/JS, admin fonts, default avatars.
- 404 pages now return HTTP 404.

Fixes made in this pass:

- Rebuilt the missing core files and theme parts listed in section 1.
- Added `admin/stats-data.php` and a working Chart.js dashboard chart.
- Added profile editing to `includes/page-user.php`.
- Fixed comment replies: the server now accepts `parent_id` from the comment script.
- Added missing Poppins fonts, default avatars 4-9, and `content/themes/dark-grid/info.json`.
- Set the bundled theme to `dark-grid`.
- Set `use_https` to `1` for the HTTPS preview. Set it to `0` only for plain HTTP local development.

Not verified:

- Payment, licensing and update-server calls.
- Plugin install/update and remote game import.
- Email sending.
- Apache/Nginx rewrite rules. Testing used a PHP router that emulates `.htaccess`.
- Real third-party game packages beyond the test game.

---

## 9. Apache and real game zip test (2026-12-15)

Ran Apache 2.4.58 (Ubuntu package, extracted in `/tmp`) with `AllowOverride All`, the repository `.htaccess` and PHP 8.3 FPM. Tested over HTTP on port 8088.

Checked:

- Pretty URLs: home, game, category, search, tag, user, login, register, full, splash, 404.
- `.htaccess` blocks: `connect.php`, `connect-sample.php`, `db/`, `classes/`, `includes/*.json`, `.sql` and `.log` files return 403.
- Static files: theme CSS/JS, images, thumbs, admin fonts, game folders.
- Admin: login, dashboard, stats endpoint, game data endpoint, real zip upload.
- Real game zip (Star Catcher: `index.html`, CSS, JS, `thumb_1.png`, `thumb_2.png`): uploaded through the admin form, extracted to `games/star-catcher`, thumbnails copied to `thumbs/`, new category and tags created, game page and assets return 200.
- Visitor and user flows: register with captcha, login, comments, replies, votes, favorites, profile edit.
- Missing static files return the 404 page with HTTP 404.

Fixed in this pass:

- `.htaccess`: the rewrite rule dropped existing query strings, so `/search/?slug=test` showed an empty search on Apache. Added `[QSA,L]`.
- `index.php`: direct `/index.php` returned a 404. It now shows the home page.

Notes:

- The Apache test ran over plain HTTP, so `use_https` was `0` during the test. It was set back to `1` for the HTTPS preview.
- The uploaded game was played in the browser through the preview server. Through Apache, the game page and all game files were checked over HTTP.
- Not checked: Apache over HTTPS, mod_php, a subfolder install, or a live hosting provider.

---

## 10. Public theme redesign — "Midnight Arcade" (2026-12-15)

Redesigned the public `dark-grid` theme around four rules: game first, mobile first, one clear action per area, and keyboard access for every control.

Changed:

- New visual system in `style/style.css`: dark stage surfaces, lime accent, Space Grotesk headings with Manrope body text, softer cards, clear focus rings, reduced-motion support, dark form controls.
- Header: sticky full-width bar, working mobile menu (`#navb` target added), search inside the menu on small screens, account menu as a native dropdown for profile, edit and logout, active category highlight.
- Home and archive: featured first card with overlaid title, hover/focus play badge, responsive 2/3/4/5 column grid, "Load more" button hidden when there are no more games.
- Game page: side-by-side layout with sticky sidebar on desktop, game stage scales fixed-size games to fit any screen, fullscreen targets the stage so the game stays fitted, vote and favorite controls are real buttons with labels, empty leaderboard panel hidden, similar-games section hidden when empty.
- Comments: replies now sit under the parent comment instead of beside it; reply indentation and borders fixed.
- Recovery: 404 page shows one clear message and a "Back to home" button.
- Brand: replaced `images/cloudarcade-logo.png` with a crisp transparent wordmark.

Checked in the preview browser (Chrome) at 1440px and 390px, as guest and as user `player1`:

- Home, category, game, login, profile, profile edit and 404 pages render without horizontal overflow.
- Mobile menu opens and closes; search and Home link become visible.
- Account menu opens and fits inside the 390px viewport.
- Comments and replies load after login; the reply sits indented under its parent.
- Star Catcher stage fits its container on mobile (307x200) and desktop; the game inside has no scrollbars. Fullscreen opens the stage and keeps the 16:10 frame fitted.
- PHP syntax checks pass for all changed theme files; JavaScript syntax checks pass for `script.js` and `custom.js`.

Not checked:

- Firefox and Safari.
- A real phone or touch device.
- Very long titles, bios or translated text.
- The admin panel, which uses its own styles.

Notes:

- The local test game CSS was adjusted so Star Catcher fits its player frame. This file is in `games/`, which is ignored by Git.

---

## 11. Technical and on-page SEO upgrade (2026-12-15)

Guide checked: current Google Search Central docs — SEO Starter Guide, the generative AI optimization guide (crawlable HTML, clear structure, indexable pages), and the sitemap guide.

Added or fixed:

- `robots.php` + `.htaccess` rewrite for `/robots.txt`: public rules that allow pages and assets, block admin/private code, search, login, register, user and splash pages, and point to the absolute sitemap URL.
- `sitemap.php` + `.htaccess` rewrite for `/sitemap.xml`: public dynamic XML with home, visible categories, published games, used tags and blog posts (if plugin active). Games include `lastmod`. Admin POST button still writes a static `sitemap.xml`.
- `ca_seo_head()` in `content/themes/theme-functions.php`: one source for description, robots, canonical, Open Graph, Twitter card, theme color and JSON-LD. Titles and descriptions are trimmed safely to 160 characters on word boundaries.
- Canonical URLs: set per page (home, game, category, tag, search, login, register, user, splash, 404). Removes tracking query strings; keeps pagination paths.
- Robots control: `index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1` on public pages; `noindex, follow` on search, login, register, user profiles, splash, fullscreen player and 404. 404 has no canonical.
- Structured data (JSON-LD): `Organization` + `WebSite` with `SearchAction` on home; `VideoGame` (genre, platform, free offer, publish date, aggregate rating when votes exist) + `BreadcrumbList` on game pages; `CollectionPage` + `BreadcrumbList` + `ItemList` on category and tag pages. No schema on noindex pages.
- Meta titles and descriptions:
  - Game: `{game} - Play Online Free | {site}` with description fallback when the game has no description.
  - Category / tag: `{name} Games - Play Online Free | {site}` with useful fallback description.
  - Search: cleaner title and description when the query is empty.
- Visible breadcrumbs with `aria-current` on game, category and tag pages; archive/tag/search headings are now `h1`; breadcrumb CSS added.
- Default social share image `images/og-default.png` (1200x630) used when a page has no game thumbnail.
- `html lang` now follows the site language setting, not only `?lang=`.
- `includes/page-full.php`: added `noindex` and canonical to the main game page.
- `.htaccess` SEO rewrites placed before the front-controller rule.

Checked:

- Apache 2.4.58 + PHP 8.3 FPM with real `.htaccess`: `/robots.txt` 200 text/plain, `/sitemap.xml` 200 application/xml, sitemap XML parses with 10 URLs (home, 3 categories, 2 games, 4 tags); game canonical and robots tags are correct.
- Preview site: home, game, category, tag, search, login, register, user, 404 and fullscreen pages return expected status. Each public page has one title, one description, canonical, robots, OG/Twitter tags and valid JSON-LD. Noindex pages emit no schema. JSON-LD parses with no errors.
- `sitemap.xml` and `robots.txt` on the HTTPS preview use the preview domain.
- Chrome preview at 1440px and 390px: breadcrumbs render on game/category/tag, `h1` count is 1, no horizontal overflow, no console errors.
- PHP lint passes for all changed files.

Not checked:

- Submitting the sitemap in Google Search Console or Rich Results Test (needs a live public domain and property access).
- Admin POST "Generate sitemap" with a browser session.
- Very large catalogs (45,000 game cap per sitemap) or sitemap index splitting.
- Local business / Google Business Profile items (not applicable to this online game site).
