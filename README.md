# مدد | Madad 🇵🇸

**مدد** منصة تبرعات رقمية مخصصة لدعم أهل **غزة**، توصل تبرعك مباشرة للحملات الإنسانية (غذاء، مياه، دواء، مأوى، تعليم) بطريقة آمنة وشفافة.

> مدد.. العون الذي لا ينقطع.

## 🎯 الأهداف
* **تسهيل التبرع:** واجهة بسيطة تمكّن المتبرع من دعم أي حملة خلال ثوانٍ.
* **الشفافية:** تتبع كل عملية تبرع وربطها بحملة محددة.
* **ثنائي اللغة:** الموقع ولوحة التحكم بالعربية والإنجليزية.

## 🛠️ التقنيات
* Laravel 12 (PHP 8.2+)
* MySQL 8 (أو MariaDB 10.6+)
* Stripe Checkout
* mcamara/laravel-localization

## 🚀 التشغيل محلياً
1. أنشئ قاعدة بيانات MySQL باسم `madad` (ترميز `utf8mb4`):
```sql
CREATE DATABASE madad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
2. ثبّت المكتبات وجهّز ملف البيئة:
```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```
3. عدّل بيانات الاتصال (`DB_USERNAME`, `DB_PASSWORD`) في ملف `.env`، ثم:
```bash
php artisan migrate --seed
php artisan serve
```

حساب الأدمن الافتراضي: `admin@madad.test` / `password` (غيّره من `ADMIN_EMAIL` و `ADMIN_PASSWORD` قبل النشر).

## 👨‍💻 المطور
**محمد إيهاب (Mohammed Bin Ehab)** - طالب هندسة برمجيات - جامعة الأزهر.
