# واجب 2 — Advanced Computer Programming

الطالب: هود سعود الشمري — 202206724

## وش الموجود؟

- مشروع Laravel يعرض 10 مقررات و3 مدرسين.
- قائمة المقررات: `/courses`.
- تفاصيل المقرر ومدرسه: `/courses/{id}`.
- Blade layout مشترك، component لبطاقة المقرر، حلقات وشروط.
- قاعدة بيانات وعلاقات ومهاجرات وSeeder.
- README بالإنجليزية فيه جميع خطوات التشغيل وشرح دورة الطلب وإقرار استخدام ChatGPT.
- اختبارات آلية وحفظ مراحل التنفيذ في Git.

## التشغيل على ويندوز

1. فك ضغط الملف كاملًا؛ لا تشغّل الملفات من داخل ZIP.
2. افتح مجلد `acp-assignment2-course-catalog`، ثم افتح PowerShell داخل المجلد. المفروض تشوف ملف `artisan`.
3. تأكد من تثبيت Composer ومن عمل `php -v`. إذا PHP غير معروف، نفّذ هذا السطر للجلسة الحالية إذا كان XAMPP في المسار الافتراضي:

```powershell
$env:Path = "C:\xampp\php;" + $env:Path
```

4. نفّذ الأوامر التالية واحدًا واحدًا:

```powershell
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

5. افتح http://127.0.0.1:8000/courses واترك الطرفية مفتوحة.

التشغيل الافتراضي يستخدم SQLite، لذلك ما تحتاج تشغل MySQL أو Apache. إذا ظهرت `could not find driver`، فعّل `pdo_sqlite` و`sqlite3` في ملف `php.ini` الذي يظهر عند تشغيل `php --ini`، ثم أعد تشغيل السيرفر. خيار MySQL ومنفذ 3307 موضحان في README.

## رابط Git المطلوب للتسليم

الملف `course-catalog.bundle` الموجود بجانب مجلد المشروع يحفظ مراحل العمل الفعلية. افتح الطرفية من المجلد الذي يحتوي هذا الملف ونفّذ:

```powershell
git clone course-catalog.bundle course-catalog-repo
cd course-catalog-repo
git remote remove origin
```

أنشئ مستودعًا فارغًا في حسابك على GitHub، بدون README أو gitignore إضافيين، ثم استبدل `YOUR_REPOSITORY_URL` برابط المستودع الحقيقي:

```powershell
git remote add origin YOUR_REPOSITORY_URL
git push -u origin main
```

استخدم رابط المستودع في التسليم. إذا كان خاصًا، لازم تعطي المدرّس صلاحية الوصول. لا ترفع الملفات يدويًا إذا تبي تحافظ على سجل الـ commits. ملف bundle لوحده لا يغني عن الرابط المطلوب.

## قبل التسليم

- شغّل الموقع وجرب فتح تفاصيل أكثر من مقرر.
- اقرأ الملفات الأساسية؛ العلاقة `hasMany` تعني أن المدرّس يدرّس عدة مقررات، و`belongsTo` تعني أن المقرر مرتبط بمدرّس واحد.
- فقرة دورة Laravel في README كُتبت بمساعدة AI؛ أعد صياغتها بأسلوبك بعد فهمها لأن التعليمات تطلب ذلك.
- أبقِ إقرار استخدام الذكاء الاصطناعي؛ التعليمات تطلب ذكر الأداة والغرض من استخدامها.
- لتشغيل الاختبارات: `php artisan test`.
- ملف ZIP النهائي لا يحتوي `vendor/` أو `.env` أو قاعدة بيانات محلية. الموجود `.env.example` قالب إعداد فقط.
- التعليمات المصورة فيها اختلاف في الدرجة وموعد التسليم؛ اعتمد التاريخ الحالي في صفحة الواجب.

## شرح الملفات الأساسية

| الملف | وظيفته |
| --- | --- |
| `routes/web.php` | يحدد الروابط ويوجه الطلبات للـ Controller |
| `app/Http/Controllers/CourseController.php` | يجلب البيانات ويرسلها إلى الواجهات |
| `app/Models/Course.php` | يمثل المقرر ويحدد علاقته بالمدرّس |
| `app/Models/Instructor.php` | يمثل المدرّس ويحدد علاقته بالمقررات |
| `database/migrations/` | ينشئ الجداول والمفتاح الأجنبي |
| `database/seeders/CourseCatalogSeeder.php` | يضيف البيانات التجريبية |
| `resources/views/layouts/app.blade.php` | القالب المشترك |
| `resources/views/components/course-card.blade.php` | بطاقة المقرر القابلة لإعادة الاستخدام |
| `resources/views/courses/` | صفحتا القائمة والتفاصيل |
| `tests/Feature/CourseCatalogTest.php` | اختبارات سلوك الموقع والبيانات |
