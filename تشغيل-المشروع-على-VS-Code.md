# تشغيل مشروع Antika على VS Code

دليل خطوة بخطوة لتشغيل المتجر على أي جهاز (Windows أو Linux أو macOS) باستخدام محرر **Visual Studio Code**.

> **الخلاصة:** ثبّت الأدوات مرة واحدة، ثم افتح المجلد في VS Code ونفّذ أمرين:
> `composer run setup` في المرة الأولى فقط، ثم `php artisan serve` كل مرة، وافتح **http://127.0.0.1:8000**

---

## 1. الأدوات المطلوبة

| الأداة | الإصدار | لماذا |
|---|---|---|
| Visual Studio Code | أي إصدار حديث | المحرر |
| PHP | 8.2 أو أحدث (جُرّب على 8.4) | لغة المشروع |
| Composer | 2 | يثبّت حزم PHP |
| Node.js (ومعه npm) | 20.19 أو 22.12 أو أحدث | يبني ملفات التصميم (CSS/JS) |

قاعدة البيانات **SQLite** مدمجة في PHP، فلا تحتاج تثبيت MySQL أو XAMPP.

---

## 2. تثبيت الأدوات (مرة واحدة على الجهاز)

### على Windows

**أولاً: VS Code.** حمّله من https://code.visualstudio.com وثبّته.

**ثانياً: PHP و Composer معاً.** افتح **PowerShell كمسؤول** (زر ابدأ ← اكتب PowerShell ← زر الفأرة الأيمن ← Run as administrator)، والصق هذا الأمر كما هو:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
```

هذا هو المثبّت الرسمي الذي يوصي به Laravel. بعد انتهائه **أغلق PowerShell وافتحه من جديد**.

**ثالثاً: Node.js.** حمّل نسخة **LTS** من https://nodejs.org وثبّتها بالإعدادات الافتراضية.

### على Linux

```bash
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"
```

ثم ثبّت Node.js (نسخة LTS) من https://nodejs.org أو من مدير حزم توزيعتك، وثبّت VS Code من موقعه.

### على macOS

```bash
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.4)"
```

ثم ثبّت Node.js (LTS) و VS Code من موقعيهما.

### تأكّد أن كل شيء مثبّت

افتح طرفية جديدة واكتب:

```bash
php -v
composer -V
node -v
```

يجب أن يظهر رقم إصدار لكل أمر. وللتأكد من إضافات PHP اكتب `php -m`، ويجب أن تجد في القائمة:
`pdo_sqlite` و `sqlite3` و `mbstring` و `fileinfo` و `openssl` و `gd`.

---

## 3. فتح المشروع في VS Code

1. فك ضغط ملف `antika-online-bookstore.zip` في مكان سهل، مثلاً: سطح المكتب.
   (أو انسخه من GitHub: `git clone https://github.com/NEX-ESAA/antika-online-bookstore.git`)
2. افتح VS Code ← **File ← Open Folder** ← اختر مجلد المشروع (المجلد الذي فيه `composer.json`).
3. إن سألك VS Code: *Do you trust the authors?* اختر **Yes, I trust the authors**.
4. ستظهر رسالة في الأسفل تقترح **الإضافات الموصى بها** للمشروع، اضغط **Install**:
   - **Laravel**: إكمال تلقائي لأسماء المسارات والصفحات، وتلوين قوالب Blade.
   - **PHP Intelephense**: فهم كود PHP، والانتقال إلى تعريف أي دالة بـ `Ctrl + Click`.
   - **Tailwind CSS IntelliSense**: إكمال تلقائي لأصناف التصميم.

   الإضافات اختيارية، والمشروع يعمل بدونها.

---

## 4. الإعداد (المرة الأولى فقط)

