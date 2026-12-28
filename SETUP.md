# طِينة

معرض فخّار عربي مبني على Laravel 13 وBlade. يعرض ست قطع موزّعة على أكواب ومزهريات وأطباق. يحتاج إلى PHP 8.3 أو أحدث.

## تشغيل النسخة المحلية

إذا كان الملف `.env` والمجلد `vendor` موجودين، افتح الطرفية داخل مجلد `tineh` وشغّل الأمر التالي.

```bash
php artisan serve
```

افتح [الصفحة الرئيسية](http://127.0.0.1:8000).

## التشغيل بعد التنزيل من GitHub

ثبّت Composer 2، ثم شغّل الأوامر التالية من مجلد المشروع.

```bash
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
```

للتشغيل دون قاعدة بيانات، عدّل القيم التالية في ملف `.env` واحتفظ بباقي الإعدادات.

```dotenv
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

شغّل الموقع بالأمر `php artisan serve`. عند استخدام إعدادات Laravel الأصلية للجلسات، نفّذ `php artisan migrate` لإنشاء جداول SQLite أولًا.

## المحتوى

- القطع والأسعار في الدالة `products()` داخل `app/Http/Controllers/ProductController.php`.
- أسماء التصنيفات في `config/studio.php`، والصور في `public/images`.
- عنوان المشغل للتجربة. يمكن إضافة `STUDIO_EMAIL` في `.env` لتغيير عنوان المراسلة.
- بيانات القطع محفوظة في مصفوفة. الصور والخطوط محلية وBootstrap RTL من CDN.

## الاختبار

```bash
php artisan test
php artisan route:list --except-vendor
```

[مصادر الصور والخطوط](CREDITS.md)
