# Secure Exam PDF

یک برنامه Laravel 13 برای دریافت فایل JSON سوالات، رندر هر صفحه به PNG با Chromium و ساخت PDF نهایی از تصاویر.

## جریان پردازش

1. فایل JSON با محدودیت MIME، پسوند، اندازه و schema اعتبارسنجی می‌شود.
2. فایل در disk خصوصی و با نام تصادفی ذخیره می‌شود.
3. Job صف، هر صفحه را در قالب HTML مستقل آماده می‌کند.
4. Browsershot و Chromium صفحه را با DPI قابل تنظیم به PNG تبدیل می‌کنند.
5. TCPDF تصاویر را بدون لایه متن داخل PDF قرار می‌دهد.
6. PDF با owner password تصادفی محافظت و مجوز copy/modify/extract غیرفعال می‌شود.
7. فایل ورودی و تمام تصاویر موقت حذف می‌شوند.
8. دانلود فقط با URL امضاشده و زمان‌دار انجام می‌شود.

## اجرا با Docker

```bash
cp .env.example .env
docker compose build
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
docker compose up
```

برنامه روی `http://localhost:8000` در دسترس است. فایل [examples/exam.json](examples/exam.json) نمونه ورودی است.

## اجرا بدون Docker

PHP 8.3 یا جدیدتر، Composer، Node.js و Chromium لازم است.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
php artisan queue:work --tries=3 --timeout=300
```

مسیرهای `CHROME_PATH`، `NODE_PATH` و `NPM_PATH` باید در `.env` با سیستم مقصد هماهنگ شوند.

## ساختار JSON

```json
{
  "title": "عنوان آزمون",
  "pages": [
    {
      "questions": [
        {"text": "متن سوال", "options": ["گزینه اول", "گزینه دوم"]}
      ]
    }
  ]
}
```

## تست

```bash
php artisan test
```

## ملاحظات امنیتی

هیچ PDF دیجیتال ضدکپی مطلق نیست. این پروژه استخراج خودکار را با rasterization، حذف لایه متن، watermark قابل ردیابی، محدودیت مجوزهای PDF، فایل خصوصی، نام غیرقابل حدس، لینک موقت، عدم cache و rate limiting دشوار می‌کند. عکس‌برداری از نمایشگر یا شکستن DRM در سمت کاربر به‌طور کامل قابل جلوگیری نیست.
