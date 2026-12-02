<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="معرفی قالب خبری ZAIRA؛ قالب اختصاصی وردپرس توسعه‌یافته بدون استفاده از Elementor">
    <title>قالب خبری ZAIRA | معرفی پروژه</title>
    <style>
        :root {
            --accent: #00bade;
            --accent-dark: #008eaa;
            --text: #263238;
            --muted: #64748b;
            --surface: #ffffff;
            --background: #f4f8fa;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Tahoma, Arial, sans-serif;
            line-height: 2;
        }

        .container {
            width: min(940px, calc(100% - 32px));
            margin: 42px auto;
        }

        .hero {
            padding: 42px 36px;
            background: linear-gradient(135deg, #073b4c, #087f9b 65%, var(--accent));
            color: #fff;
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(0, 130, 160, .16);
        }

        .eyebrow {
            display: inline-block;
            padding: 3px 12px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            color: #e2faff;
            font-size: 13px;
        }

        h1 {
            margin: 14px 0 8px;
            font-size: clamp(29px, 5vw, 42px);
            line-height: 1.5;
        }

        .hero p {
            max-width: 720px;
            margin: 0;
            color: #e8faff;
            font-size: 16px;
        }

        .section {
            margin-top: 22px;
            padding: 28px 30px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
        }

        h2 {
            margin: 0 0 14px;
            color: #07566b;
            font-size: 21px;
        }

        p { margin: 8px 0; }

        ul {
            margin: 8px 0 0;
            padding-right: 22px;
        }

        li { margin: 5px 0; }

        code {
            direction: ltr;
            unicode-bidi: embed;
            display: inline-block;
            padding: 1px 7px;
            background: #eef7fa;
            color: #07566b;
            border-radius: 5px;
            font-family: Consolas, monospace;
            font-size: .92em;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 14px;
        }

        .tag {
            padding: 4px 11px;
            border: 1px solid #cceef5;
            background: #f0fbfd;
            color: #07566b;
            border-radius: 7px;
            font-size: 13px;
        }

        .note {
            margin-top: 14px;
            padding: 12px 15px;
            border-right: 4px solid var(--accent);
            background: #f0fbfd;
            color: #36545d;
            border-radius: 7px;
            font-size: 14px;
        }

        footer {
            padding: 22px 10px 8px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .container { margin: 18px auto; }
            .hero, .section { padding: 24px 20px; }
        }
    </style>

</head>
<body>
    <main class="container">
        <header class="hero">
            <span class="eyebrow">پروژه توسعه قالب وردپرس</span>
            <h1>قالب خبری ZAIRA</h1>
            <p>
                قالب خبری <strong>ZAIRA</strong> یک قالب اختصاصی وردپرس است که با PHP و
                قابلیت‌های هسته WordPress توسعه داده شده است. این قالب بدون استفاده از
                صفحه‌ساز Elementor پیاده‌سازی شده و بخش‌های مدیریتی و امکانات اختصاصی آن
                با کدنویسی توسعه یافته‌اند.
            </p>
        </header>

        <section class="section">
            <h2>درباره پروژه</h2>
            <p>
                هدف پروژه، تبدیل قالب گرافیکی ZAIRA به یک قالب وردپرسی قابل مدیریت و توسعه‌پذیر
                است. ساختار قالب بر پایه PHP، معماری شی‌گرا در بخش ویجت‌ها و امکانات داخلی
                وردپرس پیاده‌سازی شده است.
            </p>
        </section>

        <section class="section">
            <h2>امکانات پیاده‌سازی‌شده</h2>
            <ul>
                <li>توسعه قالب اختصاصی وردپرس بدون استفاده از Elementor.</li>
                <li>پیاده‌سازی ویجت‌های اختصاصی با استفاده از کلاس <code>WP_Widget</code> و برنامه‌نویسی شی‌گرا (OOP).</li>
                <li>ویجت جستجوی مطالب با استفاده از جستجوی استاندارد وردپرس.</li>
                <li>ویجت دسته‌های داغ با مرتب‌سازی دسته‌بندی‌ها بر اساس تعداد مطالب و دریافت تصویر از متای دسته‌بندی.</li>
                <li>ویجت اخبار اخیر با نمایش مطالب جدید، دسته‌بندی، تاریخ و زمان تقریبی مطالعه.</li>
                <li>ویجت شبکه‌های اجتماعی و ویجت خبرنامه.</li>
                <li>صفحه تنظیمات قالب با استفاده از کتابخانه CMB2.</li>
                <li>تنظیم لوگوی سایت از طریق کتابخانه رسانه وردپرس.</li>
                <li>مدیریت شبکه‌های اجتماعی به‌صورت گروهی و تکرارشونده؛ شامل کلاس آیکون، نام و لینک.</li>
                <li>مدیریت اطلاعات تماس شامل آدرس، ایمیل، تلفن ثابت و موبایل.</li>
                <li>ارسال فرم تماس با استفاده از AJAX و endpoint استاندارد <code>admin-ajax.php</code> وردپرس.</li>
                <li>اعتبارسنجی سمت سرور و ذخیره پیام‌های مخاطبین در جدول اختصاصی دیتابیس.</li>
                <li>صفحه مدیریت پیام‌های مخاطبین در پیشخوان، همراه با امکان حذف و صفحه‌بندی.</li>
                <li>نمایش تاریخ پیام‌ها به‌صورت شمسی با استفاده از کتابخانه Parsidate.</li>
            </ul>
        </section>

        <section class="section">
            <h2>فناوری‌ها و ابزارهای استفاده‌شده</h2>
            <div class="tags">
                <span class="tag">WordPress</span>
                <span class="tag">PHP</span>
                <span class="tag">OOP</span>
                <span class="tag">MySQL</span>
                <span class="tag">CMB2</span>
                <span class="tag">JavaScript</span>
                <span class="tag">jQuery</span>
                <span class="tag">AJAX</span>
                <span class="tag">Bootstrap</span>
                <span class="tag">Font Awesome</span>
                <span class="tag">Parsidate</span>
                <span class="tag">HTML5</span>
                <span class="tag">CSS3</span>
            </div>
            <div class="note">
                کتابخانه‌ها و ابزارهای بالا بر اساس بخش‌های پیاده‌سازی‌شده پروژه درج شده‌اند.
                برای اجرای کامل امکانات وابسته، افزونه CMB2 و ابزار مورد استفاده برای تاریخ شمسی
                باید در وردپرس نصب و فعال باشند.
            </div>
        </section>

        <section class="section">
            <h2>ساختار و توسعه</h2>
            <p>
                فایل‌های مربوط به ویجت‌ها و بخش مدیریت در پوشه <code>inc</code> نگهداری می‌شوند.
                اسکریپت‌های اختصاصی قالب نیز در پوشه <code>assets/js</code> قرار دارند.
                این تفکیک به نگهداری و توسعه بخش‌های مختلف قالب کمک می‌کند.
            </p>
        </section>

        <footer>
            قالب خبری ZAIRA · توسعه‌یافته با WordPress و PHP
        </footer>
    </main>

</body>
</html>
