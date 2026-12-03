فرسان الفجر — نظام الحضور والبطاقات التعريفية الذكي بـ QR Code
فرسان الفجر (Forsan Al-Fajr) هو تطبيق ويب متكامل مبني باستخدام Laravel وMySQL لأتمتة تسجيل الحضور، وتوليد بطاقات QR التعريفية، ومسح الرموز بشكل فوري ومباشر عبر الكاميرا.

أبرز المزايا
مسح مباشر وفوري عبر الكاميرا: مسح رموز QR مباشرة من المتصفح باستخدام مكتبة html5-qrcode لتسجيل الحضور بسرعة ودقة دون تلامس.

توليد بطاقات QR وطباعتها جماعياً: إنشاء بطاقات تعريفية مخصصة لكل طالب باستخدام مكتبة qrcodejs مع دعم الطباعة الجماعية (Batch Printing).

لوحة تحكم واستعلام سريع: واجهة عربية مرتبة (RTL) لإدارة السجلات، ومتابعة الحضور اليومي، والبحث والاستعلام الفوري.

بنية برمجية منظمة: اعتماد طبقات خدمة مستقلة (مثل AttendanceService) لفصل منطق العمل عن المتحكمات (Controllers) وتسهيل الصيانة والتطوير.

حماية وسلامة البيانات: مسارات محمية بالمصادقة وترحيلات قاعدة بيانات منظمة (Migrations) لضمان موثوقية سجلات الحضور.

التقنيات المستخدمة
الواجهة الخلفية (Back-End): PHP 8.2+، إطار العمل Laravel

قاعدة البيانات (Database): MySQL

الواجهة الأمامية (Front-End): Blade Templates، Tailwind CSS، JavaScript

مكتبات QR: html5-qrcode للمسح بالكاميرا، وqrcodejs لتوليد الرموز

خطوات التشغيل محلياً
نسخ المستودع إلى جهازكِ:git clone [https://github.com/razanAlkasme/forsan-alfajr.git](https://github.com/razanAlkasme/forsan-alfajr.git)cd forsan-alfajr

تثبيت حزم PHP وحزم الواجهة الأمامية:composer installnpm install && npm run build

إعداد ملف البيئة وقاعدة البيانات:cp .env.example .envphp artisan key:generate
ثم تعديل بيانات الاتصال بقاعدة البيانات (DB_DATABASE، DB_USERNAME، DB_PASSWORD) داخل ملف .env.

إنشاء جداول قاعدة البيانات:php artisan migrate

تشغيل خادم التطوير  :php artisan serve
