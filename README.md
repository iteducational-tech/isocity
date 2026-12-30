# ISO CITY — Education & Technology Website

## وصف المشروع | Project Description

موقع ويب لشركة **ISO CITY** — أول مركز تصنيع تكنولوجيا متقدم بالذكاء الاصطناعي في الأردن. يعرض الموقع منتجات الشركة من أجهزة تعليمية وتقنية مصنعة محلياً لمنطقة الشرق الأوسط وشمال أفريقيا.

---

## البنية التقنية | Tech Stack

- **Backend**: PHP 8.3+ (built-in dev server)
- **Frontend**: Vanilla HTML/CSS + Tailwind CDN (utility classes only)
- **Fonts**: Google Fonts — **Rajdhani** (headings) + **Exo 2** (body)
- **Design System**: CSS custom properties (`:root` vars)
- **No JS frameworks** — plain vanilla JS for interactivity (parallax, sliders)

---

## نظام الألوان | Design System (CSS Variables)

```css
:root {
  --brand-blue: #1a6fc4;    /* Primary — buttons, links, active states */
  --brand-green: #2db84b;   /* Secondary — accents, badges */
  --brand-yellow: #f5c518;  /* Tertiary — highlights */
  --brand-dark: #0a0e1a;    /* Footer background */
  --nav-h: 56px;            /* Navbar height */
}
```

---

## هيكل الملفات | File Structure

```
ايزو سيتي ويب/
├── *.php                      # صفحات الموقع (كل صفحة = رابط، لا تُنقل من هنا)
├── .htaccess, favicon.ico, README.md
│
├── app/                       # config, helpers, lang/<en|ar>/<page>.php (نصوص الموقع)
├── includes/                  # header / nav / footer والقوالب المشتركة
├── admin/                     # لوحة التحكم
├── database/                  # ملفات SQL (schema, seeders, imports)
├── tools/                     # سكربتات صيانة
├── docs/                      # مستندات العمل (مواصفات الأجهزة، الرخصة، ملف اللوجو) — محمية من الويب
│
├── assets/
│   ├── css/  js/  data/  icons/  brand/
│   ├── photos/                # صور الموقع الجاهزة (webp)، ومنها hero-pic.webp
│   ├── videos/                # hero-1080/720.mp4 (فيديو الهيرو) + card-*.mp4 (كاردات الحلول، 960×720)
│   ├── partners/              # لوجوهات الشركاء + trimmed/ (اللي بتعرضها الصفحات)
│   ├── logo_companys/         # مكان إضافة اللوجوهات الجديدة (الأصل)
│   ├── alawneh/               # الصور الأصلية الخام قبل التعديل
│   ├── tablet/ laptop/ monitor/ minipc/ edu__screen/ thumbs/   # صور المنتجات
│   └── *.jpg / *.png          # صور صفحات المنتجات القديمة وog-image.jpg (مسارها محفوظ بقاعدة البيانات)
│
├── content-archive/           # نسخ احتياطية وملفات غير مستخدمة (لا شيء يُحذف)
│   └── unused-files-2026-12-13/   # ترتيب 13-12-2026، والقائمة الكاملة بـ MOVED.txt
└── isocity-v2/                # نسخة تجريبية قديمة منفصلة
```

---

## كيفية عمل القالب PHP | PHP Template System

كل صفحة PHP تحدد متغيرات قبل include الـ header:

```php
<?php
$page_title  = 'عنوان الصفحة — ISO CITY';
$active_page = 'home';       // يحدد أي رابط بال navbar يكون active
$base_path   = '';            // مسار نسبي لو الصفحة بمجلد فرعي (مثلاً '../')
$extra_css   = <<<'CSS'
<style>
  /* أي CSS خاص بالصفحة هنا — يستخدم nowdoc لتفادي مشاكل الاقتباس */
</style>
CSS;
include 'includes/header.php';
?>

<!-- محتوى الصفحة -->

<?php include 'includes/footer.php'; ?>
```

**ملاحظة مهمة**: جميع الصفحات تستخدم **nowdoc** (`<<<'CSS'`) لكتابة `$extra_css` بدلاً من الاقتباس العادي، لتفادي مشاكل single quotes في CSS (`font-family` وغيرها).

---

## القائمة الرئيسية (Navbar)

الـ navbar محدد في `includes/header.php` ويحتوي على:

```
Home | About Us | Partners | Our Solutions | Products | Production Line | College | Contact Us
```

- الروابط تستخدم `$active_page` للتحديد (حالياً `'home'` و `'products'` فقط مفعلين)
- الروابط الأخرى (`#`) لم تُنشأ صفحاتها بعد

---

## تفاصيل كل صفحة | Page Details

### 1. `index.php` — الصفحة الرئيسية
- **Hero**: نص على جهة وفيديو جولة الحرم على الجهة الثانية (`assets/videos/hero-1080.mp4`، والموبايل `hero-720.mp4`؛ الصورة الأولى `assets/photos/hero-video-poster.webp`)
- كاردات الحلول الأربعة: `card-classroom`، `card-assembly-line`، `card-robot`، `card-test-chambers` (و`card-key-testers` احتياط)
- الفيديوهات بتوقف لما تكون برا الشاشة، وما بتتحرك لمن مفعّل تقليل الحركة (`assets/js/reveal.js`)
- الفيديوهات الخام الأصلية في `content-archive/raw-videos-2026-12-14/` (برا git)
- شريط متحرك (marquee) بعد الـ hero
- قسم فئات المنتجات (category grid)
- قسم "لماذا ISO CITY" مع إحصائيات

