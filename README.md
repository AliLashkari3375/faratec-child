# FARATEC Child

**English** | [فارسی](#فارسی)

A Hello Elementor child theme with an animated SVG logo preloader: the logo is drawn stroke by stroke, then a GSAP curtain made of a 2 × 9 tile grid opens from the center outward to reveal the site.

> **ℹ️ Note — this is not the original theme.**
> This repository is a **demonstration version** published only to explain and showcase the preloader technique (stroke draw-on SVG logo + GSAP tile curtain). It is **not** any client's production theme. It contains **no client files, content, data or official branding**: the "FARATEC" wordmark is a generic sample drawn for this demo, and the page in the screenshots is a plain mock page.

## Screenshots

| Logo drawing | Logo complete |
|---|---|
| ![Logo draw-on](screenshots/01-logo-draw.png) | ![Logo complete](screenshots/02-logo-complete.png) |

| Curtain opening from the center | Curtain almost open |
|---|---|
| ![Curtain opening](screenshots/03-curtain-opening.png) | ![Curtain nearly open](screenshots/04-curtain-nearly-open.png) |

<img src="screenshots/05-mobile.png" alt="Mobile" width="220">

## ⚠️ License

Published **for source viewing (portfolio) only** and **All Rights Reserved**. Copying, modifying, distributing or using this theme on any site without the author's written permission is **not allowed**. See [`LICENSE`](./LICENSE). GSAP is © GreenSock and used under its own "no charge" license.

## Features

- Stroke draw-on SVG logo (letter by letter) using `pathLength` + `stroke-dashoffset`
- GSAP curtain exit: 18 tiles (2 rows × 9 columns), staggered from the center outward; the top row opens upward, the bottom row downward
- GSAP is bundled locally (no CDN), so it works even when external CDNs are blocked
- Shown once per browser session by default; never in wp-admin, the Elementor editor/preview, Customizer, REST or feeds
- Safe fallbacks: no overlay without JavaScript, simple fade when GSAP is missing or the visitor prefers reduced motion, and an automatic 8-second safety timeout
- Page load is awaited (max 6 s) and the logo animation always plays for a minimum time

## Installation (authorized users only)

1. Install and activate the **Hello Elementor** parent theme.
2. Appearance → Themes → Add New → Upload Theme → `faratec-child.zip`, then activate.

## Use your real logo

Open `template-parts/preloader.php` and replace the `<path>` elements in the `<svg>` with your logo's stroke paths. Keep `pathLength="1"` on every path and update the `viewBox`. The sample logo is only a placeholder wordmark.

## Customize

Colors are CSS variables at the top of `assets/css/preloader.css` (`--fc-bg`, `--fc-logo`, `--fc-accent`). Behavior filters (add to a small plugin or the end of `functions.php`):

```php
add_filter( 'faratec_preloader_enabled', '__return_false' );          // turn off
add_filter( 'faratec_preloader_once_per_session', '__return_false' ); // show on every page load
add_filter( 'faratec_preloader_min_ms', fn() => 2200 );               // minimum display time
```

## Contact for licensing

- Ali Lashkari
- Email: alilashkari020@gmail.com
- Website: https://alilashkari.ir/

---

<div dir="rtl">

<a name="فارسی"></a>

# FARATEC Child (چایلد تم فاراتک)

[English](#faratec-child) | **فارسی**

> **ℹ️ توجه — این نسخه‌ی اصلی تم نیست.**
> این ریپو یک **نسخه‌ی نمایشی** است که فقط برای توضیح و نمایش تکنیک پری‌لودر (لوگوی SVG با افکت کشیده‌شدن خطوط + پرده‌ی تایلی GSAP) منتشر شده است. **تم اصلی و تولیدی هیچ مشتری‌ای نیست.** هیچ فایل، محتوا، داده یا برند رسمی مشتری داخل آن نیست: نوشته‌ی «FARATEC» یک لوگوتایپ نمونه‌ی عمومی است که فقط برای این دمو ساخته شده و صفحه‌ی داخل اسکرین‌شات‌ها یک صفحه‌ی ساختگی ساده است.

## اسکرین‌شات‌ها

| رسم شدن لوگو | لوگوی کامل |
|---|---|
| ![رسم لوگو](screenshots/01-logo-draw.png) | ![لوگوی کامل](screenshots/02-logo-complete.png) |

| باز شدن پرده از مرکز | پرده‌ی تقریباً باز |
|---|---|
| ![باز شدن پرده](screenshots/03-curtain-opening.png) | ![پرده تقریباً باز](screenshots/04-curtain-nearly-open.png) |

<img src="screenshots/05-mobile.png" alt="موبایل" width="220">

چایلد تم Hello Elementor با پری‌لودر لوگوی SVG انیمیشنی: لوگو با افکت کشیده‌شدن خطوط رسم می‌شود و بعد یک پرده‌ی GSAP متشکل از شبکه‌ی ۲ × ۹ تایل از مرکز به بیرون باز می‌شود.

## ⚠️ لایسنس

فقط برای **نمایش کد (پورتفولیو)** منتشر شده و **All Rights Reserved** است. کپی، ویرایش، توزیع یا استفاده از این تم روی هر سایتی بدون اجازه‌ی کتبی نویسنده **مجاز نیست**. فایل [`LICENSE`](./LICENSE) را ببین. GSAP متعلق به GreenSock است و با لایسنس «no charge» خودش استفاده شده.

## ویژگی‌ها

- لوگوی SVG با افکت کشیده‌شدن خطوط (حرف به حرف) با `pathLength` و `stroke-dashoffset`
- خروج با پرده‌ی GSAP: ۱۸ تایل (۲ ردیف × ۹ ستون) که از مرکز به بیرون باز می‌شوند؛ ردیف بالا به سمت بالا و ردیف پایین به سمت پایین
- GSAP به‌صورت محلی داخل تم است (بدون CDN)، پس حتی وقتی CDNهای خارجی مسدودند کار می‌کند
- پیش‌فرض: یک‌بار در هر نشست مرورگر نمایش داده می‌شود؛ هرگز در wp-admin، ویرایشگر و پیش‌نمایش Elementor، سفارشی‌ساز، REST و فید نمایش داده نمی‌شود
- حالت‌های امن: بدون جاوااسکریپت پرده‌ای نمایش داده نمی‌شود، اگر GSAP نباشد یا کاربر کاهش حرکت را فعال کرده باشد محو ساده انجام می‌شود، و بعد از ۸ ثانیه خودکار پرده برداشته می‌شود
- پری‌لودر منتظر لود صفحه می‌ماند (حداکثر ۶ ثانیه) و انیمیشن لوگو همیشه حداقل مدت مشخصی نمایش داده می‌شود

## نصب (فقط برای کاربران مجاز)

۱. تم والد **Hello Elementor** را نصب و فعال کن.
۲. نمایش ← پوسته‌ها ← افزودن ← بارگذاری پوسته ← `faratec-child.zip` و سپس فعال‌سازی.

## استفاده از لوگوی واقعی

فایل `template-parts/preloader.php` را باز کن و `<path>`های داخل `<svg>` را با مسیرهای خطی لوگوی خودت عوض کن. روی هر path باید `pathLength="1"` بماند و `viewBox` را هم هماهنگ کن. لوگوی فعلی فقط نمونه است.

## شخصی‌سازی

رنگ‌ها متغیرهای CSS بالای `assets/css/preloader.css` هستند (`--fc-bg`، `--fc-logo`، `--fc-accent`). فیلترها را می‌توانی در یک پلاگین کوچک یا انتهای `functions.php` بگذاری:

```php
add_filter( 'faratec_preloader_enabled', '__return_false' );          // خاموش کردن
add_filter( 'faratec_preloader_once_per_session', '__return_false' ); // نمایش در هر بار بارگذاری
add_filter( 'faratec_preloader_min_ms', fn() => 2200 );               // حداقل مدت نمایش
```

## تماس برای مجوز استفاده

- علی لشکری
- ایمیل: alilashkari020@gmail.com
- وبسایت: https://alilashkari.ir/

</div>