افتح الطرفية داخل VS Code: القائمة **Terminal ← New Terminal**، أو اختصار `` Ctrl + ` ``.

نفّذ:

```bash
composer run setup
```

هذا الأمر الواحد يقوم بكل شيء:

1. يثبّت حزم PHP (مجلد `vendor`).
2. ينشئ ملف الإعدادات `.env` ويولّد مفتاح التشفير.
3. ينشئ قاعدة البيانات `database/database.sqlite` ويملؤها بالبيانات التجريبية: 78 كتاباً، و191 طلباً، والحسابات.
4. يربط مجلد الصور المرفوعة (`storage:link`).
5. يثبّت حزم الواجهة (مجلد `node_modules`) ويبني ملفات التصميم.

يحتاج **اتصالاً بالإنترنت** لتحميل الحزم، وقد يستغرق بضع دقائق في المرة الأولى.

> ⚠️ لا تعد تشغيل `composer run setup` بعد ذلك إلا إن أردت البدء من الصفر: فهو يمسح قاعدة البيانات ويعيد البيانات التجريبية.

---

## 5. تشغيل الموقع (كل مرة)

```bash
php artisan serve
```

ثم افتح المتصفح على: **http://127.0.0.1:8000**
(يُحوَّل تلقائياً إلى النسخة العربية `/ar`، والإنجليزية على `/en`).

لإيقاف الموقع: اضغط `Ctrl + C` داخل الطرفية.

**طريقة بديلة دون كتابة أوامر:** القائمة **Terminal ← Run Task…** واختر من المهام الجاهزة في المشروع:

| المهمة | ماذا تفعل |
|---|---|
| 1. إعداد المشروع (أول مرة فقط) | `composer run setup` |
| 2. تشغيل الموقع | `php artisan serve` (أيضاً بالاختصار `Ctrl + Shift + B`) |
| 3. تشغيل الموقع مع تحديث الواجهة مباشرة | `composer run dev` |
| 4. تشغيل الاختبارات | `php artisan test` |
| 5. إعادة البيانات التجريبية | `php artisan migrate:fresh --seed` |

> **متى أستخدم `composer run dev`؟** عند تعديل التصميم: يشغّل الموقع ومعه Vite، فتظهر تعديلات CSS وقوالب Blade فوراً دون إعادة البناء. للعرض العادي يكفي `php artisan serve`.

---

## 6. حسابات التجربة

كلمة المرور لجميع الحسابات: **`password`**

| الحساب | البريد |
|---|---|
| المدير العام (لوحة التحكم كاملة) | `admin@antika.test` |
| عميلة تجريبية (طلبات بكل الحالات وتوصيات) | `customer@antika.test` |
| موظف المخزون | `inventory@antika.test` |
| خدمة العملاء | `support@antika.test` |

لوحة التحكم على: **http://127.0.0.1:8000/ar/admin**

**بطاقات الدفع التجريبية:** `4242 4242 4242 4242` (نجاح)، و `4000 0000 0000 0002` (رفض)، مع أي تاريخ انتهاء مستقبلي مثل `12/30` وأي رمز من 3 أرقام.

---

## 7. أوامر مفيدة

| الأمر | الفائدة |
|---|---|
| `php artisan serve --port=8080` | تشغيل الموقع على منفذ آخر إن كان 8000 مستخدماً |
| `php artisan migrate:fresh --seed` | إعادة البيانات التجريبية إلى حالتها الأولى (مفيد قبل العرض) |
| `php artisan test` | تشغيل الاختبارات الآلية الـ 57 |
| `npm run build` | إعادة بناء ملفات التصميم بعد تعديلها |
| `php artisan route:list` | عرض كل مسارات الموقع |
| `php artisan optimize:clear` | مسح كل الذاكرة المؤقتة عند ظهور سلوك غريب |

---

## 8. أين أجد الكود في VS Code؟

استخدم `Ctrl + P` واكتب اسم الملف للوصول إليه مباشرة.

| ما تبحث عنه | الملف أو المجلد |
|---|---|
| كل المسارات | `routes/web.php` |
| متحكمات واجهة العميل | `app/Http/Controllers/Store/` |
| متحكمات لوحة التحكم | `app/Http/Controllers/Admin/` |
| النماذج (الجداول) | `app/Models/` |
| البحث العربي | `app/Support/ArabicText.php` |
| السلة | `app/Support/Cart.php` |
| الدفع التجريبي | `app/Support/DemoPayment.php` |
| التوصيات | `app/Support/Recommender.php` |
| إعدادات المتجر (الشحن، هدف المبيعات) | `config/midad.php` |
| الصفحات | `resources/views/` |
| الألوان والوضع الداكن | `resources/css/theme.css` |
| الرسوم البيانية | `resources/js/charts.js` |
| الترجمة العربية | `lang/ar.json` |
| الجداول | `database/migrations/` |
| البيانات التجريبية | `database/seeders/` |
| الاختبارات | `tests/Feature/` |

شرح كامل لكل جزء في **تقرير-مشروع-Antika.pdf** وفي `docs/دليل-المشروع.md`.

---

## 9. حل المشكلات الشائعة

| المشكلة | الحل |
|---|---|
| `'php' is not recognized` أو `command not found` | أغلق VS Code وافتحه من جديد بعد تثبيت PHP، حتى يقرأ المسار الجديد. إن استمرت، أعد تشغيل الجهاز. |
| `could not find driver` أو خطأ يذكر `sqlite` | إضافة SQLite غير مفعّلة. افتح ملف `php.ini` (يظهر مكانه بالأمر `php --ini`)، واحذف `;` من بداية السطرين `extension=pdo_sqlite` و `extension=sqlite3`، ثم احفظ. |
| `Vite manifest not found` أو الصفحة بلا تنسيق | نفّذ `npm install` ثم `npm run build`. |
| `Address already in use` (المنفذ 8000 مشغول) | `php artisan serve --port=8080` وافتح http://127.0.0.1:8080 |
| `No application encryption key` | `php artisan key:generate` |
| خطأ في قاعدة البيانات أو جداول ناقصة | `php artisan migrate:fresh --seed` |
| صور الكتب المرفوعة من لوحة التحكم لا تظهر | `php artisan storage:link` |
| `composer run setup` توقف أثناء التحميل | تأكد من الاتصال بالإنترنت، ثم أعد تشغيل الأمر. |
| على Windows: `running scripts is disabled` عند تشغيل npm | في PowerShell نفّذ: `Set-ExecutionPolicy -Scope CurrentUser RemoteSigned` ثم أعد المحاولة. |

---

## 10. قبل العرض أمام اللجنة

1. شغّل `php artisan migrate:fresh --seed` لتعود البيانات التجريبية نظيفة.
2. شغّل `php artisan test` وتأكد أن كل الاختبارات تنجح.
3. شغّل `php artisan serve` وافتح الموقع مرة للتأكد.
4. الموقع يعمل **دون إنترنت** بعد الإعداد: الصور والخطوط كلها داخل المشروع.