### 2. `isocity-laptops.php` — صفحة اللابتوبات والحواسيب
- **Hero تفاعلي** (560px ارتفاع): 
  - صورة لابتوب حقيقية (`lapp1112.png`) بحجم 600×410px
  - دائرة سعر (`price-badge`) 160px تغطي نصف اللابتوب (position: `right:60px; bottom:120px`)
  - 6 كرات زخرفية (orbs) مع parallax عند تحريك الماوس
  - خلفية موجة SVG (`wave-bg`)
  - **6 شرائح (slides)** تتبدل تلقائياً كل 4200ms:
    1. Education Pro → `lapp1112.png`
    2. Business Elite → `lap1.jpg`  
    3. Gaming Beast → `lap2.jpg`
    4. Mini PC Power → `mini_pcs.webp`
    5. All-in-One → `mon1.jpg`
    6. Workstation → `cpu.jpg`
  - كل شريحة تغير العنوان والسعر والصورة مع fade transition
- featured slider banner (gradient أزرق داكن)
- subcat tabs (تبويبات فرعية)
- sidebar مع فلاتر + شبكة بطاقات المنتجات

### 3. `isocity-tablets.php` — صفحة التابلتات
- Hero مع إحصائيات وصورة SVG عائمة
- featured slider banner
- subcat tabs + sidebar filters + product grid
- نفس الهيكل العام مع CSS خاص بالصفحة

### 4. `products.php` — صفحة جميع المنتجات
- Hero بخلفية gradient + نمط SVG متكرر
- breadcrumb
- **7 فئات منتجات**:
  1. **Tablets**: SP110T, SP119T
  2. **Screens**: SP752K/W + Trolley, SP862K/W + Trolley
  3. **Mini PCs**: i5-12450, N100/N150
  4. **Laptops**: Education Pro, Business Elite
  5. **AIO Machines**: 24" AIO (model 1), 24" AIO (model 2)
  6. **Monitors**: 24", 27", 32" Curved
  7. **Education Products**: Fundamental Programming Box, Advanced Programming Box, AIoT Smart Home Kit
- بعض المنتجات تستخدم صور حقيقية والبعض emoji كـ placeholder

### 5. `product_page.php` — صفحة تفاصيل المنتج
- صورة المنتج + اسم + وصف + مواصفات
- أزرار شراء/مقارنة

### 6. `tablets.html` — نسخة HTML مستقلة
- ليست PHP — تحتوي CSS + HTML بالكامل في ملف واحد
- الـ navbar محدث ليطابق بقية الصفحات
- تحتوي: topbar, nav, breadcrumb, page hero, subcat nav, feature banner slider, sidebar filters, product grid (6 cards), pagination, footer

---

## ملف الستايل المشترك | `assets/css/main.css`

يحتوي على:
- `:root` variables
- Topbar styles
- Navbar (sticky, `z-index:100`)
- Hero section (video background, dark overlay, circuit lines SVG)
- Hero content + floating product cards + animation
- Marquee strip
- Category grid (`.cat-grid`)
- Product grid common styles
- Footer (4-column dark)

---

## الصور المتاحة | Available Assets

| ملف | استخدام |
|-----|---------|
| `lapp1112.png` | صورة اللابتوب الرئيسية في hero |
| `lap1.jpg` | لابتوب Business |
| `lap2.jpg` | لابتوب Gaming |
| `cpu.jpg` | Workstation / CPU |
| `mini_pcs.webp` | Mini PC |
| `mon1.jpg` | شاشة Monitor |
| `tab1.jpg`, `tab2.jpg`, `tab3.jpg` | تابلتات |
| `techhhh.jpg` | صورة تقنية عامة |
| `BACK_G.png` | خلفية |
| `WhatsApp Video...mp4` | فيديو hero الصفحة الرئيسية |

---

## قائمة المنتجات الكاملة | Full Product Lineup

```
Tablets:         SP110T, SP119T
Screens:         SP752K/W (+Trolley), SP862K/W (+Trolley)
Mini PCs:        i5-12450, N100/N150
Laptops:         Education Pro, Business Elite
AIO Machines:    24" AIO (×2 models)
Monitors:        24", 27", 32" Curved
Education:       Fundamental Programming Box, Advanced Programming Box, AIoT Smart Home Kit
```

---

## تشغيل المشروع | Running the Project

```bash
cd ico_city
php -S localhost:8000
```
ثم افتح المتصفح على: `http://localhost:8000`

---

## الصفحات المطلوب إنشاؤها | Pages Not Yet Built

هذه الروابط في الـ navbar لا تملك صفحات بعد:
- About Us
- Partners
- Our Solutions
- Production Line
- College
- Contact Us

---

