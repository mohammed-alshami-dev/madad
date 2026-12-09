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

## 🐳 التشغيل بـ Docker (Windows + WSL أو Linux)
لا يحتاج PHP ولا MySQL على جهازك، فقط Docker. على Windows نفّذ الأوامر داخل طرفية WSL (Ubuntu).
```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
cp .env.docker.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```
الموقع على `http://localhost:8000`. قاعدة البيانات متاحة لبرامج مثل DBeaver على `127.0.0.1:3307` (المستخدم `sail` وكلمة المرور `password`).
- الاختبارات: `./vendor/bin/sail artisan test` (قاعدة `madad_test` تُنشأ تلقائياً مع أول تشغيل).
- الإيقاف: `./vendor/bin/sail down`، وإضافة `-v` تحذف بيانات قاعدة البيانات.

## 🚀 التشغيل محلياً (بدون Docker)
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

## 🐳 التشغيل على سيرفر بالدوكر (إنتاج)
على أي VPS فيه Docker:
```bash
git clone https://github.com/mohammed-alshami-dev/madad.git && cd madad
cp .env.prod.example .env.prod   # عبّي APP_KEY وكلمات السر والدومين
docker compose -f compose.prod.yaml --env-file .env.prod up -d --build
```
أول تشغيل بينفّذ الـ migrations ويضيف المحتوى الأولي وحساب الأدمن. الصور المرفوعة وقاعدة البيانات محفوظة بـ volumes. للـ HTTPS حط قدّامه Caddy أو Nginx Proxy أو Cloudflare.

## 💳 تفعيل الدفع (Stripe و PayPal)
التجربة المجانية: Stripe في وضع **Test** (مفاتيح `pk_test_` و `sk_test_`، بطاقة `4242 4242 4242 4242`) و PayPal في وضع **Sandbox** (حسابات وهمية بدون فلوس حقيقية).

### Stripe
1. من لوحة Stripe خذ المفاتيح وضعها في `.env`:
```env
STRIPE_KEY=pk_...
STRIPE_SECRET=sk_...
STRIPE_CURRENCY=usd
```
2. أضف Webhook على الرابط `https://your-domain/stripe/webhook` للأحداث `checkout.session.completed` و `checkout.session.expired`، وضع مفتاح التوقيع في `STRIPE_WEBHOOK_SECRET`.
3. للتجربة محلياً: `stripe listen --forward-to localhost:8000/stripe/webhook`.

### PayPal (Sandbox)
1. ادخل إلى https://developer.paypal.com ← Apps & Credentials ← وضع **Sandbox** ← Create App.
2. انسخ `Client ID` و `Secret` إلى `.env`:
```env
PAYPAL_MODE=sandbox
PAYPAL_CLIENT_ID=...
PAYPAL_SECRET=...
PAYPAL_CURRENCY=usd
```
3. للتجربة سجّل الدخول بحساب Buyer من Sandbox ← Testing Tools ← Sandbox Accounts. للإنتاج غيّر `PAYPAL_MODE=live` ومفاتيح الـ Live.

بدون هذه المفاتيح يعمل الموقع كاملاً، لكن زر التبرع يعرض رسالة أن الدفع غير مفعّل.

## ✉️ البريد
محلياً (Docker): كل الرسائل بتنمسك داخل **Mailpit** ولا تخرج من جهازك، وبتقرأها على http://localhost:8025 ، فما بتحتاج بريدك الشخصي. عند الإنتاج استخدم خدمة SMTP حقيقية وبريد مخصّص للموقع (مثل `no-reply@your-domain`).

رسائل تأكيد الحساب واستعادة كلمة المرور تحتاج إعدادات SMTP حقيقية (`MAIL_MAILER=smtp` و `MAIL_HOST` ...). القيمة `log` تكتبها في `storage/logs` فقط.

## ⚙️ الإعدادات من لوحة التحكم
من **لوحة التحكم ← الإعدادات**: الهاتف، البريد، العنوان، روابط التواصل، الشعار، وكل عناوين ونصوص أقسام الموقع بالعربية والإنجليزية. الحقل الفارغ يعرض النص الافتراضي.

## 🧪 الاختبارات
الاختبارات تعمل على قاعدة MySQL منفصلة اسمها `madad_test` (تُمسح بياناتها مع كل تشغيل):
```sql
CREATE DATABASE madad_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```bash
php artisan test
```

## 🌐 قبل النشر
* `APP_ENV=production` و `APP_DEBUG=false` و `APP_URL` بالدومين الحقيقي مع HTTPS.
* غيّر `ADMIN_EMAIL` و `ADMIN_PASSWORD` قبل `db:seed`، أو غيّر كلمة المرور من الملف الشخصي بعد الدخول.
* اضبط مفاتيح Stripe والـ Webhook وإعدادات البريد.
* `php artisan config:cache && php artisan route:trans:cache && php artisan view:cache`.

## 📷 الصور
صور الحملات من ويكيميديا كومنز بتراخيص حرة، وحقوق كل صورة معروضة في صفحة «حقوق الصور» على الموقع (`/credits`) وفي `config/photo_credits.php`.

## 👨‍💻 المطور
**محمد إيهاب (Mohammed Bin Ehab)** - طالب هندسة برمجيات - جامعة الأزهر.
