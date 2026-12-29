# كود التطور — منصة الأدوات الشاملة (Code Elta6ur Tools)

منصة ويب عربية (RTL، Mobile-First) تضم **218 أداة وحاسبة تفاعلية** — عدد ملفات `tools/` الفعلي في المستودع — في المال والأعمال، البناء والتشطيب، الطاقة والكهرباء، السيارات والسفر، التعليم، معالجة النصوص العربية، وأدوات المطورين.

**🌐 المنصة حية:** [code-elta6ur.sy](https://code-elta6ur.sy/)

## ما الموجود فعلًا في المستودع

- `tools/`: 218 ملف PHP، كل ملف أداة/حاسبة مستقلة (رواتب، دهان وإسمنت، بطاريات وطاقة شمسية، معدلات دراسية، منسقات JSON/XML/CSS/JS/SQL، Base64 وJWT وUUID وRegex…).
- `includes/`: سجل الأدوات المركزي `tools_registry.php`، الترويسة والتذييل والقائمة الجانبية، تخطيط موحد للأدوات، المصادقة، وبيانات منظومة كود التطور.
- `index.php` + `tool.php`: الصفحة الرئيسية والموجّه الديناميكي للأدوات بالـ slug، مع SEO لكل أداة (Canonical، Open Graph، FAQPage Schema).
- `auth/` و`user/` و`admin/`: تسجيل/دخول، لوحة مستخدم ومفضلة ومخرجات محفوظة، ولوحة إدارة.
- `api/`: نقاط بحث فوري بمرادفات عربية، تبديل المفضلة، وحفظ المخرجات.
- `config/` و`database/`: إعدادات التطبيق وقاعدة البيانات مع تبديل تلقائي MySQL/SQLite عبر PDO.
- `scripts/`: فحص syntax لكل الأدوات، التحقق من تطابق السجل، فحص HTTP/API، وسكربت نشر. CI عبر GitHub Actions (`.github/`).

## التقنيات

PHP 8.0+ خام (Native، دون إطار عمل) مع PDO، وVanilla JavaScript (ES6+) وCSS3 بمتغيرات تصميم ووضع ليلي، وMySQL/MariaDB في الإنتاج مع SQLite كبديل تلقائي محليًا. حماية CSRF وكلمات مرور `PASSWORD_BCRYPT` وكوكيز HttpOnly/SameSite حسب التوثيق والكود. لا Node ولا Composer للتشغيل.

## التشغيل محليًا

المتطلبات: PHP 8.0+ مع `pdo` و`pdo_sqlite` (و`pdo_mysql` اختياريًا).

```bash
git clone https://github.com/mokashreef/code-elta6ur-tools.git
cd code-elta6ur-tools
php -S 127.0.0.1:8080
# افتح http://127.0.0.1:8080/
```

فحص الجودة: `php scripts/fast_syntax_check.php` و`php scripts/verify_status.php`.

## إضافة أداة

سجّل الأداة في `includes/tools_registry.php` ثم أنشئ ملفها في `tools/` بالتخطيط الموحد — التفاصيل في قسم «معمارية الأدوات» من توثيق المستودع.

## الترخيص

لا يوجد ملف `LICENSE` منفصل؛ يعلن توثيق المشروع أن المنصة محمية بحقوق منظومة كود التطور © 2026 وجميع الحقوق محفوظة، مع إتاحة استخدام الأدوات مجانًا للمستخدمين. لا تُمنح حقوق نسخ أو إعادة توزيع للكود.

---

*تطوير: محمد أبو خشريف (mohammad abu kashreef) — [GitHub](https://github.com/mokashreef) · منظومة كود التطور*