## ملاحظات للاستمرار | Notes for Continuation

1. **الـ CSS الخاص بكل صفحة** يُكتب داخل `$extra_css` باستخدام nowdoc PHP — لا تستخدم quotes عادية
2. **`tablets.html`** ليست PHP بعد — لم يتم تحويلها مثل باقي الصفحات
3. **بعض المنتجات بدون صور** — تستخدم emoji كـ placeholder (خاصة الشاشات التعليمية ومنتجات التعليم)
4. **الموقع ليس responsive** — لا يوجد media queries للموبايل حالياً
5. **لا يوجد dropdown/mega menu** تحت Products — يمكن إضافته
6. **لا يوجد `logo.png`** — الـ header يعرض النص كـ fallback
7. **Tailwind CDN** محمّل لكن معظم الـ CSS مكتوب يدوياً — Tailwind مستخدم بشكل محدود جداً

---

## اللغتان العربية والإنجليزية | Arabic & English

الموقع ثنائي اللغة من جانب الخادم (PHP). زر اللغة في الشريط العلوي وفي قائمة الهاتف يرسل `?lang=ar` أو `?lang=en`، فيُحفظ الاختيار في كوكي `isocity_lang` لمدة سنة. أول زيارة تتبع لغة المتصفح.

- `app/helpers/i18n.php` — المساعد: `t('key')` للنصوص، `tn('key', $n)` للجمع (العربية بست صيغ)، `tl($row, 'name')` يختار `name_ar`/`name_en` من قاعدة البيانات، `tcat()` لأسماء فئات الكتالوج الثابت.
- `app/lang/en/*.php` و `app/lang/ar/*.php` — ملف لكل صفحة، كل ملف يرجع مصفوفة `['key' => 'text']`. أي مفتاح ناقص بالعربية يعود تلقائياً إلى الإنجليزية.
- الصفحات تكتب النصوص عبر `<?= t('page.key') ?>` بدل النص المباشر. لإضافة نص جديد: أضف المفتاح في ملفي `en` و `ar` ثم استخدمه في الصفحة.
- `assets/css/rtl.css` — يُحمَّل في العربية فقط: خط Cairo، إلغاء تباعد الحروف، وتصحيحات الاتجاه. `<html lang="ar" dir="rtl">` و `<body class="rtl-mode">` تُضبط تلقائياً.
- قاعدة البيانات: `products.name_ar / short_description_ar / description_ar`، `categories.name_ar`، و`product_specs.spec_key_ar / spec_value_ar` (أُضيفا بالتاريخ 2026-11-26؛ المحتوى العربي في `database/arabic_content_2026-11-26.sql`). لوحة الأدمن تعرض حقول المواصفات العربية إلى جانب الإنجليزية.

The site is bilingual server-side. The switch in the top bar (and the phone drawer) sends `?lang=ar|en`; the choice is kept in the `isocity_lang` cookie for a year, and a first visit follows the browser language. Strings live in `app/lang/<lang>/<page>.php`, pages print them with `t()`, counted strings use `tn()`, database rows use `tl()`. Arabic-only styling is in `assets/css/rtl.css`.

---

## تحديثات 2026-11-27 | Updates

- **الأرقام والادعاءات**: رقم موحد في كل الصفحات (200+ مدرسة، 4 أسواق إقليمية، 15+ كياناً، 18 صنفاً). أُزيلت ادعاءات ISO 9001 والشهادات والضمان وعبارات "24 ساعة"؛ الجودة تُنسب إلى MENA QUAL. أوراق المواصفات غير المؤكدة تحمل علامة "مواصفات أولية" (عمود `products.specs_preliminary`، قابل للتعديل من لوحة الأدمن).
- **المتجر التجريبي**: `store.php` يحوّل الآن إلى `products.php` (301). النسخ الأصلية محفوظة نصياً في `content-archive/legacy-store/`.
- **النماذج**: الاستشارة والاستفسار العام والتواصل تُحفظ فعلياً (`app/helpers/forms.php`) مع تحقق بالعربية والإنجليزية، رقم مرجعي (CN-/MSG-)، وحماية من الرسائل الآلية. القائمة الجديدة في الأدمن: Consultation Requests.
- **SEO**: `app/helpers/seo.php` — وصف لكل صفحة، canonical، hreflang (`?lang=en` / `?lang=ar`)، Open Graph، JSON-LD، `sitemap.xml` و`robots.txt`. **عند الرفع للسيرفر** اضبط `SITE_URL` في `app/config/site.php` (مثال: `https://isocity.ai`).
- **صفحات جديدة**: `sector-education.php`، `sector-cyber-ai.php`، `sector-industrial.php`، `value-creation.php`، `privacy.php`، `terms.php`، وصفحة الأسئلة الشائعة بـ 22 سؤالاً وبحث.
- **روابط التواصل الاجتماعي** تظهر تلقائياً فقط بعد إدخال روابط حقيقية من Admin > Settings.
- **قاعدة البيانات**: نفّذ `database/claims_cleanup_2026-11-26.sql` ثم `database/schema_updates_2026-11-26.sql` على أي نسخة قديمة (آمنة للتكرار).
