# نظام إدارة قائمة المطعم — Restaurant Menu & Management Portal

مشروع Laravel كامل لمهمة Unit 21 (PHP Level 3 – Laravel Framework).
المشروع جاهز يشتغل من غير `composer install` ولا `npm install`، لأن مجلد `vendor` والـ assets مبنية ومرفقة جوه الفولدر.

---

## المتطلبات

- PHP 8.3 أو أحدث (متوفر فيه `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `zip`)
- MySQL 8 أو MariaDB
- مش محتاج Composer ولا Node.js

> المشروع اتجرب فعليًا على PHP 8.4.8 و MySQL 8.0.42 و Laravel 13.50 مع Laravel Breeze 2.4.

---

## خطوات التشغيل

### 1) فك الضغط

```bash
unzip restaurant_system.zip
cd restaurant_system
```

### 2) اعمل قاعدة البيانات

من phpMyAdmin أو من الطرفية:

```sql
CREATE DATABASE restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3) ظبط الاتصال بقاعدة البيانات

الملف `.env` موجود وجاهز. لو بيانات MySQL عندك مختلفة (اسم مستخدم أو باسورد)، عدّل السطور دي:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=
```

> الإعداد الافتراضي `root` وباسورد فاضي، وده اللي بيشتغل مع XAMPP و WAMP و Laragon.

### 4) اعمل الجداول والبيانات التجريبية

```bash
php artisan migrate --seed
```

أو لو عايز تستورد البيانات الجاهزة على طول (من غير migrate) من phpMyAdmin:
استورد الملف `database/restaurant_db.sql` جوه قاعدة `restaurant_db`.

> لو استوردت الـ SQL، متشغّلش `migrate` تاني. استخدم واحد من الاتنين مش الاتنين مع بعض.

### 5) شغّل السيرفر

```bash
php artisan serve
```

افتح المتصفح على: http://localhost:8000

---

## بيانات الدخول الجاهزة

| البريد الإلكتروني | كلمة المرور |
|---|---|
| `admin@restaurant.test` | `password` |

وفي صفحة `/register` تقدر تعمل حساب جديد بنفسك.

---

## صفحات المشروع

| الرابط | الوصف | محمي بـ auth |
|---|---|---|
| `/` | الصفحة الرئيسية العامة — قائمة الطعام بكروت Bootstrap | لا |
| `/login` | تسجيل الدخول (Breeze) | لا |
| `/register` | حساب جديد (Breeze) | لا |
| `/dashboard` | لوحة التحكم وإحصائيات سريعة | نعم |
| `/categories` | إدارة التصنيفات (إضافة / عرض / حذف) | نعم |
| `/meals` | إدارة الوجبات (إضافة / عرض / حذف) | نعم |
| `/profile` | الملف الشخصي (Breeze) | نعم |

أي محاولة دخول لصفحة محمية من غير تسجيل دخول بتحوّلك تلقائيًا لـ `/login`.

---

## الملفات المهمة

```
app/Models/Category.php                 موديل التصنيف + علاقة hasMany مع Meal
app/Models/Meal.php                     موديل الوجبة + علاقة belongsTo مع Category
app/Http/Controllers/CategoryController.php   index / store / destroy
app/Http/Controllers/MealController.php       index / store / destroy + Validation
app/Http/Controllers/HomeController.php       الصفحة العامة بـ Eager Loading
routes/web.php                          كل المسارات (الإدارة محمية بـ middleware auth)
database/migrations/..._create_categories_table.php
database/migrations/..._create_meals_table.php
database/seeders/DatabaseSeeder.php     بيانات تجريبية (6 تصنيفات + 23 وجبة + حساب أدمن)
resources/views/layouts/admin.blade.php الـ Layout المشترك (Bootstrap 5 + @yield('content'))
resources/views/home.blade.php          الصفحة العامة (@forelse / @empty)
resources/views/categories/index.blade.php
resources/views/meals/index.blade.php
public/assets/bootstrap/                Bootstrap 5.3 RTL (CSS + JS) محلي، مش CDN
```

---

## حاجات مهمة في التنفيذ

- **Validation:** الوجبة بتتحقق من `category_id` بـ `Rule::exists('categories','id')`، فلو التصنيف مش موجود بيطلع رسالة «التصنيف المختار غير موجود».
- **الحذف:** التصنيف لما يتحذف، كل الوجبات المرتبطة بيه بتتحذف معاه (Foreign Key بـ `cascadeOnDelete`).
- **تأكيد الحذف:** كل أزرار الحذف فيها `onsubmit="return confirm(...)"` قبل تنفيذ الحذف.
- **Bootstrap 5 محلي:** الملفات في `public/assets/bootstrap`، فالصفحات شغالة من غير إنترنت.
- **الواجهة عربية RTL** بالكامل.

---

## لو حصلت مشكلة

- **خطأ في الاتصال بقاعدة البيانات:** راجع `DB_USERNAME` و `DB_PASSWORD` في `.env`، وبعدها `php artisan config:clear`.
- **`APP_KEY` فاضي:** `php artisan key:generate`.
- **مشكلة صلاحيات على Linux/Mac:**
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```
- **الصفحة فاضية أو استايل مش ظاهر:** اتأكد إن مجلد `public/assets/bootstrap` موجود.
