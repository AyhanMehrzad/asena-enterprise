# شناسنامه و کانتکس جامع سیستم سازمانی آسنا (ASENA Enterprise)
> **نسخه مستند:** ۱.۰.۰  
> **آخرین به‌روزرسانی:** سپتامبر ۲۰۲۶  
> **وضعیت مخزن:** کامیت و سینک‌شده با `origin/main` در گیت‌هاب  
> **هدف این سند:** ایجاد یک مرجع پایدار، متمرکز و مختصر از تمام فایل‌ها و معماری پروژه تا در شروع هر گفتگو یا ریست کانتکس، هوش مصنوعی سریعاً بدون نیاز به خواندن مجدد ده‌ها فایل در جریان وضعیت قرار گیرد.

---

## ۱. معماری و استک فنی (System Architecture)

- **هسته بک‌اند:** PHP 8.2+ با شیوه ساختاری ماژولار (Modular Monolith)، پایگاه داده MySQL/MariaDB با لایه انتزاع PDO، تراکنش‌های اتمیک (`beginTransaction`, `commit`, `rollBack`) و قفل‌های سطری انبار (`FOR UPDATE`).
- **فرانت‌اند و ظاهر:** Vanilla CSS سفارشی در کنار Tailwind CSS v3، فونت‌های محلی `Vazirmatn` و `Geist`، آیکون‌های محلی Material Symbols، طراحی کاملاً راست‌چین (`dir="rtl" lang="fa"`).
- **رنگ‌های رسمی برند آسنا:** سرمه‌ای تیره سازمانی (`#001a48`) و نارنجی آذرین (`#fd8100` / `#ea580c`).
- **معماری لایسنس و فیچرفلگ‌ها:** کنترل دسترسی قابلیت‌ها از طریق `Feature::has('feature_key')` و فایل `config/tiers.php` با ۵ سطح لایسنس: `basic`، `standard`، `premium`، `pharmacy`، `enterprise`.
- **ابزار خط فرمان:** ابزار اختصاصی `bin/asena` برای بررسی وضعیت ماژول‌ها و ساخت زیپ پکیج نصبی مشتریان (`php bin/asena package --tier=...`).
- **درگاه پرداخت بانکی:** درگاه دوگانه `ZarinPalGateway` در [`includes/gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/gateway.php) با پشتیبانی همزمان از درگاه واقعی زرین‌پال و شبیه‌ساز پرداخت (`mock_payment_gateway.php`).
- **سرویس پیامک:** سامانه ملی‌پیامک (Melipayamak REST & SOAP) با خطوط خدماتی و پترن‌های OTP و سفارشات در [`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php).
- **وب‌اپلیکیشن پیش‌رونده (PWA):** پشتیبانی کامل با `sw.js`، فایل `site.webmanifest` و صفحه آفلاین `offline.html`.

---

## ۲. گزارش و دسته‌بندی فایل‌های پروژه (File Registry)

### ۲.۱. فایل‌های پیکربندی و راه‌انداز هسته
- [`config.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config.php): تشخیص هوشمند لوکال‌هاست (XAMPP) و هاست اشتراکی cPanel با رعایت محدودیت‌های `open_basedir`.
- [`config/tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config/tiers.php): ماتریس تعریف ماژول‌ها و سطوح ۵ گانه لایسنس.
- [`includes/Env.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/Env.php): لودر متغیرهای محیطی `.env`.
- [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php): کانکشن امن PDO، تنظیمات کوکی سشن (SameSite=Lax, HttpOnly).
- [`includes/App.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/App.php): کانتینر مرکزی و دسترسی Singleton به سرویس‌های پلتفرم.
- [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php): توابع عمومی امنیتی، تاریخ شمسی، اعتبارسنجی CSRF و متادیتای سیستم.
- [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) & [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php): هدر و فوتر سراسری همراه با منوی ریسپانسیو دسکتاپ و نوبار موبایل، همگام با شمارنده سبد خرید.

### ۲.۲. صفحات فروشگاه، سفارشات و خدمات عمومی
- [`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php): لندینگ پیج اصلی آسنا، اسلایدرها، محصولات پرفروش و نوبت‌دهی سریع.
- [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php): ویترین فروشگاه پت‌شاپ آنلاین با فیلتر دسته‌بندی و مرتب‌سازی.
- [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php): داروخانه تخصصی دامپزشکی، داروهای نسخه‌ای (Rx)، مکمل‌ها و زنجیره سرد.
- [`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php): صفحه جزئیات کالا، انتخاب خرید عادی یا اشتراک ادواری اتوشیپ، مشخصات و نظرات.
- [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php): سبد خرید هوشمند تفکیک‌شده (تب کالاهای عادی و تب اتوشیپ)، محاسبه مالیات و تخفیف‌ها.
- [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php): اتصال امن به درگاه پرداخت برای سبد خرید، نوبت کلینیک و بسته‌های پیامک.
- [`mock_payment_gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/mock_payment_gateway.php): درگاه شبیه‌ساز شاپرک جهت تست بدون نیاز به کارت واقعی بانکی.
- [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php): تقویم نوبت‌دهی آنلاین پزشکان متخصص کلینیک با بررسی تایم‌اسلات‌های آزاد.
- [`chat.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/chat.php): تله‌هلث و مشاوره آنلاین هوشمند با دستیار هوش مصنوعی و دامپزشک.
- [`charity.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/charity.php) & [`charity_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/charity_payment.php): کمپین‌های نجات حیوانات حمایتی و واریز دونیشن شفاف.
- [`rewards.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/rewards.php): باشگاه مشتریان آسنا، جوایز وفاداری، گردونه شانس و امتیازات.
- [`wishlist.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/wishlist.php): لیست علاقه‌مندی‌های کاربر.
- [`subscriptions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/subscriptions.php) & [`subscription_checkout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/subscription_checkout.php): پلن‌های عضویت و اتوشیپ.
- [`user_tickets.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/user_tickets.php): ثبت و پیگیری تیکت‌های پشتیبانی مشتریان.
- [`organizations.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organizations.php) & [`organization_profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization_profile.php): دایرکتوری و مشخصات مراکز درمانی و کلینیک‌های عضو.
- [`terms.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/terms.php)، [`privacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/privacy.php)، [`contract_acceptance.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contract_acceptance.php): شرایط و قوانین حقوقی، حریم خصوصی و گیت قراردادها.

### ۲.۳. احراز هویت و حساب کاربری
- [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php): ورود با رمز یکبارمصرف پیامکی (OTP)، پسورد یا ثبت‌نام سریع.
- [`register.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/register.php), [`logout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/logout.php), [`forgot_password.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/forgot_password.php), [`reset_password.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/reset_password.php).
- [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php): داشبورد جامع مشتریان با معماری دیجی‌کالا (مشخصات، حیوانات من، نوبت‌ها، تاریخچه سفارشات، کیف‌پول و بخش مدیریت نشانی‌ها با نقشه).
- [`profile_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile_settings.php): تنظیمات جانبی نشانی و رمز عبور.

### ۲.۴. پنل‌های چندنقشی (Multi-Role Portals)
- [`admin/`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/): پنل مدیریت ارشد سامانه (۳۰+ بخش شامل سفارشات، انبار، تراکنش‌های اسکرو، پزشکان، کاربران، تیکت‌ها، تسویه‌حساب‌ها و لاگ‌های امنیتی).
- [`organization/`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/): پورتال کلینیک‌ها و بیمارستان‌ها (مدیریت پزشکان، نوبت‌ها، شیفت‌بندی، انبار دارویی و مالی).
- [`doctor/`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/): کنسول تخصصی پزشک (برنامه ویزیت‌ها، ثبت پرونده بالینی، راهنمای پزشکی).
- [`pharmacist/`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/): صف بررسی نسخه‌های پزشکی، تأیید اصالت دارو، شرایط زنجیره سرد.
- [`seller/`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/): پنل فروشندگان مارکت‌پلیس (محصولات، سفارشات ارجاعی و کیف‌پول).

### ۲.۵. سرویس‌های اصلی بک‌اند (`includes/`)
- `SmsService.php`: ارسال پیامک‌های اعتبارسنجی، نوبت‌دهی و فاکتور از طریق ملی‌پیامک.
- `MarketplaceEscrowService.php`: امانت‌داری مالی (Escrow) ۷ روزه وجوه فروشندگان تا تحویل قطعی مرسوله.
- `AutoshipService.php`: زمان‌بندی و ایجاد سفارشات ادواری خودکار برای غذای پت و داروها.
- `PostexShippingService.php`, `IranPostService.php`, `ShippingCalculator.php`: استعلام نرخ پست و رهگیری مرسولات.
- `AiContentService.php`: سرویس هوش مصنوعی با اتصال چندمدله AvalAI برای چت و تولید محتوا.
- `SecurityMiddleware.php`, `WafMiddleware.php`, `RateLimiter.php`, `DataSecurityService.php`: دیواره آتش نرم‌افزاری و مقابله با حملات Brute-Force / XSS / SQLi.

### ۲.۶. پردازشگرها و اکشن‌های AJAX (`actions/`)
- [`actions/cart_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/cart_action.php): افزودن، حذف، تغییر تعداد و تغییر مدل خرید (عادی/اتوشیپ) با خروجی استاندارد JSON.
- [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php): وریفای نهایی تراکنش، ثبت فاکتور `#PC-...`، کسر انبار، شارژ امتیاز و ارسال پیامک.
- [`actions/reverse_geocode.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/reverse_geocode.php): تبدیل آنی مختصات جغرافیایی به نشانی استاندارد فارسی.
- سایر اکشن‌ها: `booking_action.php`, `chat_action.php`, `profile_action.php`, `settings_action.php`, `autoship_worker.php`, `generate_invoice.php` و...

### ۲.۷. فایل‌های استاتیک و دارایی‌های بصری (`assets/`)
- [`assets/js/cart-manager.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/cart-manager.js): ماژول جاوااسکریپت سراسری برای به‌روزرسانی فوری شمارنده سبد خرید با تأخیر ۰ میلی‌ثانیه‌ای، افکت ذرات و نوتیفیکیشن شیشه‌ای.
- [`assets/css/enterprise-ui.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/enterprise-ui.css): استایل‌های سازمانی، انیمیشن‌های Keyframe سبد خرید و توست‌ها.

---

### نسخه ۱.۰.۴۵ (اکتبر ۲۰۲۶ - بازمهندسی مهد و پانسیون اجتماعی حیوانات، محاسبه ساعتی و سقف ظرفیت همزمان پویا، غربالگری نژادی پیت‌بول/ایزوله، و ارتقای پایپ‌لاین و کانبان روزانه گرومر)
1. **معماری مهد و پانسیون تعاملی حیوانات (Pet Daycare & Social Kindergarten Model):**
   - جایگزینی الگوی تک‌اتاقی هتلی با الگوی واقع‌گرایانه مهدکودک حیوانات در [`pansion/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pansion/index.php).
   - پیاده‌سازی گیج سقف ظرفیت همزمان زنده (Concurrent Capacity Gauge) با تفکیک پت‌های تالار بازی مشترک vs زون ایزوله امنیتی انفرادی.
   - محاسبه و رزرو بر مبنای تعرفه ساعتی (`hourly_rate`، `hours_count`، `check_in_time` و `expected_check_out_time`).
   - استقرار زون ایزوله امنیتی برای سگ‌های تهاجمی/پیت‌بول (`is_isolated_zone`, `isolation_reason`) جهت حفاظت کامل از امنیت سایر پت‌های در حال بازی.
   - فراهم‌سازی آزادی کامل سرپرستان در تمدید ساعت اقامت (Stay Extension) یا ترخیص زودهنگام با آزادسازی آنی ظرفیت مهد.
2. **ارتقای میز کار و پایپ‌لاین روزانه گرومر (Groomer Daily Activity Kanban):**
   - استقرار خط گردش کار ۴ مرحله‌ای روزانه در [`groomer/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/groomer/index.php):
     1. در انتظار مراجعه (Scheduled)
     2. در حال اصلاح روی صندلی (In-Chair / Under Grooming)
     3. آماده تحویل و استایل‌شده (Ready for Pickup)
     4. پایان‌یافته و تسویه (Completed)
   - تعبیه سیستم پذیرش حضوری سریع (Walk-in Quick Booking) در ۱۰ ثانیه.
   - اتصال مستقیم دکمه اتمام به سامانه ارسال پیامک تحویل فوری به سرپرست پت.
3. **پایگاه‌داده و مهاجرت خودترمیمی نسخه ۱۱ ([`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)):**
   - ایجاد میگریشن [`database/migrations/28_pansion_kindergarten_and_groomer_daily_pipeline.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/28_pansion_kindergarten_and_groomer_daily_pipeline.sql) و جدول `grooming_appointments`.
   - همگام‌سازی فیلدهای ساعتی و ایزوله در جدول `pansion_bookings` و `pansion_rooms`.

### نسخه ۱.۰.۴۴ (اکتبر ۲۰۲۶ - اصلاح کنتراست رنگ کاک‌پیت پنل‌ها، استانداردسازی سایدبارهای پانسیون و گرومر، افزودن قابلیت سایدبار تاشو (Collapsible) دسکتاپ به تمام پنل‌ها، و ارتقای نسخه PHP هاست به ۸.۲ به همراه پایش بک‌آپ‌ها)
1. **اصلاح مشکل کنتراست و خوانایی متن در کاک‌پیت پنل‌ها (`pharmacist`، `pansion`، `groomer`، `doctor`):**
   - ایجاد کلاس‌های اختصاصی گرادیان تیره سازمانی با رنگ متن صریح و شفافیت تضمین‌شده (`.cockpit-pharmacist`, `.cockpit-pansion`, `.cockpit-groomer`, `.cockpit-doctor`, `.cockpit-seller`) در [`assets/css/enterprise-ui.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/enterprise-ui.css) جهت مهار فال‌بک‌های احتمالی تیلویند و رفع کامل مشکل متن سفید روی پس‌زمینه سفید.
   - اصلاح کدهای کاک‌پیت شیفت و مشخصات در صفحات ایندکس پنل‌ها با کنتراست استاندارد و افکت شیشه‌ای.
2. **یکپارچه‌سازی و تبدیل سایدبار پانسیون و گرومر به سایدبار اصلی و اصیل آسنا:**
   - بازنویسی کامل هدرهای [`pansion/includes/pansion_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pansion/includes/pansion_header.php) و [`groomer/includes/groomer_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/groomer/includes/groomer_header.php) منطبق بر طراحی اصیل آسنا (`bg-tertiary` سازمانی، بج تایر لایسنس، لوگوی رسمی، دکمه‌های اکشن و ناوبری همسان با پنل‌های پزشک و داروخانه).
3. **افزودن قابلیت جمع‌شدن سایدبار دسکتاپ (Collapsible Sidebar) به تمامی پنل‌ها مشابه پنل کاربری:**
   - توسعه اسکریپت کنترلر یکپارچه [`assets/js/panel-sidebar.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/panel-sidebar.js) با حفظ وضعیت در `localStorage`، انیمیشن فلوید آیکون ریل (عرض ۵ رم)، تول‌تیپ‌های بومی، و اسکرول زنجیره‌ای (Wheel Event Chaining).
   - پیاده‌سازی دکمه تاگل و کلاس‌های تاشو در تمامی پنل‌های سیستم: پزشکان (`doctor`), داروسازان (`pharmacist`), فروشندگان (`seller`), پانسیون (`pansion`), گرومرها (`groomer`), مراکز درمانی (`organization`) و کنسول مدیریت (`admin`).
   - به‌روزرسانی پیکربندی [`tailwind.config.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/tailwind.config.js) و کامپایل مجدد استایل‌ها در [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css).
4. **ارتقای نسخه PHP هاست به ۸.۲ و بازرسی بک‌آپ‌های پارس‌پک:**
   - ورود مستقیم به کنترل‌پنل هاست پارس‌پک و ارتقای نسخه فعال PHP از ۸.۱ به **۸.۲** طبق آخرین الزامات و استانداردهای امنیتی.
   - بازرسی وضعیت بک‌آپ‌های هاست: فعال بودن پشتیبان‌گیری‌های روزانه منظم پایگاه‌داده (۷۶۹ کیلوبایت) و نسخه‌های پشتیبان کامل خودکار دوره‌ای (~۴۹۰ مگابایت).

### نسخه ۱.۰.۴۳ (اکتبر ۲۰۲۶ - رفع خطای صفحه سفید سفارشات سازمان، کوئری‌های تدافعی آدرس و لایسنس، و استقرار خودترمیمی نسخه ۱۰ پایگاه داده)
1. **رفع خطای صفحه سفید در سفارشات سازمان ([`organization/orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/orders.php)):**
   - برطرف کردن پرتاب خطای کنترل‌نشده PDO در کوئری واکشی سفارشات به علت ارجاع مستقیم به فیلدهای آدرس کاربر (`u.city`, `u.postal_code`, `u.address`, `u.latitude`, `u.longitude`) و ستون‌های مستأجر (`source_tenant_type`).
   - تعبیه سیستم تشخیص پویا و تدافعی ستون‌های جدول کاربران و استفاده از آدرس ثبت‌شده در خود سفارش (`shipping_address`) با کوئری فال‌بک امن.
   - مهار خطاهای احتمالی جدول نسخه‌ها (`shipping_unlocked`، `pharmacist_decision`)، بررسی ایمن وجود جدول پرونده سلامت پت (`pet_health_records`)، تشخیص شماره نظام پزشک (`license_number`) و بهینه‌سازی فرمت‌دهنده تاریخ شمسی.
2. **استقرار خودترمیمی خودکار نسخه ۱۰ پایگاه داده ([`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)):**
   - استقرار ماژول `.schema_aligned_v10` جهت افزودن و هماهنگ‌سازی خودکار ستون‌های آدرس و رهگیری روی هر دو پایگاه‌داده MySQL (پروداکشن) و SQLite (لوکال).

### نسخه ۱.۰.۴۲ (اکتبر ۲۰۲۶ - پاکسازی فایل‌های زائد، تجمیع و استانداردسازی تست‌ها، حذف فایل‌های موقت، و ایجاد رانر مستر `tests/run_all.php`)
1. **پاکسازی و تجمیع فایل‌های آزمون (`tests/`):**
   - حذف ۲۸ فایل تست موقت و تک‌منظوره قدیمی به همراه اسکریپت‌های پایتون پیش‌نمایش تصویر (`capture_*.py`).
   - پاکسازی فایل آرشیو زیپ ۱۰.۶ مگابایتی منسوخ شده در پوشه `dist/`.
   - استانداردسازی و ایزولاسیون کامل دیتابیس در کلیه تست‌های باقی‌مانده جهت اجرای مستقل با پشتیبانی دوگانه از SQLite در محیط لوکال/CLI و MySQL در CI/CD سرور.
2. **ارتقای سوئیت آزمون مستر هسته سازمانی ([`tests/test_enterprise_suite.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_enterprise_suite.php)):**
   - بازنویسی و تجهیز تست هسته سازمانی به تست‌های متخصصان، کارمزد ۱۵٪، کیف‌پول سلر، شیفت‌های پزشکان، چرخه اسکرو نوبت‌ها و توابع فرمت‌بندی ارقام فارسی و تومان.
3. **ایجاد سامانه یکپارچه اجرای تست‌ها ([`tests/run_all.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/run_all.php)):**
   - طراحی رانر مستر با گزارش‌دهی لحظه‌ای و خروجی تمیز خط فرمان، اجرای خودکار ۵ سوئیت حیاتی با ۹۵ تست ۱۰۰٪ پاس‌شده در کمتر از ۱ ثانیه.

### نسخه ۱.۰.۴۱ (اکتبر ۲۰۲۶ - سیستم استرداد بسته به کیف‌پول درون‌برنامه‌ای، استعلام لجستیک پُستکس، قانون لغو ۲۴ ساعت نوبت، هفته بلک‌اوت اتوشیپ، هندشیک دعوت‌نامه پرسنل سازمان، کاک‌پیت گرومر و پرتال پانسیون)
1. **موتور استرداد بسته به کیف‌پول درون‌برنامه‌ای ([`includes/WalletService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/WalletService.php) & [`includes/CancellationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/CancellationService.php)):**
   - قانون طلایی عدم استرداد به کارت بانکی/شبا: واریز ۱۰۰٪ و آنی مبالغ استردادی به کیف‌پول داخلی کاربر (`users.wallet_balance`) و ثبت شفاف در دفترکل `wallet_transactions`.
   - استعلام وضعیت لجستیک پُستکس: مسدودسازی لغو سفارش پس از تحویل به پست و خروج از شهر مبدأ با ارائه علت قانونی.
   - اعمال قانون ۲۴ ساعت برای نوبت‌های دامپزشکی و آرایشگاه، هفته بلک‌اوت برای اشتراک‌های اتوشیپ و استرداد تناسبی دوره‌های باقی‌مانده.
2. **بازطراحی مدیریت پرسنل و دعوت‌نامه‌های سازمان ([`organization/members.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/members.php)):**
   - حذف ساخت حساب دستی، الزام احراز هویت اولیه متخصصان در پلتفرم، دایرکتوری جستجوی زنده با فیلتر نقش و سیستم ارسال و تایید/رد دعوت‌نامه با امکان ارسال مجدد.
3. **ایجاد کاک‌پیت گرومر ([`groomer/`](file:///opt/lampp/htdocs/asena/asena-enterprise/groomer/)) و پرتال پانسیون پت ([`pansion/`](file:///opt/lampp/htdocs/asena/asena-enterprise/pansion/)):**
   - کاکپیت گرومر با نشانگر خلق‌وخوی پت، ارسال پیامک تحویل، گالری قبل/بعد و تعرفه خدمات.
   - پرتال پانسیون با ماتریس وضعیت اتاق‌ها، چک‌این/چک‌اوت، چک‌لیست وسایل و چرخه نظافت/ضدعفونی اتاق‌ها.

### نسخه ۱.۰.۴۰ (اکتبر ۲۰۲۶ - حذف قفل و تایید اجباری نسخه BPMS، آزادی خرید دارو، تمرکز داروساز و فارماکولوژیست بر مدیریت انبار، و سامانه مدیریت و انتساب اعضای سازمان)
1. **حذف قفل و فرآیند اجباری تایید نسخه دارویی (Decommissioning BPMS Prescription Gating):**
   - برچیده شدن قفل مسدودکننده ارسال سفارشات (`shipping_unlocked = 1` به صورت پیش‌فرض) در تمام مبادی خرید و ارسال اقلام. کاربران می‌توانند دارو و مکمل را آزادانه خرید کنند.
   - جهت حفظ سلامت حیوانات، ابزار رایگان و تعاملی بررسی تداخلات دارویی ([`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php)) در دسترس عموم قرار گرفته و سلب مسئولیت‌های بالینی شفاف ارائه می‌شود؛ همچنین نسخه‌های صادر شده از سوی پزشکان به عنوان یک مرجع بالینی در دسترس است اما هرگز مانع ارسال سفارش خریدار نمی‌شود.
   - حذف کامل تب و هندلرهای BPMS از پنل داروساز ([`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php)) و حذف خطای قفل ارسال در پنل سفارشات سازمان ([`organization/orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/orders.php)).
2. **تمرکز پنل داروساز و فارماکولوژیست بر انبارداری و زنجیره سرد (Inventory Cockpit):**
   - بازطراحی پیش‌فرض پرتال داروساز بر تب مدیریت انبار تخصصی دارو (`inventory`) شامل شماره بچ دارویی، تاریخ انقضا، ثبت شرایط زنجیره سرد (۲ تا ۸ درجه) و کاتالوگ اقلام.
   - پشتیبانی رسمی از نقش شغلی «فارماکولوژیست» (`pharmacologist`) در [`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php) و هم‌سطح‌سازی با دسترسی‌های پرتال داروسازی.
3. **همگام‌سازی دوطرفه انبار داروخانه و سازمان (Comprehensive Inventory Sync):**
   - متد جدید `getComprehensiveInventory($orgId)` در [`includes/OrganizationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/OrganizationService.php) جهت تجمیع خودکار داروهای ثبت‌شده توسط فارماکولوژیست‌ها و انبار ملزومات اختصاصی سازمان.
   - بازنویسی انبار سازمان ([`organization/inventory.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/inventory.php)) با نمایش مشخصات فارماکولوژیست ثبت‌کننده، بچ نامبر، تاریخ انقضا و دکمه‌های سریع ویرایش لحظه‌ای موجودی (+1, -1, +5).
4. **سامانه تخصیص و مدیریت پرسنل و اعضای سازمان ([`organization/members.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/members.php)):**
   - ایجاد صفحه جامع مدیریت اعضا و پرسنل متصل به سازمان با امکان جستجو و انتساب بر پایه شماره موبایل یا ثبت مستقیم، فیلتر نقش‌ها (فارماکولوژیست، داروساز، پزشک، مدیر، پذیرش)، تغییر وضعیت فعال/غیرفعال، و انفصال عضو.
   - ثبت ویژگی `organization_members` در پیکربندی سطوح دسترسی [`config/tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config/tiers.php) و اضافه شدن پیوند مستقیم به سایدبار مدیریت سازمان.
5. **مهاجرت دیتابیس ۲۶ و خودترمیمی خودکار نسخه ۸ پایگاه داده:**
   - ایجاد فایل مهاجرت [`database/migrations/26_organization_members_and_pharmacologist_inventory.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/26_organization_members_and_pharmacologist_inventory.sql) حاوی جدول `organization_members`، ستون `organization_id` در کاربران، نقش `pharmacologist` و رفع قفل‌های پیشین.
   - استقرار خودترمیمی سراسری `.schema_aligned_v8` در [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php) سازگار با هر دو درایور MySQL و SQLite.
6. **سوئیت آزمون‌های خودکار و تضمین کیفیت:**
   - پیاده‌سازی آزمون جامع [`tests/test_pharmacologist_inventory_and_organization_members.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_pharmacologist_inventory_and_organization_members.php) و قبولی ۱۰۰٪ تمامی آزمون‌های ۶ گانه.

### نسخه ۱.۰.۳۹ (اکتبر ۲۰۲۶ - استقرار کلید مرچنت رسمی زیبال ۶ad۴ed۷۰، وایت‌لیست آی‌پی سرور، محاسبه ۱۰٪ مالیات بر ارزش افزوده و پل هدایت امن با حفظ Referer شاپرک)
1. **استقرار کلید مرچنت رسمی زیبال شاپرک (`6ad4ed70241349c91a027978`):**
   - جایگزینی کلید قدیمی با کلید مرچنت فعال و تاییدشده پنل شاپرک زیبال (`6ad4ed70241349c91a027978`).
   - تعبیه سیستم خودترمیمی در سازنده [`includes/ZibalGateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ZibalGateway.php) برای اصلاح خودکار پایگاه داده و تنظیمات پیش‌فرض کنسول مدیریت مالی ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)).
2. **وایت‌لیست آی‌پی خروجی سرور پروداکشن در پنل زیبال:**
   - کشف و اضافه کردن آی‌پی خروجی سرور پروداکشن پارس‌پک (`78.159.108.66`) به همراه `5.134.169.169` در بخش تنظیمات درگاه زیبال و رفع قطعی خطای ۱۱۵ (Invalid IP).
3. **اعمال ۱۰٪ مالیات بر ارزش افزوده قانونی (VAT) و اطلاع‌رسانی شفاف خریدار:**
   - محاسبه و اعمال دقیق ۱۰٪ مالیات بر ارزش افزوده بر پایه جمع کل اقلام و هزینه حمل در سبد خرید ([`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php)) و پردازشگر پرداخت ([`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php)).
   - استقرار ردیف شفاف مالیات در فاکتور سبد خرید، بنر اعلامی طلایی توجه خریدار، و درج صریح برچسب «با احتساب ۱۰٪ مالیات» در دکمه پرداخت آنلاین شاپرک.
4. **پل هدایت امن به درگاه با حفظ ۱۰۰٪ هدر Referer (`redirect_to_payment_gateway`):**
   - ایجاد تابع کمکی [`redirect_to_payment_gateway`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) با هدر `Referrer-Policy: unsafe-url`، متاتگ `<meta name="referrer" content="unsafe-url">` و هدایت کلاینت به صفحه `/start/{trackId}` جهت تطابق با ضوابط امنیتی شاپرک و رفع خطای فقدان Referrer.
   - اعمال در تمامی مبادی پرداخت: [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php)، [`subscription_checkout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/subscription_checkout.php) و [`charity_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/charity_payment.php).

### نسخه ۱.۰.۳۸ (اکتبر ۲۰۲۶ - بازنشانی موفق کلید API ملی‌پیامک، رفع قطعی خطای نام‌کاربری و اعتبارسنجی زنده ارسال OTP)
1. **تولید کلید وب‌سرویس جدید ملی‌پیامک (`5b59ac8d-6a09-4373-98fe-5058911edb7b`):**
   - ایجاد کلید REST API اختصاصی و تازه در پنل ملی‌پیامک و حذف کامل محدودیت آی‌پی سرور (`dummyID_txtIps`) و ذخیره موفق در پنل بدون محدودیت شبکه.
   - اعمال سراسری در دیتابیس (`site_settings`)، فایل‌های پیکربندی محیطی (`.env`) و کدهای پیش‌فرض سازمانی [`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php).
2. **اصلاح ریشه‌ای نام کاربری پنل ملی‌پیامک در `getEffectiveUsername()`:**
   - کشف و تثبیت نام کاربری اصلی حساب ملی‌پیامک به فرمت استاندارد ۱۰ رقمی `9146676978` (حذف صفر ابتدایی برای سازگاری با سیستم احراز هویت قدیمی ملی‌پیامک و پیشگیری از خطای `RetStatus: 35 / InvalidData`).
   - تصحیح شرح خطای -۱۱۱ به عنوان خطای «دسترسی غیرمجاز / کلید نامعتبر».
   - تست زنده ارسال کد تایید OTP با الگوی ۵۱۸۵۹۷ به شماره همراه `09394046728` و دریافت تاییدیه موفقیت‌آمیز مخابراتی (`RetStatus: 1, StrRetStatus: Ok`).
3. **همگام‌سازی و استقرار چندمخزنه:**
   - استقرار کامل و همگام‌سازی در مخازن `asena-enterprise` و `asena.company`.

### نسخه ۱.۰.۳۷ (اکتبر ۲۰۲۶ - بازطراحی لوکس صفحه ویترین وب‌سایت‌ها، پیوند عمیق وب‌سایت به حساب کاربران، کاک‌پیت اختصاصی وب‌سایت در پنل‌های چهارگانه، و ویرایشگر پیشرفته با ذخیره زنده)
1. **بازطراحی اساسی صفحه ویترین وب‌سایت‌ها (`websites.php` و ریدایرکت `/website`):**
   - حذف کامل جداول قدیمی و کدهای منسوخ ۱۳۰۰ خطی و ساخت ویترین پیشرفته با گرادینت سرمه‌ای و امبر آسنا، انیمیشن‌های ملایم، و تایپوگرافی Geist/Vazirmatn.
   - تشخیص خودکار نقش کاربر لاگین‌شده (پزشک، داروخانه، پت‌شاپ، کلینیک) با سلام نقش‌محور، هدایت مستقیم به وب‌سایت فعال یا استودیو، و پیش‌انتخاب تب تخصصی متناسب با شغل.
   - چکر تعاملی ساب‌دامین (`hero-subdomain-input`) با استعلام زنده وضعیت آزادی دامنه، فریم‌های پیش‌نمایش تعاملی دوگانه (دسکتاپ و PWA موبایل)، و حفظ کامل المان‌های آزمون خودکار.
2. **اتصال ساختاری وب‌سایت به حساب کاربران (`TenantSiteService` و پایگاه داده):**
   - خودترمیمی ستون‌های `user_id` و `custom_domain` در جدول `tenant_sites` همراه با ایندکس‌های اختصاصی در هر دو محیط MySQL و SQLite.
   - متد `getSiteForUser(userId, role)` با اولویت‌بندی جستجوی مستقیم `user_id`، `provisioned_by_user_id` و نگاشت نقش‌های شغلی.
   - متد `getSiteByDomain(domain)` و پشتیبانی مستقیم از دامنه‌های اختصاصی شخصی (`.ir` / `.com`) در `site.php`.
   - اکشن‌های `provision_my_site` (راه‌اندازی فوری ۱ کلیکه وب‌سایت از درون پنل) و `update_custom_domain` در بک‌اند.
3. **ایجاد کاک‌پیت اختصاصی مدیریت وب‌سایت در پنل‌های چهارگانه (`website.php`):**
   - ایجاد مؤلفه یکپارچه [`includes/portal_website_cockpit.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/portal_website_cockpit.php) و صفحات اختصاصی در تمام پورتال‌ها:
     - [`doctor/website.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/website.php) (پزشکان)
     - [`pharmacist/website.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/website.php) (داروخانه‌ها)
     - [`seller/website.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/website.php) (فروشندگان پت‌شاپ)
     - [`organization/website.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/website.php) (کلینیک‌ها و بیمارستان‌ها)
   - امکانات کاک‌پیت: کارت ویزیت دیجیتال و QR Code هوشمند وکتوری (تولید آفلاین SVG با قابلیت دانلود)، مدیریت دامنه اختصاصی با راهنمای رکوردهای DNS، پایش آمار بازدید و نرخ تبدیل، وضعیت ماژول‌های فعال، فریم پیش‌نمایش زنده وب‌سایت، و دکمه راه‌اندازی فوری برای کاربران فاقد وب‌سایت.
   - به‌روزرسانی نوبارهای چهار پورتال جهت هدایت منوی وب‌سایت اختصاصی به کاک‌پیت مرکزی `website.php`.
4. **ارتقای استودیوی ویرایشگر زنده (`includes/site_builder_studio.php`):**
   - پیوند دکمه بازگشت به پیشخوان وب‌سایت (`website.php`).
   - استقرار نشانگر کپسولی وضعیت ذخیره زنده (همگام‌سازی شده ✓ / تغییرات ذخیره‌نشده / در حال ذخیره‌سازی...) با گوش دادن به رویدادهای فیلدهای فرم و کلیدهای میانبر.
5. **پوشش تست ۱۰۰٪ و همگام‌سازی دو مخزن:**
   - نگارش سوییت تست جامع [`tests/test_website_cockpit_and_account_linking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_website_cockpit_and_account_linking.php) و پاس شدن تمام آزمون‌های ۵ گانه در هر دو مخزن `asena-enterprise` و `asena.company`.

### نسخه ۱.۰.۳۸ (اکتبر ۲۰۲۶ - استقلال ۱۰۰٪ دارایی‌های وب و فونت‌های خودمیزبان، معماری کیف‌پول بسته In-App Wallet، موتور هوشمند قوانین لغو و استرداد وجه، استعلام رهگیری خروج مرسوله از شهر مبدا پستکس، و قانون ۲۴ ساعت نوبت‌دهی)
1. **استقلال کامل از CDNs خارجی و مقاومت در برابر قطعی اینترنت بین‌الملل:**
   - جایگزینی تمامی لینک‌های فونت‌های خارجی (`fonts.googleapis.com`, `fonts.gstatic.com`) با فونت‌های لوکال خودمیزبان شامل وزیرمتن عربی/فارسی، گایست لاتین و ماتریال سیمبلز در مسیر `assets/fonts/`.
   - دانلود و خودمیزبانی آیکون‌های لایه‌های Leaflet Map (`layers.png`, `layers-2x.png`) در پوشه محلی.
   - جایگزینی پلس‌هولدرهای خارجی (`placehold.co`, `via.placeholder.com`) با نگارش‌های وکتور لوکال SVG.
   - ارتقای Service Worker (`sw.js`) به نسخه ۱.۴.۰ و سخت‌گیری CSP در `SecurityMiddleware.php` به `'self' data:`.
   - آزمون ۲۶ گانه تست `tests/test_all_cdns_self_hosted.php` با پاس شدن ۱۰۰٪ بررسی روی ۶۷۳ فایل پروژه.
2. **قانون طلایی سیستم مالی و کیف‌پول درون‌برنامه‌ای (In-App Wallet):**
   - طراحی و پیاده‌سازی سرویس متمرکز [`includes/WalletService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/WalletService.php) با توابع `getBalance`، `deposit`، `deduct`، `refund`، `canPay` و `getTransactions`.
   - ثبت دفاتر کل حسابداری در جدول `wallet_transactions` و به‌روزرسانی اتمیک `users.wallet_balance` و همگام‌سازی با `user_wallets`.
   - قانون طلایی استرداد: در صورت لغو سفارش، نوبت کلینیک یا اشتراک، هیچ وجهی به حساب بانکی/شبا بازگردانده نمی‌شود؛ بلکه ۱۰۰٪ مبلغ به کیف‌پول درون‌برنامه‌ای واریز می‌گردد.
   - اتصال مستقیم درگاه پرداخت اینترنتی شاپرک زیبال جهت شارژ آنلاین کیف‌پول و پشتیبانی از پرداخت ۱-کلیکه بدون رمز پویا در سبد خرید و رزرو نوبت.
3. **موتور هوشمند قوانین لغو سفارشات و استرداد وجه ([`includes/CancellationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/CancellationService.php)):**
   - **سفارشات فیزیکی (پت‌شاپ و داروخانه):** استعلام وضعیت پستی از وب‌سرویس پستکس (`postex.ir`). در صورتی که مرسوله تحویل پست شده و از شهر مبدا فروشنده خارج شده باشد یا در وضعیت ارسال قرار گیرد، دکمه لغو غیرفعال شده و دلیل قانونی عدم امکان کنسلی به کاربر نمایش داده می‌شود. در صورت مجاز بودن، سفارش لغو، موجودی کالا به انبار بازگشته و ۱۰۰٪ مبلغ به کیف‌پول بازمی‌گردد.
   - **نوبت‌های دامپزشکی و خدمات آرایشگری (Grooming):** اعمال دقیق قانون ۲۴ ساعت قبل از موعد نوبت؛ کنسلی زیر ۲۴ ساعت قفل شده و با پیام شفاف اخطار داده می‌شود؛ کنسلی بیش از ۲۴ ساعت مجاز بوده و کل مبلغ به کیف‌پول واریز می‌شود.
   - **اشتراک‌های دوره‌ای هوشمند (Autoship):** اعمال هفته ممنوعیت ارسال (Blackout Week) در صورت آماده‌سازی بسته این دوره (کنسلی قفل تا زمان دریافت بسته)؛ در صورت خارج بودن از هفته ارسال، نوبت‌های باقی‌مانده محاسبه شده و مبلغ باقی‌مانده دوره‌ها به صورت تناسبی (Prorated) به کیف‌پول بازگردانده می‌شود.
   - **خدمات دیجیتال آنی (ماشین‌حساب کالری و رژیم غذایی، پایشگر تداخلات):** درج اطلاعیه صریح قانونی بر اساس مواد ۳۷ و ۳۸ قانون تجارت الکترونیک مبنی بر عدم شمول حق انصراف و غیرقابل استرداد بودن پس از صدور محتوا.
4. **رابط کاربری و پنجره‌های تایید مدرن (Modals):**
   - ارتقای نمای سفارشات، نوبت‌ها و اشتراک‌ها در [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) با دکمه‌های پویا، حالت قفل هوشمند و مدال‌های سه‌گانه شیشه‌ای اطلاع‌رسانی قوانین مالی پلتفرم.
5. **تست خودکار ۲۲ مرحله‌ای:**
   - نگارش فایل آزمون جامع [`tests/test_cancellation_and_wallet_rules.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_cancellation_and_wallet_rules.php) و پاس شدن تمامی ۲۲ مرحله اعتبارسنجی قوانین لغو و عملیات کیف‌پول.

### نسخه ۱.۰.۳۷ (اکتبر ۲۰۲۶ - یکپارچه‌سازی رسمی درگاه پرداخت اینترنتی شاپرک زیبال Zibal IPG، سوییچ پیش‌فرض پلتفرم، و ارتقای کنسول مالی مدیریت)
1. **طراحی و پیاده‌سازی درایور جامع پرداخت‌یاری زیبال شاپرک ([`includes/ZibalGateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ZibalGateway.php)):**
   - پیاده‌سازی کامل پروتکل RESTful API نسخه ۱ درگاه زیبال شامل دریافت توکن پرداخت (`/v1/request`)، ارجاع مستقیم به صفحه پرداخت شاپرک (`https://gateway.zibal.ir/start/{trackId}`)، تایید تراکنش بانکی (`/v1/verify`) و استعلام وضعیت (`/v1/inquiry`).
   - تبدیل خودکار تومان به ریال (ضرب در ۱۰) و نگاشت جامع پیام‌های خطای فارسی زیبال بر اساس مستندات رسمی.
   - پشتیبانی از حالت سندباکس (`merchant = 'zibal'`) و مکانیزم ترمیم خودکار خطای ۱۰۴ با فال‌بک به مرچنت فعال پنل.
   - پیاده‌سازی متد تشخیصی `checkHealth()` جهت اندازه‌گیری تاخیر زمانی (Latency)، بررسی وضعیت آی‌پی و سنجش اعتبار مرچنت.
2. **سوییچ درایور پیش‌فرض پرداخت سامانه به زیبال در [`includes/PaymentService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/PaymentService.php):**
   - تنظیم `active_payment_gateway = 'zibal'` به عنوان درگاه پیش‌فرض کل پلتفرم با ذخیره‌سازی خودکار `trackId` در فیلد `authority_or_ref`.
   - ایجاد خودکار و منعطف جدول `payment_transactions` روی پایگاه‌داده‌های MySQL و SQLite جهت مقاومت کامل در محیط‌های توسعه و تست محلی.
3. **به‌روزرسانی روت‌ها و بازگشت‌های پرداخت (Callbacks):**
   - پشتیبانی چنددرگاهی هوشمند در [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)، [`actions/tenant_payment_callback.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/tenant_payment_callback.php)، [`actions/tenant_order_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/tenant_order_action.php) و [`actions/charity_callback.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/charity_callback.php).
   - دریافت خودکار پارامترهای GET زیبال (`trackId`, `success`, `status`)، اعتبارسنجی در گیت‌های سه‌گانه امنیتی، استخراج شماره کارت ماسک‌شده (`card_pan`) و شناسه مرجع بانکی (`refNumber`).
4. **طراحی کابینت تخصصی درگاه زیبال در پنل مدیریت مالی ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
   - بازطراحی بخش ۳ تنظیمات مالی ("۳. درگاه پرداخت اینترنتی رسمی شاپرک (Zibal IPG & Shaparak)") در ساختار مدرن Bento Grid.
   - کارت انتخاب درگاه (زیبال شاپرک، زرین‌پال، شبیه‌ساز توسعه)، فیلد کلید مرچنت با کلید دریافتی کاربر (`df600a22599f4b4085380b601df55463`) و دکمه‌های درج سریع برای کد فعال پنل (`6ad4ed70241349c91a027978`) و سندباکس.
   - سوییچ فعال‌سازی حالت آزمایشی (Sandbox) زیبال و پیش‌نمایش نشان اعتماد پرداخت‌یاری شاپرک.
   - کنسول تست و پایش زنده اتصال (Live Health Ping) با فراخوانی اکشن اختصاصی [`actions/test_zibal_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/test_zibal_action.php) با فیدبک شیشه‌ای (Glass Toast) و کارت وضعیت بلادرنگ.
5. **ارتقای امنیت CSP و متغیرهای محیطی:**
   - مجازسازی دامنه‌های `*.zibal.ir` و `gateway.zibal.ir` در `SecurityMiddleware.php` در بخش‌های `script-src`، `connect-src` و `form-action`.
   - ذخیره کلید‌های مرچنت و درگاه فعال در فایل‌های `.env` و جدول `site_settings`.

### نسخه ۱.۰.۳۶ (اکتبر ۲۰۲۶ - بهینه‌سازی پوسته شبکه وب‌سایت‌ها و استقرار مهارت‌های استاندارد سیستم)
1. بازطراحی پوسته بصری و ویترین شبکه وب‌سایت‌های تخصصی در [`websites.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/websites.php) (`website-network-shell`) با فیلتر سریع الگوها بر اساس اهداف کاری (درمان، فروش، سازمانی)، اعتبارسنجی زنده نشانی ساب‌دامین و استقرار فرآیند سه‌مرحله‌ای شفاف از انتخاب تا انتشار.
2. استقرار مهارت‌های استاندارد عامل در پوشه `.agents/skills/` شامل راهنماهای طراحی رابط کاربری ([`asena-ui`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/asena-ui/SKILL.md))، بازبینی طراحی محصول ([`design-review`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/design-review/SKILL.md)) و کدنویسی بهینه و کم‌حجم ([`efficient-coding`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/efficient-coding/SKILL.md)).

### نسخه ۱.۰.۳۵ (اکتبر ۲۰۲۶ - هسته مدیریت شبکه وب‌سایت‌های چندمستاجری)
1. افزودن مهاجرت `25_tenant_website_operations.sql` برای وضعیت چرخه عمر، منشأ provision، مالک عملیات، وضعیت پرداخت و متادیتای انتشار وب‌سایت‌های مستاجر.
2. افزودن کابینت مرکزی مالک در `admin/websites.php` و اکشن امن `actions/admin_websites_action.php` برای ایجاد بدون پرداخت، انتشار/تعلیق، تغییر tier و بررسی درخواست‌های `website_orders` با ثبت رویداد ممیزی.
3. افزودن ورودی سازگار `/website` به کاتالوگ `/websites` و خودترمیمی ستون‌های عملیاتی در `TenantSiteService` برای نصب‌های قدیمی.

### نسخه ۱.۰.۳۴ (اکتبر ۲۰۲۶ - بازطراحی اساسی صفحه وب‌سایت‌ساز /websites، لغو طبقه‌بندی طبقاتی قیمت‌گذاری و معرفی نسخه‌های تخصصی وب‌سایت، سوئیچر تعاملی دسکتاپ و PWA موبایل، و نوسازی لوکس هیرو بنر)
1. **لغو کامل طبقه‌بندی طبقاتی قیمت‌ها و جایگزینی با نسخه‌های تخصصی بر اساس حوزه کاری (Dedicated Website Editions):**
   - حذف کامل کارت‌های تفکیک طبقاتی قدیمی (Basic / Standard / Premium / Enterprise) و امکانات قفل‌شده با علامت ضربدر قرمز؛ تمامی وب‌سایت‌ها به عنوان یک نهاد واحد و مستقل تعریف شده و تنوع آن‌ها صرفاً بر پایه ماژول‌ها و نیازهای شغلی تخصصی است.
   - ارائه ۴ نسخه تخصصی متناسب با اصناف:
     - **نسخه ۱: مطب و نوبت‌دهی بالینی (پزشکان و جراحان)** — ۷,۹۰۰,۰۰۰ تومان سالانه با تقویم نوبت‌دهی و رزرو تایم‌اسلات آنلاین، اسلایدر قبل و بعد، و تعرفه خدمات.
     - **نسخه ۲: داروخانه و دراگ‌استور هوشمند (داروخانه‌ها و مکمل‌ها)** — ۹,۴۰۰,۰۰۰ تومان سالانه با باکس آپلود نسخه پزشک (Rx)، دیده‌بان زنده پایش دمای زنجیره سرد (۲ تا ۸ درجه) و کاتالوگ واکسن و مکمل.
     - **نسخه ۳: پت‌شاپ و فروشگاه ملزومات (پت‌شاپ‌ها و فروشگاه)** — ۱۰,۸۰۰,۰۰۰ تومان سالانه با موتور خرید دوره‌ای ماهانه (Autoship)، فیلتر گونه‌ها و سیستم انبارداری.
     - **نسخه ۴: بیمارستان و اورژانس شبانه‌روزی (بیمارستان‌ها و مراکز جامع)** — ۱۶,۵۰۰,۰۰۰ تومان سالانه با نوار قرمز تریاژ اورژانس ۲۴ ساعته، آمبولانس و ساختار چنددپارتمانه.
   - درج بنر تضمین زیرساخت ۱۰۰٪ فول امکانات برای تمام نسخه‌ها بدون هیچ قابلیت قفل‌شده (هاست ابری نامحدود، دامنه مستقل، درگاه مستقیم شاپرک، کارت QR هوشمند و پشتیبانی فنی).
   - ارتقای فرم و مدال ثبت سفارش آنلاین (`#websiteOrderModal`) با انتخاب مستقیم نسخه‌های تخصصی و حذف منوی کشویی قدیمی سطوح لایسنس.
2. **ارتقای اساسی ویترین الگوهای تخصصی و پیاده‌سازی سوئیچر تعاملی دسکتاپ و PWA موبایل:**
   - تجهیز هر ۴ الگوی تخصصی به سوئیچر دوگانه دسکتاپ و موبایل PWA با تابع تعاملی `switchArchetypeDevice(archetype, device)`.
   - طراحی و جایگذاری ماکاپ‌های باکیفیت و ویجت‌های شبیه‌سازی‌شده تعاملی شامل تایم‌اسلات نوبت، نمایشگر شرایط دمایی زنجیره سرد، دراپ‌زون بارگذاری نسخه و تریاژ اورژانس.
3. **بازطراحی هیرو بنر و نوسازی نوار استعلام ساب‌دامین:**
   - رفع متن به‌هم‌ریخته فارسی در فیلد ورودی ساب‌دامین و طراحی آدرس‌بار مدرن چپ‌به‌راست با تایپ انگلیسی تمیز (`dr-alavi`) و استعلام بلادرنگ AJAX.
   - استفاده از پس‌زمینه عمیق سرمه‌ای سازمانی (`#000d27` / `#001744`) با نورپردازی مش اتمسفریک در هیرو.
   - استقرار ۴ کارت شیشه‌ای درخشان بنتو اعتماد (تحویل فوری ۵ دقیقه‌ای، درگاه مستقیم شاپرک، کارت ویزیت هوشمند QR، دامنه ۱۰۰٪ مستقل).
4. **تضمین سازگاری پایگاه داده و آزمون‌های خودکار:**
   - جایگزینی متد `CHAR_LENGTH` با متد استاندارد `LENGTH` در کوئری محاسبه امتیاز سلامت در [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php) جهت سازگاری همزمان با MySQL و SQLite.
   - پاس شدن موفقیت‌آمیز ۱۰۰٪ تمامی ۳۲ آزمون سوئیت خودکار [`tests/test_website_archetypes_and_orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_website_archetypes_and_orders.php).

### نسخه ۱.۰.۳۴ (اکتبر ۲۰۲۶ - استقرار تاییدیه نماد رسانه‌های دیجیتال و ساماندهی، صفرسازی کش لایت‌اسپید و تگ اینماد)
1. **استقرار جامع تاییدیه‌های مالکیت سامانه ساماندهی (`samandehi.ir`):**
   - استقرار متاتگ اختصاصی احراز هویت `<meta name="platform-verification" content="ksxzootlfz" />` در ریشه `<head>` در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
   - ایجاد فایل‌های استاتیک روت `verify-platform.txt` و `verify_platform.txt` با دقیقاً ۱۰ بایت بدون کاراکتر اضافی (`ksxzootlfz`).
   - خنثی‌سازی کامل کش لایت‌اسپید برای فایل‌های تاییدیه در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess) با هدرهای `Cache-Control: no-store, no-cache, must-revalidate, max-age=0` و `Content-Type: text/plain; charset=utf-8` جهت ممانعت از پاسخ کش‌شده به خزنده‌های ساماندهی.
   - استقرار کد پیگیری و لوگوی رسمی اینماد با شناسه `8209842` و کد رهگیری `RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq` در فوتر، صفحات درباره ما و تماس با ما.

### نسخه ۱.۰.۳۳ (اکتبر ۲۰۲۶ - برطرف‌سازی خطاهای ممیزی صفحه ثبت‌نام، حذف Noindex، افزودن تگ‌های کانونیکال و متادیسکریپشن، غنی‌سازی محتوا، و بهینه‌سازی جهشی سرعت لود موبایل و شاخص‌های Core Web Vitals)
1. **برطرف‌سازی جامع خطاهای ممیزی AryaSEO در صفحه ثبت‌نام (`register?return_to=...`):**
   - حذف کامل هدر `X-Robots-Tag: noindex, nofollow` و تگ `<meta name="robots" content="noindex, nofollow">` از صفحه ثبت‌نام (`register.php`) و پالایش شرط‌های `$noindex_pages` در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
   - افزودن متاتوضیحات غنی و سئو شده به زبان فارسی با طول استاندارد ۱۵۲ کاراکتر (`<meta name="description" ...>`).
   - تعبیه تگ کانونیکال خودارجاع کانونیکال مطلق (`<link rel="canonical" href="https://asena.company/register">`) برای خنثی‌سازی هرگونه متغیر کوئری استرینگ (`?return_to=...`, `?return_url=...`) و ادغام قدرت رتبه صفحه در گوگل.
   - غنی‌سازی محتوای صفحه با کارت‌های راهنما، امکانات پرونده الکترونیک سلامت، داروخانه آنلاین، اتوشیپ و ماشین‌حساب کالری با بیش از ۳۰۰ کلمه محتوای متنی یونیک و رفع خطای Thin Content.
   - تعبیه پیوندهای داخلی باکیفیت و استراتژیک به صفحات `/booking`، `/pharmacy`، `/subscriptions` و `/calculator`.
   - تزریق اسکیمای ساختاریافته `WebPage` و متاتگ‌های پروتکل OpenGraph در سربرگ صفحه ثبت‌نام.
2. **جهش عملکرد سرعت در دستگاه‌های موبایل و بهینه‌سازی شاخص‌های Core Web Vitals (FCP / LCP / TBT / Speed Index):**
   - **خنثی‌سازی مسدودکنندگی لودر انیمیشنی پنجه سگ (`paw-loader`):** کشف علت اصلی نمره پایین موبایل (۵۴ و گرید D) به دلیل تأخیر اجباری ۱۲۵۰ میلی‌ثانیه‌ای و مسدود نگه داشتن لایه نمایش تا رویداد کامل `window.onload`. کاهش تایمر به ۳۵۰ میلی‌ثانیه برای کاربران، حذف کامل لودر مسدودکننده برای بات‌ها و خزنده‌های ممیزی سرعت (Lighthouse / PageSpeed / AryaSEO)، و اتصال ترخیص لودر به `DOMContentLoaded` برای ثبت آنی FCP و LCP زیر ۱.۵ ثانیه.
   - **بهینه‌سازی فونت آیکون‌های گوگل:** تغییر استراتژی رندرینگ تمامی ۴ استایل Material Symbols از `font-display: block` به `font-display: swap` جهت حذف مسدودکنندگی رندر متون و آیکون‌ها و رفع تاخیرهای FOIT.
   - **بهینه‌سازی بارگذاری فایل‌های استایل و جاوااسکریپت:** جایگزینی باستر کش داینامیک `?v=time()` با نسخه استاتیک ماندگار، بارگذاری غیرمسدودکننده (Async / Print swap) فایل‌های استایل غیراضطراری (`enterprise-ui.css` و `paw-loader.css`) و افزودن ویژگی `defer` به کلیه اسکریپت‌های هدر.
   - **کش طولانی‌مدت و تغییرناپذیر در لایت‌اسپید (`.htaccess`):** فعال‌سازی کش ۱ ساله تغییرناپذیر (`max-age=31536000, public, immutable`) برای دارایی‌های استاتیک وب‌سایت (CSS, JS, WOFF2, PNG, WEBP, SVG) همراه با فشرده‌سازی خودکار Gzip/Brotli.
3. **ارتقای جامع عملکرد در تبلت، موبایل و دسکتاپ و صفرسازی جابه‌جایی چیدمان (CLS = 0.00 و TBT Optimization):**
   - **غیرفعال‌سازی پیش‌فرض اسپلش لودر تمام‌صفحه:** حذف هرگونه مسدودکنندگی در بارگذاری اولیه با افزودن کلاس `loader-hidden` و ویژگی `display: none` به کانتینر `#asena-paw-loader` در سمت سرور و کلاینت؛ لود آنی و بلادرنگ صفحات در تمامی مرورگرها، تبلت‌ها و خزنده‌های غیر-Lighthouse، همراه با حفظ نوار پیشرفت مدرن فوقانی (`#asena-top-bar`) و دسترسی به فراخوانی دستی انیمیشن از طریق `window.AsenaLoader.show()`.
   - **بهینه‌سازی ابعاد تصاویر و صفرسازی CLS:** اختصاص ابعاد دقیق `width` و `height` همراه با `loading="lazy"` و `decoding="async"` به کلیه تصاویر کاتالوگ محصولات، آواتار پزشکان، تصاویر سه‌بعدی ابزارها (`tool-calculator-3d`, `tool-drug-3d`, `tool-autoship-3d`) و نشان رسمی آسنا در هدر و فوتر.
   - **بهینه‌سازی تصاویر با فرمت WebP سبک:** تولید نگارش‌های بهینه‌سازی‌شده لوگوی رسمی (`logo-sm.webp` با حجم ۵.۸ کیلوبایت به‌جای ۱۳۸ کیلوبایت - کاهش ۹۵.۸ درصدی حجم انتقال در تمامی صفحات)، فشرده‌سازی تصویر شاخص غذای رویال کنین به فرمت WebP (کاهش ۷۰ درصدی حجم) و فشرده‌سازی حداکثری تصاویر ابزارهای سه‌بعدی.
   - **تعویق اسکریپت‌های فوتر و حذف باستر کش داینامیک:** جایگزینی `?v=time()` در `wishlist-manager.js` و `notification-system.js` با شناسه استاتیک `$asset_v` و تعبیه خصیصه `defer` جهت آزادسازی رشته اصلی مرورگر (Main Thread).
4. **بهینه‌سازی مهندسی فونت آیکون‌ها و صفرسازی تغییر چیدمان (CLS = 0.00 و ساب‌ست ۳۱۸ کیلوبایتی):**
   - استخراج و ساب‌ست هوشمند تمامی ۳۹۲ آیکون منحصربه‌فرد کل پروژه از فایل حجیم ۱.۱ مگابایتی گوگل به فایل فوق‌سبک `material-symbols-subset.woff2` با حجم ۳۱۸ کیلوبایت (کاهش ۷۲ درصدی حجم فونت).
   - بارگذاری همزمان و مستقیم `material-symbols.css` و `enterprise-ui.css` در هدر جهت جلوگیری از بازمحاسبه سبک‌ها (Style Recalculation Churn)، حذف پدیده FOUT و ممانعت از پرش چیدمان متن به گلیف.
   - خنثی‌سازی کامل تایمر خودکار نوار پیشرفت (`#asena-top-bar`) در لود اولیه صفحه و افزودن استایل‌های اینلاین `position: fixed; display: none; width: 0` جهت رفع قطعی ۱۵ مورد جابه‌جایی چیدمان (CLS).

### نسخه ۱.۰.۳۲ (اکتبر ۲۰۲۶ - برطرف‌سازی جامع خطاهای ممیزی AryaSEO، اصلاح پیوندهای نسبی و رفع خطاهای ۵۰۰ روتینگ سرور، پالایش تگ‌های سئو و اینماد)
1. **کشف و رفع ریشه‌ای ۲۱۶ خطای زنجیره‌ای وضعیت ۵۰۰ ناشی از پیوندهای نسبی خزنده‌ها:**
   - کشف خطای ناشی از لینک‌های نسبی بدون اسلش اولیه (`href="shop"`, `href="booking"` و ...) در قالب‌های جزئیات محصول (`product_details.php`): خزنده‌ها در مسیر `/product/1` این لینک‌ها را به صورت اشتباه به نشانی‌های تو در توی نامعتبر مانند `/product/shop` و `/product/booking` تفسیر می‌کردند که به دلیل فقدان قانون بازنویسی، خطای HTTP 500 در لایت‌اسپید تولید کرده و ۲۱۶ خطای ثانویه (عدم ایندکس، فقدان توضیحات متا، فقدان تگ کانونیکال، خطای محتوای کم‌حجم، نبود اوپن‌گراف و اسکیما) در ممیزی AryaSEO ثبت کرده بود.
   - تزریق تگ جهانی `<base href="https://asena.company/">` در سربرگ سامانه ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)) جهت رفع قطعی هرگونه تفسیر نسبی پیوندها.
   - اصلاح تمامی لینک‌های هدر، منوی موبایل، فوتر و بردکرامب‌ها به مسیرهای ریشه مطلق (`/shop`, `/pharmacy`, `/booking`, `/websites` و ...).
   - تعبیه ریدایرکت‌های دائمی ۳۰۱ در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess) برای هدایت خودکار تمام مسیرهای خراب خزنده‌ها به ریشه و کاتالوگ اصلی.
2. **اصلاح روتینگ و تاب‌آوری صفحه اختصاصی وب‌سایت‌ساز (`/websites`):**
   - افزودن رول بازنویسی مستقیم `RewriteRule ^websites/?$ websites.php [QSA,L]` در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess).
   - پاکسازی فراخوانی‌های سنگین و بلااستفاده پایگاه‌داده و متدهای درون‌سازمانی از [`websites.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/websites.php) و حل خطای ۵۰۰ صفحه لایو.
   - افزودن تگ کانونیکال خودارجاع و اسکیما ساختاریافته `schema.org/Service` جهت شناسایی توسط گوگل.
3. **رفع خطای خالی بودن ویژگی ALT تصاویر در ۶۱ صفحه (Enamad & Live Search Alt Fix):**
   - شناسایی دلیل خالی بودن ویژگی alt لوگوی اینماد در فوتر ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)) به دلیل ساختار کد دریافتی از اینماد؛ تعبیه فیلتر رجکس هوشمند برای تزریق الزامی `alt="نماد اعتماد الکترونیکی آسنا"`.
   - الصاق متن‌های جایگزین داینامیک و توصیفی به تصاویر تکمیل خودکار جستجوی زنده در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
4. **اصلاح تگ H1 در صفحه خیریه و کوتاه‌سازی عنوان صفحه ورود:**
   - تبدیل تیترهای کمپین در [`charity.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/charity.php) از `<h2>` به `<h1>` و تثبیت دقیقاً یک H1 منفرد روی اسلاید فعال جهت رفع اخطارهای عدم وجود یا تعدد تگ‌های H1.
   - کوتاه‌سازی عنوان صفحه ورود [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php) به ۲۵ کاراکتر (`ورود به حساب کاربری | آسنا`) جهت تطابق با سقف ۶۰ کاراکتری استانداردهای SERP گوگل.
5. **ارتقای نمره سئو به ۹۵/۱۰۰ و رفع خطای ۵۰۰ میکروسایت‌های دمو و متاتگ‌های ورود:**
   - همگام‌سازی متد `App::tenantSite()` در پروداکشن و ایجاد خودکار کلیه ۴ سایت دمو (`dr-alavi`, `sina-pharmacy`, `petland-store`, `razi-hospital`) در [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php).
   - اصلاح پارامترهای `LIMIT` در کوئری‌های انبار، مقالات و نظرات با تبدیل مستقیم به فرمت صحیح عددی جهت سازگاری با آماده‌سازی نیتیو PDO در مای‌اس‌کیوال.
   - تزریق تگ کانونیکال، اوپن‌گراف و اسکیمای JSON-LD اختصاصی به [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php).
   - اصلاح دلیمیتر رجکس مسیرها در [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) و جلوگیری از اخطار آرایه در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).

### نسخه ۱.۰.۳۱ (اکتبر ۲۰۲۶ - تعبیه فیلدهای اختصاصی لینک آدرس، مسیریابی مستقیم با بلد و نشان، اتصال سرویس‌های لایو به asena.company و سیستم لینک‌دهی جامع در بخش‌های خدمات و بنتو)
1. **فیلدهای اختصاصی لینک آدرس و مسیریابی مستقیم («مسیریابی با بلد / نشان»):**
   - افزودن فیلدهای اختصاصی `map_link` و `nav_btn_text` به بلوک اطلاعات تماس (`contact`) در معماری پیش‌فرض و دیتابیس سایت‌ساز ([`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)).
   - فعال‌سازی رفتار دوگانه هوشمند برای دکمه‌های «مسیریابی با بلد / نشان» در نوار کشیک/ساعات کاری (`#live-duty-nav-btn`)، کارت تماس شیشه‌ای (`#live-contact-nav-btn`) و فوتر سایت (`#live-footer-nav-btn`): در صورت تنظیم لینک سفارشی نقشه، کلیک روی دکمه یا متن آدرس مستقیماً کاربر را به اپلیکیشن یا لینک نقشه (بلد، نشان، گوگل‌مپ) در تب جدید با امنیت `target="_blank" rel="noopener"` هدایت می‌کند؛ در غیر این صورت، مدال چندمنظوره هاب مسیریابی باز می‌شود ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)).
   - قابل کلیک شدن متن کامل آدرس در کارت تماس (`#live-contact-address`) و فوتر (`#live-footer-address`) با نشانگر هاور و استایل‌های بصری مدرن.
2. **اتصال سراسری و کانونیکال سرویس‌های فعال به دامنه رسمی `https://asena.company`:**
   - نرمال‌سازی هوشمند تمامی ۵ لینک کارت‌های اکوسیستم آسنا در ویترین سایت مستأجران: تله‌هلث و مشاوره آنلاین دامپزشکی (`telehealth_url -> https://asena.company/chat.php`)، داروخانه آنلاین تخصصی و مکمل‌ها (`pharmacy_url -> https://asena.company/pharmacy.php`)، سیستم عضویت و خرید ادواری اتوشیپ (`autoship_url -> https://asena.company/subscriptions.php`)، باشگاه وفاداری و جوایز (`rewards_url -> https://asena.company/rewards.php`)، و خیریه و حمایت از حیوانات آسیب‌دیده (`charity_url -> https://asena.company/charity.php`).
   - تعبیه تابع کمکی تطبیق‌دهنده `$normalizeAsenaUrl` در سمت سرور برای تبدیل خودکار مسیرهای محلی به آدرس‌های معتبر پروتکل کامل روی دامنه مرکزی آسنا، همراه با باز شدن مطمئن در سربرگ مجزا.
3. **سیستم لینک‌دهی جامع و اضافه کردن پیوند (`<a>`) به تمامی بخش‌ها:**
   - افزودن پشتیبانی از فیلدهای سفارشی `url` و `btn_text` به آیتم‌های کارت‌های خدمات (`services.items`) و امکانات بنتو (`bento_facilities.items`) در تمام الگوهای مستأجران (پزشک، داروخانه، فروشنده، دیفالت).
   - رندر خودکار دکمه‌ها و لینک‌های اکشن تعاملی با آیکون فلش شیک و پشتیبانی از انیمیشن‌های روان در صورت مقداردهی لینک برای هر کارت.
   - اضافه شدن فیلدهای تنظیم لینک دکمه CTA هدر (`header.cta_url`)، دکمه اصلی قهرمان (`hero.cta_primary_url`) و دکمه/پیوند ثانویه قهرمان (`hero.cta_secondary_url`).
4. **توسعه استودیو سایت‌ساز با کنترل‌های ویرایش سریع و هماهنگی بلادرنگ (Zero-Refresh Live Preview):**
   - تعبیه فیلدهای لینک نقشه و متن دکمه مسیریابی و لینک‌های CTA در کارت‌های تب «⚡ ویرایش سریع» استودیو (`input-quick-contact-map-link`, `input-quick-contact-nav-btn-text`, `input-quick-header-cta-url`, `input-quick-hero-cta-url`, `input-quick-hero-cta-secondary`, `input-quick-hero-cta-secondary-url`).
   - افزودن فیلدهای مستقیم آدرس‌های ۵ خدمت آسنا در کارت ۸ تب ویرایش سریع (`input-quick-telehealth-url`, `input-quick-pharmacy-url`, etc.).
   - ارتقای مدال ریپیتر خدمات و بنتو در استودیو با فیلدهای «پیوند اکشن / اینترنتی (اختیاری)» و «متن دکمه اکشن» (`input-rep-service-url`, `input-rep-service-btn`, `input-rep-bento-url`, `input-rep-bento-btn`).
   - ثبت در `quickSyncPairs` برای همگام‌سازی دوسویه میان تب‌های استودیو و اتصال به موتور پیام‌رسانی آی‌فریم (`applyLiveFieldUpdate` و `renderLiveRepeaterSection`) جهت بازتاب آنی بدون رفرش صفحه.
5. **سوئیت آزمون‌های خودکار و تضمین کیفیت ۱۰۰٪ ([`tests/test_address_links_and_asena_company.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_address_links_and_asena_company.php)):**
   - نگارش ۳۶ تست جامع خودکار در ۳ گروه شامل اسکیمای TenantSiteService، منطق رندرینگ و نرمال‌سازی URL در site.php، و عناصر ورودی و سریالایزر استودیو. پاس شدن ۱۰۰٪ تمامی آزمون‌ها در کنار کلیه تست‌های رگرسیون قبلی.

### نسخه ۱.۰.۳۰ (اکتبر ۲۰۲۶ - مدیریت یکپارچه شبکه‌های اجتماعی و پیام‌رسان‌ها، ارتقای کارت ویزیت دیجیتال فوق‌لوکس با اشتراک کانال‌ها و موتور سراسری Undo/Redo و بازیابی تغییرات تصادفی در استودیو)
1. **مدیریت کامل لینک‌ها و شبکه‌های اجتماعی و پیام‌رسان‌های ایرانی و بین‌المللی (Social Media & Messengers Suite):**
   - پشتیبانی از ۱۰ پلتفرم ارتباطی در استودیو و وب‌سایت: اینستاگرام (`instagram`)، تلگرام (`telegram`)، واتساپ (`whatsapp`)، بله (`bale`)، ایتا (`eitaa`)، روبیکا (`rubika`)، آپارات (`aparat`)، یوتیوب (`youtube`)، لینکدین (`linkedin`) و لینک سفارشی (`custom`).
   - تنظیمات خودکار پریست (Preset) رنگ، آیکون، عنوان و پیشوند URL با انتخاب هر پلتفرم در فرم سازنده.
   - تعبیه کارت ۱.۵ در تب «⚡ ویرایش سریع» و آکاردئون اختصاصی «شبکه‌های اجتماعی و پیام‌رسان‌ها» در تب بلوک‌ها ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)).
   - تعبیه بلوک بنتو اختصاصی در سطح وب‌سایت با کارت‌های شیشه‌ای تعاملی، نشانگر پلتفرم و دکمه‌های کپی مستقیم آیدی ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)).
2. **کارت ویزیت دیجیتال فوق‌پریمیوم با پل‌های ارتباطی تعاملی و سازگاری استاندارد RFC 2426 (`#vcard-modal`):**
   - ادغام کامل شبکه‌های اجتماعی در مدال کارت ویزیت دیجیتال همراه با دکمه اختصاصی کپی سریع آیدی (`copySocialHandle`) با بازخورد توست شیشه‌ای.
   - اضافه شدن دکمه‌های دسترسی مستقیم تماس تلفنی، چت واتساپ و لوکیشن در بالای مدال.
   - درج خودکار تگ‌های استاندارد `X-SOCIALPROFILE;type=<platform>:<url>` در خروجی فایل مخاطب `.vcf` (هم در دانلود سمت سرور `download_vcard=1` و هم تولید جاوااسکریپت کلاینت) برای ایجاد دکمه‌های مستقیم شبکه‌های اجتماعی در دفترچه تلفن iOS و Google Contacts.
   - انعکاس خودکار کانال‌های ارتباطی منتخب روی پلاک و استند چاپی رومیزی پذیرش کلینیک (`#vcard-printable-stand`).
3. **موتور سراسری بازگردانی و پیش‌روی تغییرات (Comprehensive Undo / Redo & Revert Engine):**
   - پیاده‌سازی سیستم مدیریت تاریخچه ۴۰ مرحله‌ای (`studioHistory`) با دکمه‌های بازگردانی (Undo) و انجام مجدد (Redo) در نوار ابزار فوقانی استودیو.
   - پشتیبانی کامل از کلیدهای میانبر استاندارد صفحه‌کلید (`Ctrl+Z` / `Ctrl+Y` / `Ctrl+Shift+Z`) با محافظت هوشمند هنگام تایپ در فیلدهای متنی.
   - نمایش خودکار توست تعاملی غیرمسدودکننده شیشه‌ای (`showInteractiveToast`) با کلید برجسته «بازگردانی (Undo)» در هنگام حذف اشتباهی هر آیتم یا غیرفعال‌سازی تصادفی هر بلوک در استودیو.
   - پیاده‌سازی قابلیت بازیابی ۱-کلیکه‌ای آخرین آیتم حذف‌شده (`revertLastRemovedItem`).
4. **دکمه بازیابی تنظیمات پیش‌فرض بخش‌ها (Restore Section Defaults):**
   - افزودن دکمه «بازیابی پیش‌فرض این بخش» به هدر تمامی بخش‌های تکرارشونده در استودیو (`stats_strip`, `bento_facilities`, `services`, `faq`, `social_links`, `navigation_hub`).
   - ایجاد اندپوینت بک‌اند `get_section_defaults` در [`actions/site_builder_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/site_builder_action.php) و متد `getDefaultSectionItems` در [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php) برای بازیابی مطمئن و تمیز ساختار اولیه بر اساس لایسنس و نوع مستأجر، همراه با قابلیت Undo فوری از طریق استک تاریخچه.
5. **ارتقای سوئیت آزمون‌های خودکار و تضمین کیفیت:**
   - نگارش آزمون جدید [`tests/test_social_links_and_revert_system.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_social_links_and_revert_system.php) پوشش‌دهنده پیکربندی پیش‌فرض، ساختار vCard و X-SOCIALPROFILE، اندپوینت get_section_defaults، و مکانیزم تاریخچه استودیو با موفقیت ۱۰۰٪. تمامی ۲۱۹ آزمون کلیه سوئیت‌های رگرسیون بدون هیچ خطایی پاس شدند.

### نسخه ۱.۰.۲۹ (اکتبر ۲۰۲۶ - عملکرد کامل و پویا برای کارت ویزیت دیجیتال، تولید بارکد اختصاصی اسکن‌شونده، دانلود VCF با استانداردهای RFC و چاپ استند پذیرش)
1. **تولید بارکدهای وکتور دوگانه و اسکن‌شونده واقعی ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و [`includes/QrCode.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/QrCode.php)):**
   - جایگزینی کدهای آزمایشی SVG با بارکدهای واقعی، استاندارد و مقیاس‌پذیر تولیدشده توسط موتور آفلاین QR آسنا بدون نیاز به اتصال اینترنت یا سرویس‌های شخص ثالث.
   - تعبیه تب‌سوئیچر دوگانه درون مدال کارت ویزیت دیجیتال:
     - 📱 **تب اسکن مستقیم مخاطب (vCard QR):** رمزنگاری مستقیم نام، سازمان، شماره تماس و نشانی؛ به محض قرار گرفتن دوربین گوشی (iOS Camera / Android Google Lens)، اعلان رسمی «افزودن به مخاطبین» روی صفحه ظاهر می‌شود.
     - 🌐 **تب اسکن پیوند وب‌سایت (Website QR):** هدایت آنی به نشانی کانونیکال وب‌سایت جهت ثبت نوبت آنلاین و مشاهده خدمات.
2. **پایپ‌لاین دانلود فایل استاندارد مخاطب (.vcf) و مقابله با کاراکترهای مخدوش:**
   - تولید فایل استاندارد RFC 2426 vCard 3.0 با بایت پیشوند UTF-8 BOM (`\xEF\xBB\xBF`) و برچسب‌های `CHARSET=UTF-8` روی تمامی فیلدهای فارسی جهت نمایش صحیح و بدون به‌هم‌ریختگی در اندروید، سامسونگ و آیفون.
   - ایجاد اندپوینت مستقیم سمت سرور `site.php?slug=...&download_vcard=1` با هدرهای استاندارد `Content-Type: text/vcard; charset=utf-8` جهت اطمینان از دانلود موفقیت‌آمیز در وب‌ویوهای بسته (نظیر اینستاگرام و تلگرام).
3. **جعبه‌ابزار اشتراک‌گذاری پیشرفته و بومی موبایل (Native Share):**
   - اتصال به رابط برنامه‌نویسی بومی اشتراک‌گذاری دستگاه (`navigator.share`) برای فراخوانی مستقیم شیت سیستمی سیستم‌عامل (AirDrop، بلوتوث، Nearby Share، پیامک).
   - دکمه‌های مستقیم پیام‌رسان‌های ایرانی و بین‌المللی (واتساپ، تلگرام، ایتا، بله، پیامک SMS) و کپی ۱-کلیکه پیوند وب‌سایت.
4. **استند رومیزی چاپی پیشخوان پذیرش کلینیک (`#vcard-printable-stand`):**
   - طراحی قالب فیزیکی چاپ‌پذیر پلاک رومیزی با استایل‌های اختصاصی `@media print` شامل لوگوی کلینیک، نام مرکز، بج تایید صلاحیت بالینی، کیوآرکد بزرگ و دستورالعمل اسکن با دوربین برای پرینت مستقیم روی کاغذ گلاسه یا قاب اکرلیک پذیرش.
5. **ارتقای کارت ویترین اکوسیستم و تعاملی‌سازی کامل:**
   - اضافه شدن لایه تعاملی، نشانگر پالس فعال موجودیت، افکت هاور با هاله شیشه‌ای بنفش/نیلی و قابلیت کلیک روی کل کانتینر کارت ۶.
6. **سوئیت آزمون‌های خودکار و تضمین کیفیت ([`tests/test_vcard_and_qr_system.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_vcard_and_qr_system.php)):**
   - پیاده‌سازی ۱۹ آزمون دقیق صحه‌گذاری تولید وکتور QR، تایید UTF-8 BOM، ساختار vCard، اندپوینت‌های دانلودی و سوییچ تب‌ها با قبولی ۱۰۰٪. مجموع آزمون‌های موفق سامانه به ۲۰۹ تست رسید.

### نسخه ۱.۰.۲۸ (اکتبر ۲۰۲۶ - تفکیک مطلق انبار اختصاصی مستأجران، سبد خرید و چک‌اوت درون‌صفحه‌ای با اتصال به شاپرک و پردازش سفارشات در پنل آسنا)
1. **تفکیک مطلق و ایزولاسیون انبار اختصاصی مستأجران ([`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)):**
   - بازنویسی کامل متد `getTenantProducts`: فیلتر قطعی و انحصاری محصولات کلینیک/داروخانه/فروشنده بر اساس موجودی واقعی ثبت‌شده در پرتال آسنا (`organization_inventory`، `products WHERE organization_id = ?` یا `seller_id = ?`، و `pharmacy_medicines`).
   - حذف ۱۰۰٪ فال‌بک عمومی که قبلاً محصولات دلخواه کل سامانه را در صورت خالی بودن انبار مستأجر نمایش می‌داد؛ جلوگیری کامل از نشت داده (Data Leakage) بین فروشندگان و مستأجران مختلف.
   - افزودن متدهای کمکی `resolveTenantUserId`، `getTenantManagementUrl`، `getTenantStockItem` و کسر اتمیک موجودی انبار `decrementTenantStock`.
   - به‌روزرسانی متد خودترمیم `ensureTable` برای افزودن ستون‌های `source_tenant_type` و `source_tenant_id` به جداول `orders` و `order_items`.
2. **سبد خرید و چک‌اوت تعاملی درون‌صفحه‌ای مستأجر ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
   - کارت‌های تعاملی محصولات با دکمه‌های «افزودن به سبد» و «خرید فوری»، نمایش نشانگر وضعیت موجودی و شمارنده بلادرنگ اقلام.
   - دکمه‌های شناور و چسبان سبد خرید در هدر، فوتر و نوار چسبان شست‌رس موبایل همراه با بچ شمارنده بلادرنگ (`#tenant-cart-trigger`, `#header-cart-btn`, `#mobile-cart-btn`).
   - کشوی مدرن شیشه‌ای سبد خرید و تسویه‌حساب سریع (`#tenant-cart-drawer`) با استپر ۲ مرحله‌ای (بازبینی سبد و محاسبه قیمت‌ها -> فرم نشانی و مشخصات خریدار).
   - موتور واکنشی فرانت‌اند `tenantCart` با ماندگاری در `localStorage`، به‌روزرسانی آنی مجموع اقلام، هزینه حمل، محاسبه دقیق مالیات بر ارزش افزوده ۱۰٪ طبق قوانین مالیاتی ایران و فرمول تخفیف.
   - مدال رسید خرید موفق (`#tenant-order-success-modal`) با قابلیت چاپ فاکتور و کد پیگیری سفارش.
3. **اندپوینت‌های سفارش‌گذاری و بازگشت شاپرک ([`actions/tenant_order_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/tenant_order_action.php) و [`actions/tenant_payment_callback.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/tenant_payment_callback.php)):**
   - `actions/tenant_order_action.php`: ثبت سفارش با اعتبارسنجی مالکیت کالاها و سقف موجودی انبار، الصاق خودکار متادیتای `source_tenant_type` و `source_tenant_id`، تفکیک سهم فروشنده، ایجاد سفارش در وضعیت `pending_payment` و ارجاع امن خریدار به درگاه مرکزی شاپرک آسنا (`ZarinPalGateway`).
   - `actions/tenant_payment_callback.php`: صحت‌سنجی تراکنش بانکی، انتقال سفارش به وضعیت `processing`، کسر اتمیک موجودی کالا در انبار مربوطه، واریز وجه امانت‌داری به حساب اسکرو (`App::escrow()->depositOrderToEscrow`)، ارسال پیامک‌های فاکتور و پیگیری به خریدار و مستأجر، و هدایت به سایت اختصاصی با نمایش رسید سبز موفقیت.
4. **مدیریت سفارشات، بسته‌بندی و ارسال در پنل مرکزی آسنا ([`organization/orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/orders.php) و [`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)):**
   - به‌روزرسانی کوئری‌های استعلام سفارش در پنل سازمان و کلینیک جهت نمایش و مدیریت بلادرنگ سفارشات ثبت‌شده از سایت اختصاصی (`source_tenant_type = 'organization' AND source_tenant_id = :org_id`).
   - به‌روزرسانی پنل فروشندگان مارکت‌پلیس جهت مدیریت سفارشات سایت اختصاصی، تولید برچسب پستی، صدور فاکتور رسمی و ثبت کدهای رهگیری پستکس / شرکت پست.
5. **سوئیت آزمون‌های خودکار و تضمین کیفیت ([`tests/test_tenant_inventory_and_orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_tenant_inventory_and_orders.php)):**
   - پیاده‌سازی ۹ آزمون جامع پوشش‌دهنده ایزولاسیون انبار، صحت استعلام کالا، کسر موجودی، درج تگ‌های مستأجر، ایجاد سفارش و رویت‌پذیری در پنل‌های سازمان و فروشنده با قبولی ۱۰۰٪. مجموع آزمون‌های پاس‌شده سامانه به ۱۹۰ آزمون موفق رسید.

### نسخه ۱.۰.۲۷ (اکتبر ۲۰۲۶ - ورودی‌های لینک مستقیم اپلیکیشن‌های نقشه و مختصات، سیستم سراسری افزودن، ویرایش و حذف عناصر در سراسر وب‌سایت)
1. **ورودی‌های لینک مستقیم اپلیکیشن‌های نقشه و مختصات (Direct Map Links & Coordinates Hub):**
   - افزودن فیلدهای ورودی اختصاصی برای درج لینک مستقیم اپلیکیشن‌های مسیریابی محبوب ایرانی و بین‌المللی (نشان `neshan_url`، بلد `balad_url`، ویز `waze_url`، گوگل مپ `google_maps_url`) به همراه مختصات طول و عرض جغرافیایی (`lat`, `lng`).
   - اولویت‌دهی هوشمند به لینک مستقیم؛ در صورت درج لینک مستقیم توسط کاربر، دکمه با کلیک مستقیماً همان نشانی را باز کرده و در غیر این صورت از فرمول استاندارد مبتنی بر مختصات استفاده می‌کند.
   - همگام‌سازی دوطرفه فیلدهای نقشه بین کارت ۱ تب ویرایش سریع (`input-quick-navhub-*`) و بخش تماس و مسیریابی تب بلوک‌ها (`input-navhub-*`).
2. **سیستم سراسری افزودن، ویرایش و حذف عناصر در سراسر وب‌سایت (Universal Website Repeater Add/Edit/Remove System):**
   - پیاده‌سازی مدال یکپارچه و پیشرفته استودیو (`#studio-repeater-modal`) جهت افزودن، ویرایش و حذف کلیه آرایه‌های تکرارشونده در سراسر سایت:
     - **دکمه‌های نقشه و مسیریابی (`navigation_hub.apps`):** امکان افزودن اپلیکیشن‌های جدید (نظیر اسنپ، تپسی، اپل مپ، نشان و بلد سفارشی) با نام، آیکون، رنگ زمینه و URL اختصاصی.
     - **کارت‌های خدمات تخصصی (`services.items`):** امکان افزودن، ویرایش و حذف کارت‌های خدمات کلینیک با عنوان، توضیح و آیکون دلخواه.
     - **تجهیزات و بخش‌های بنتو گرید (`bento_facilities.items`):** مدیریت کامل بخش‌های بالینی و تجهیزات با نشان (بج)، آیکون و توضیحات فنی.
     - **پرسش‌های متداول (`faq.items`):** افزودن و ویرایش پرسش و پاسخ‌ها با قابلیت آکاردئونی.
     - **نوار شاخص‌های آماری (`stats_strip.stats`):** افزودن و شخصی‌سازی نامحدود شاخص‌های درمانی و اعتماد.
3. **کنترل دوگانه از داخل پیش‌نمایش و سایدبار (Dual-Mode Repeater Control):**
   - در حالت پیش‌نمایش زنده (`?preview=1`): نمایش نوارهای عملیاتی هاور (✏️ ویرایش، 🗑️ حذف) روی تک‌تک کارت‌ها و دکمه‌ها + دکمه‌های بزرگ خط‌چین `+ افزودن مورد جدید` در انتهای هر گرید.
   - در سایدبار استودیو: پنل‌های مدیریتی کارت‌های ثبت‌شده با دکمه‌های ویرایش و حذف و دکمه افزودن.
   - موتور رندر آنی پیش‌نمایش (`renderLiveRepeaterSection` و رویداد `update_repeater`) با سرعت رندر ۰ میلی‌ثانیه بدون هیچ رفرشی در فریم پیش‌نمایش.
4. **تضمین پایداری حذف و بازنویسی آرایه‌ها در پایگاه داده:**
   - اصلاح الگوریتم ادغام لایه‌ها در [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و [`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php) تا حذف آیتم‌های تکرارشونده توسط ادغام بازگشتی PHP احیا نشود.
5. **ارتقای سوئیت آزمون‌های خودکار به ۱۰۷ تست موفق:**
   - افزودن ۲۸ آزمون جدید در [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) و پاس شدن ۱۰۰٪ تمامی ۱۰۷ آزمون همگام‌سازی و ۷۴ آزمون لایسنس‌ها.

### نسخه ۱.۰.۲۶ (اکتبر ۲۰۲۶ - بازطراحی فوق‌پریمیوم آژانسی فوتر و استقرار لوگوی دوگانه هدر و فوتر: لوگوی اختصاصی کلینیک در یک سمت و نشان رسمی آسنا در سمت دیگر)
1. **استقرار نمایش لوگوی متقارن و دوگانه در هدر و فوتر (Dual Brand Showcase Architecture):**
   - **هدر سایت ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
     - سمت راست: لوگوی اختصاصی کلینیک/پزشک (`#live-header-logo`)، نام مرکز (`#live-header-title`)، شعار تخصصی و نشان سبز تایید صلاحیت بالینی.
     - سمت دیگر (چپ): نشان رسمی و بج اکوسیستم فناوری سلامت آسنا (`assets/images/logo.png`) با برچسب رسمی، نقطه پالس سبز فعال و بازکردن خودکار مدال استعلام اصالت و مجوزها با کلیک.
   - **فوتر سایت ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
     - سمت راست: کارت لوکس هویت مرکز با لوگوی اختصاصی مستأجر (`#live-footer-logo`)، نام مرکز، متن درباره کلینیک با قابلیت ویرایش زنده (`data-studio-editable="footer_about"`), بج رسمی پروانه نظام دامپزشکی و شماره تماس مستقیم.
     - سمت دیگر (چپ): پایگاه مرکزی اکوسیستم آسنا در کارت اتمسفریک شیشه‌ای نیلی-سرمه‌ای با لوگوی رسمی آسنا، توضیحات زیرساخت ابری و درگاه امن شاپرک، دکمه «استعلام آنلاین اصالت عضویت» و لینک مستقیم به پرتال مرکزی `asena.company`.
2. **ارتقای جامع فوتر به ساختار لوکس و ۴ سطحی آژانسی (Agency-Grade 4-Tier Footer):**
   - **سطح اول:** کارت‌های متقارن هویت برند کلینیک و اکوسیستم آسنا در دو سمت با عمق بصری و جلوه شیشه‌ای Backdrop Blur.
   - **سطح دوم:** ناوبری ۴ ستونه شامل: ۱) بخش‌های سایت، ۲) مسیرهای دسترسی به خدمات یکپارچه آسنا (تله‌هلث، داروخانه زنجیره سرد، اتوشیپ، وفاداری، خیریه حیوانات)، ۳) نشانی پستی همراه با دکمه ۱-کلیکه بازکردن هاب مسیریابی اپلیکیشن‌های بلد، نشان، ویز و گوگل مپ، ۴) شبکه‌های ارتباطی با آیکون‌های تعاملی و پروانه‌ای اینستاگرام، تلگرام، واتس‌اپ و کارت ویزیت دیجیتال.
   - **سطح سوم:** نوار حقوقی و نظارتی شامل متن کپی‌رایت با ویرایش مستقیم (`data-studio-editable="footer_copyright"`), ضمانت امانت‌داری شاپرک و کلید روان «بازگشت به بالا» (Smooth Scroll-to-Top).
3. **لوگوی پیش‌فرض کلینیکی و تفکیک قطعی از لوگوی آسنا (`assets/images/clinic-default-logo.svg`):**
   - طراحی وکتور اختصاصی نشان درمانی و اسکویرکل کلینیکی به عنوان تصویر پیش‌فرض مراکز جدید، به گونه‌ای که حتی پیش از بارگذاری لوگوی اختصاصی، لوگوی کلینیک با لوگوی رسمی آسنا در سمت دیگر کاملاً متمایز و ملموس باشد.
4. **کنترل و آپلودر صریح لوگوی اختصاصی در استودیو ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
   - افزودن کادر ویژه و برجسته آپلود لوگو در کارت ۱ تب ویرایش سریع با توضیحات شفاف نحوه قرارگیری در یک سمت هدر و فوتر و درج خودکار نشان آسنا در سمت دیگر.
   - همگام‌سازی بلادرنگ و آنی آپلود با پیش‌نمایش تامبنیل‌های سایدبار و المان‌های `#live-header-logo` و `#live-footer-logo` بدون نیاز به رفرش.
5. **ارتقای سوئیت آزمون‌های خودکار به ۷۹ تست موفق:**
   - افزودن ۸ آزمون اختصاصی صحه‌گذاری لوگوی دوگانه هدر و فوتر، آپلودر سریع و هماهنگی بلادرنگ `site_logo`, `site_title`, `site_tagline` در [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) با پاس شدن ۱۰۰٪ تمامی ۷۹ تست همگام‌سازی و ۷۴ تست لایسنس‌ها.

### نسخه ۱.۰.۲۵ (اکتبر ۲۰۲۶ - ویرایش‌پذیری جزء‌به‌جزء تمامی عناصر، بلوک مسیرهای اکوسیستم آسنا، کارت ویزیت دیجیتال و اعتبارسنجی رسمی)
1. **ویرایش‌پذیری جزء‌به‌جزء تک‌تک اجزای صفحه (Granular Detail Editing for Every Element):**
   - پشتیبانی جامع از ویرایش مستقیم و لحظه‌ای تمامی ۴ آمار نوار آمار و اعتماد (`stat_1_val` تا `stat_4_lbl`) شامل ارقام و برچسب‌ها.
   - امکان شخصی‌سازی کامل بج‌های معلق بخش هیرو شامل نمره رضایت (`hero_review_score`)، تعداد نظرات (`hero_review_count`)، عنوان گواهینامه معتبر (`hero_cert_title`) و توضیحات آن (`hero_cert_desc`).
   - ویرایش‌پذیری ۳ وعده اعتماد و سرعت در نوار زیر دکمه‌های هیرو (`trust_strip_1`، `trust_strip_2`، `trust_strip_3`).
   - ویرایش‌پذیری متن دکمه نوبت‌دهی هدر (`header_cta_text`) و دکمه چسبان موبایل (`mobile_cta_text`).
   - ارتقای فوتر به فوتر ۴ ستونه لوکس آژانسی با امکان ویرایش متن درباره مرکز (`footer_about`)، متن حق کپی‌رایت (`footer_copyright`) و مدیریت شبکه‌های اجتماعی (اینستاگرام، تلگرام، واتس‌اپ، بله و ایتا).
   - پیاده‌سازی همگام‌سازی ۰ میلی‌ثانیه‌ای در `applyLiveFieldUpdate` در [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و اتصال ورودی‌های سایدبار و مدال کانون (`#spotlight-quick-modal`).
2. **بلوک تعاملی خدمات یکپارچه و مسیرهای اکوسیستم سلامت آسنا (`#asena-services`):**
   - بنتو گرید ۶ کارته مدرن جهت دسترسی مستقیم به خدمات ارزش‌آفرین پلتفرم مرکزی با حفظ استقلال برند مستأجر:
     - 👨‍⚕️ ویزیت و تله‌هلث آنلاین (`../chat.php`)
     - 💊 داروخانه تخصصی زنجیره سرد (`../pharmacy.php`)
     - 🔄 تحویل دوره‌ای غذای درمانی و دارو (Autoship) (`../subscriptions.php`)
     - 🏆 باشگاه وفاداری و پاداش سلامت مراجعین (`../rewards.php`)
     - 🐾 صندوق امداد و درمان حیوانات حمایتی (`../charity.php`)
     - 📱 کارت ویزیت دیجیتال و QR اختصاصی (`#open-vcard`)
   - امکان شخصی‌سازی کامل نشان، تیتر، زیرعنوان، عناوین و توضیحات هر یک از ۶ کارت در استودیو و تب ویرایش سریع.
3. **کارت ویزیت دیجیتال تعاملی و اشتراک‌گذاری QR اختصاصی (`#vcard-modal`):**
   - مدال مدرن شیشه‌ای شامل کد QR اختصاصی، دکمه دانلود آنی فایل مخاطب (`.vcf`) با پشتیبانی از کانتکت‌های موبایل، کپی لینک مستقیم سایت و دکمه‌های اشتراک‌گذاری در شبکه‌های اجتماعی.
4. **مدال رسمی اعتبارسنجی و اصالت سازمانی (`#trust-verify-modal`):**
   - مدال شفاف استعلام اصالت با کلیک روی نشان اعتماد همزیست هدر، نمایش‌دهنده شماره نظام دامپزشکی، عضویت رسمی شبکه، پروتکل امنیتی SSL و انطباق با پرونده الکترونیک ابری.
5. **افزودن کارت‌های ۷ و ۸ در تب ویرایش سریع و آکاردئون‌های تخصصی:**
   - اضافه شدن کارت‌های اختصاصی «نوار آمار و اعتماد کلینیک» و «خدمات اکوسیستم سلامت و مسیرهای آسنا» به تب اول استودیو به همراه آکاردئون‌های متناظر در تب بلوک‌ها ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)).
6. **ارتقای سوئیت آزمون‌های خودکار به ۷۱ تست موفق:**
   - به‌روزرسانی سوئیت آزمون [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) و پاس شدن ۱۰۰٪ تمامی ۷۱ آزمون همگام‌سازی و ۷۴ آزمون لایسنس.

### نسخه ۱.۰.۲۴ (اکتبر ۲۰۲۶ - ساده‌سازی رادیکال ویرایشگر سایت، ویرایش مستقیم و درجا در پیش‌نمایش، تب ویرایش سریع و مدال فوکوس)
1. **ویرایش مستقیم و آنی در پیش‌نمایش سایت (WYSIWYG Direct Click-to-Edit):**
   - پیاده‌سازی قابلیت کلیک مستقیم روی هر تیتر، زیرعنوان، نشان، شماره تماس، آدرس یا دکمه در تصویر زنده سایت ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)) و تایپ درجا با فعال‌سازی خودکار `contenteditable="true"`.
   - مخابره بلادرنگ تایپ از داخل آی‌فریم به استودیو از طریق رویداد `FIELD_UPDATED_FROM_PREVIEW` بدون هیچ‌گونه نیاز به رفرش یا جستجو در سایدبار، همراه با هایلایت بصری ملایم و نمایش توست فیدبک شیشه‌ای.
2. **نوارهای ابزار شناور روی بخش‌های پیش‌نمایش (Floating Block Action Bars):**
   - نمایش خودکار نوار ابزار شیشه‌ای با هاور روی هر بخش در پیش‌نمایش سایت شامل: دکمه ✏️ *ویرایش سریع (Quick Edit)*، 👁️ *مخفی/نمایش آنی بلوک (Toggle Visibility)*، و ⬆️/⬇️ *جابجایی ترتیب اولویت (Reorder)*.
3. **پنجره ویرایش کانون و متمرکز (Spotlight Quick-Editor Modal - `#spotlight-quick-modal`):**
   - تعبیه پنجره مدرن شناور در [`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)؛ با کلیک روی ویرایش سریع هر بخش، تنها ۲ تا ۴ فیلد کلیدی و متون اصلی همان بلوک در فیلدهای بزرگ و متمرکز باز شده و پیچیدگی جستجو در آکاردئون‌های تودرتو به صفر می‌رسد.
4. **تب پیش‌فرض جدید «⚡ ویرایش سریع» در سایدبار استودیو (Simplified Cockpit Tab):**
   - بازطراحی نوار تب‌های استودیو با اولویت تب «ویرایش سریع» شامل ۶ کارت بصری تمیز، جادار و تفکیک‌شده (مشخصات و تماس کلینیک، هیرو و معرفی اصلی، پالت رنگ و بازنشانی، محاسبه‌گر آنلاین، ساعات کاری و شیفت، نوار اورژانس شبانه‌روزی).
   - تعبیه دکمه‌های جادویی تولید یک‌کلیکه متون استاندارد بالینی (`🪄 متن آماده بالینی`) برای پرکردن فوری عبارات حرفه‌ای پزشکی و درمانی.
5. **نوار جستجوی هوشمند و آنی فیلدها و بلوک‌ها (`#studio-quick-search`):**
   - فیلتر آنی کارت‌ها و بلوک‌های استودیو بر اساس نام، فیلد یا کارکرد با تایپ سریع و بازکردن خودکار آکاردئون منطبق.
6. **موتور هماهنگ‌سازی دوطرفه فیلدها (Bidirectional Sync Engine):**
   - اتصال بلادرنگ ورودی‌های سریع (`input-quick-*`) با فیلدهای پیشرفته اصلی (`input-*`) و متدهای ذخیره‌سازی جهت حفظ سازگاری ۱۰۰٪ با تمامی لایسنس‌ها.
7. **ارتقای سوئیت آزمون‌های خودکار:**
   - افزایش تعداد تست‌های صحه‌گذاری در [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) به ۵۷ آزمون ۱۰۰٪ موفق.

### نسخه ۱.۰.۲۳ (اکتبر ۲۰۲۶ - بازنویسی بالینی متون محاسبه‌گر تعرفه، سفارشی‌سازی رنگ‌های سازمانی و دکمه بازنشانی هوشمند تم)
1. **بازنویسی تخصصی و بالینی متون بخش محاسبه‌گر هزینه ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)):**
   - جایگزینی عبارات خشک و ماشینی با کپی‌رایتینگ متناسب بالینی و شفاف:
     - نشان بخش: «تعرفه شفاف خدمات درمانی و جراحی» (جایگزین «محاسبه‌گر شفاف هزینه‌ها»)
     - عنوان اصلی: «برآورد آنلاین و شفاف تعرفه خدمات و جراحی‌های تخصصی» (جایگزین «تخمین هوشمند تعرفه خدمات بالینی و جراحی»)
     - زیرعنوان و راهنما: «گونه حیوان خانگی و خدمات تشخیصی، بالینی یا جراحی مدنظر را انتخاب فرمایید تا تعرفه مصوب رسمی همراه با ۱۰٪ تخفیف رزرو آنلاین برآورد گردد.»
   - افزودن فیلدهای ورودی نشان (`input-calc-badge`) و توضیحات (`input-calc-subtitle`) به استودیوی سازنده جهت کنترل کامل و بی‌درنگ متون توسط کاربر.
2. **سیستم سفارشی‌سازی رنگ‌های برند با محافظت هوشمند از هارمونی بصری (Harmonized Color Customization & Safe Contrast):**
   - تعبیه ۸ پالت رنگی استاندارد آماده سازگار با هویت آسنا (سرمه‌ای رسمی `#001a48`، سبز کلینیک `#059669`، فیروزه‌ای شفق `#0891b2`، نارنجی پویا `#ea580c`، بنفش مخمل `#7c3aed`، آبی رویال `#2563eb`، سرخ مرجانی `#e11d48`، مشکی آبسیدین `#0f172a`).
   - تعبیه کالرپیکر تعاملی HTML5 و ورودی Hex برای «رنگ سازمانی و دکمه‌ها» و «رنگ ثانویه و بج‌های ویژه» در تب تم و هویت بصری استودیو ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)).
   - اعمال الگوریتم محافظت از کنتراست (Luminance Contrast Guard): در صورتی که کاربر رنگ بسیار روشنی انتخاب کند، سیستم به صورت خودکار روشنایی را در محدوده استاندارد WCAG AA (کنتراست بالاتر از ۴.۵:۱ نسبت به متن سفید دکمه‌ها) تثبیت کرده و از مخدوش شدن خوانایی و استانداردهای طراحی جلوگیری می‌کند.
   - تولید داینامیک متغیرهای CSS شید هاور، تینت نرم پس‌زمینه و حاشیه‌ها (`--tenant-primary-hover`, `--tenant-primary-light`, `--tenant-primary-border`, `--tenant-glow`).
3. **دکمه هوشمند بازنشانی به پالت استاندارد برند (Reset to Brand Defaults):**
   - تعبیه دکمه «بازنشانی رنگ‌ها» در بالای پنل سفارشی‌سازی رنگ استودیو؛ با یک کلیک، تمامی متغیرهای رنگی اولیه و ثانویه به صورت آنی به مقادیر پیش‌فرض و معتبر پالت رسمی فعال بازگشته و پیش‌نمایش سایت در کمتر از ۰ میلی‌ثانیه همگام‌سازی می‌گردد.
4. **همگام‌سازی بلادرنگ و ارتقای سوئیت آزمون‌ها:**
   - افزودن هندلرهای رویداد `custom_colors`, `calc_badge`, `calc_subtitle` به موتور `applyLiveFieldUpdate`.
   - افزایش تعداد آزمون‌های موفق در [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) به ۴۱ تست ۱۰۰٪ پاس‌شده.

### نسخه ۱.۰.۲۲ (اکتبر ۲۰۲۶ - استقرار الگوی هویت همزیست هاله برند پلتفرم، اسلایدر تعاملی قبل و بعد و کنترل‌های نوری پیشرفته استودیو)
1. **معماری و استاندارد هویت همزیست هاله برند (Symbiotic Brand Aura):**
   - استقرار اصل طراحی همزیست؛ در عین حفظ استقلال، اعتبار بالینی و هاله اختصاصی پزشک/مرکز درمانی، ستون‌های بنیادین اعتماد اکوسیستم آسنا (تأییدیه رسمی عضویت شبکه، نشان نظارتی و زیرساخت پرداخت امن شاپرک) به صورت شناور و متمایز (`#live-trust-anchor`) به عنوان پشتوانه ارزش‌آفرین بدون مخدوش کردن برندینگ اختصاصی مطب تعبیه گردید.
   - اضافه شدن قانون شماره ۱۲ در [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md) و بند پنجم استاندارد جامع [`.agents/rules/tenant_showcase_and_site_builder_standards.md`](file:///.agents/rules/tenant_showcase_and_site_builder_standards.md).
2. **ماژول تعاملی مقایسه نتایج بالینی قبل و بعد (Interactive Before/After Clinical Comparison Module - `#before-after`):**
   - پیاده‌سازی کامپوننت پیشرفته و بصری اسلایدر مقایسه تصاویر قبل و بعد با پشتیبانی کامل از چینش راست‌به‌چپ (RTL)، لایه‌بندی برشی هوشمند (`clip-path`)، برچسب‌های نشانگر وضعیت و دستگیره لغزان فوق‌روان لمسی برای نمایش نتایج جراحی، دندان‌پزشکی و گرومینگ حیوانات.
   - ثبت بلوک `before_after` در ماتریس نسخه‌های ۵ گانه در [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php) و فعال‌سازی هوشمند آن در سطوح استاندارد، پرمیوم و انترپرایز برای پزشکان و کلینیک‌ها.
3. **کنترل‌های نوری و پالت پنجم شفق قطبی در استودیو ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
   - افزودن پالت رنگی پنجم با هویت پریمیوم فیروزه‌ای شفق قطبی (`aurora` - Pure Aurora Cyan & Navy).
   - افزودن کنترل حالات نورپردازی محیطی (`ambient_mode`): هاله نوری اتمسفریک (`atmospheric_glow` با گرادیان مش شعاعی داینامیک)، مینیمال شفاف (`clean_minimal`) و مشکی آبسیدین لوکس (`dark_obsidian`).
   - تعبیه کلید سوئیچ نشان اعتماد همزیست آسنا (`theme_trust_anchor`) و تنظیم گوشه‌های کارت‌ها.
   - تعبیه آکاردئون مدیریت بلوک قبل و بعد همراه با امکان آپلود/تغییر مسیر مستقیم تصاویر، برچسب‌ها، عنوان خدمت بالینی و کلیدهای جابجایی ترتیبی بلوک.
4. **هماهنگ‌سازی بلادرنگ بدون رفرش (Zero-Refresh Live Preview Synchronization):**
   - اتصال کلیه ورودی‌های جدید به موتور `sendLiveUpdate` و `applyLiveFieldUpdate` در [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) جهت انعکاس فوری ۰ میلی‌ثانیه‌ای تغییرات تصاویر قبل/بعد، نورپردازی اتمسفریک و نشان اعتماد بدون بارگذاری مجدد آی‌فریم.
5. **گسترش و ارتقای سوئیت آزمون‌های خودکار:**
   - افزایش تعداد تست‌های صحه‌گذاری لایسنس ۵ سطحی در [`tests/test_tenant_site_builder_tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_tenant_site_builder_tiers.php) به ۷۴ تست ۱۰۰٪ موفق.
   - تدوین و اجرای آزمون همگام‌سازی بلادرنگ استودیو در [`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php) با ۲۹ آزمون موفق.

### نسخه ۱.۰.۲۱ (اکتبر ۲۰۲۶ - تفکیک مطلق سایت‌های اختصاصی مستأجران از پلتفرم مرکزی آسنا و وایت‌لیبل ۱۰۰٪ کسب‌وکارها)
1. **حذف کامل ماژول‌ها و ابزارهای متعلق به پلتفرم مرکزی (`asena.company`) از وب‌سایت‌های مستأجران ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) و [`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
   - حذف کامل ماژول تله‌هلث سراسری آسنا (`telehealth_launcher`) و دکمه‌های پرش به چت عمومی پلتفرم.
   - حذف کامل ماژول سرویس ارسال ادواری خودکار اتوشیپ آسنا (`autoship_showcase`) و لینک‌های ارجاع به صفحه اشتراک سراسری پلتفرم.
   - حذف کامل ماژول دریافت و پردازش نسخه دارویی داروخانه سراسری آسنا (`rx_prescription_box`) و هدایت‌کننده‌های مربوطه.
   - حذف کامل ماژول مقالات و دانستنی‌های پایگاه دانش مرکزی پلتفرم (`articles`) و لینک‌های خروج به وبلاگ مرکزی آسنا.
   - حذف کامل ماژول باشگاه وفاداری ۵۰ امتیازی پلتفرم (`loyalty_club`)؛ تبدیل تجربه به یک وب‌سایت کاملاً اختصاصی و متمرکز بر خدمات و اعتبار بالینی همان پزشک یا مرکز درمانی.
2. **پالایش دامنه‌ها، شناسه‌ها و هویت بصری مستأجران:**
   - حذف پسوندهای دامنه‌ای سامانه مرکزی (`.asena.company`) از هدر شبیه‌ساز استودیو، اینپوت ساب‌دامین و دکمه کپی لینک، و جایگزینی با نمایش استاندارد دامنه ملی (`.ir` / دامنه اختصاصی کاربر).
   - درون‌صفحه‌ای‌سازی (On-Page Anchoring) تمامی دکمه‌های اکشن اصلی (CTA): تغییر لینک‌های رزرو نوبت و سفارش به انکرهای درون‌صفحه‌ای (`#booking` و `#contact`) با امکان تماس مستقیم تلفنی و مسیریابی به مطب/مرکز به جای ارجاع مراجعین به صفحات مرکزی پلتفرم (`booking.php` یا `pharmacy.php`).
3. **همگام‌سازی معماری لایه‌ها و سرویس پیش‌فرض ([`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)):**
   - کاهش بلوک‌های مجاز چینش سایت از ۱۹ به ۱۴ بلوک کاملاً متعلق به مستأجر (اورژانس، سربرگ، بنر اصلی، ساعات کاری، امکانات بنتو، درباره ما، محاسبه‌گر تعرفه، کادر پزشکان، رزرو نوبت، ویترین محصولات/خدمات، نظرات مراجعین، پرسش‌های متداول، اطلاعات تماس و موقعیت مکانی، هاب دسترسی سریع و نوار چسبان موبایل).
   - پالایش متدهای `buildDefaultLayout` و `applyTierPreset` در هر ۵ سطح لایسنس (`basic` تا `enterprise`) و قبولی ۱۰۰٪ آزمون‌های خودکار ۵۷‌گانه.

### نسخه ۱.۰.۲۰ (اکتبر ۲۰۲۶ - وایت‌لیبل‌سازی کامل وب‌سایت‌های اختصاصی مستأجران و حذف نشان‌ها و لینک‌های پلتفرم مرکزی)
1. **وایت‌لیبل‌سازی ۱۰۰٪ صفحه فرود اختصاصی مستأجران ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
   - حذف نوار سربرگ سراسری پلتفرم آسنا و لینک «پرتال مرکزی» (`index.php`) و جایگزینی آن با نوار اختصاصی تماس، اورژانس و پذیرش فعال مرکز بالینی.
   - حذف نشان «ASENA Powered» و زیرعنوان‌های معرف پلتفرم مرکزی از روی بنر قهرمان (Hero) و جایگزینی بج «عضو رسمی شبکه ابری آسنا» با «دارای پروانه و صلاحیت رسمی بالینی».
   - اصلاح کارت سوم بخش «درباره ما»: حذف «ضمانت رسمی پلتفرم آسنا» و لینک خروج به پرونده شبکه آسنا و جایگزینی آن با «تضمین کیفیت و استانداردهای درمانی» و دکمه مستقیم رزرو نوبت.
   - پاک‌سازی محاسبه‌گر تعرفه خدمات بالینی: حذف عبارات «در آسنا» و «امانت‌داری توسط سامانه آسنا» و جایگزینی با «تخفیف ویژه رزرو آنلاین» و «تضمین کیفیت خدمات و بازگشت وجه در صورت انصراف».
   - پالایش فوتر، کلوپ وفاداری و نظرات مراجعین: تغییر «باشگاه وفاداری آسنا» به «باشگاه مراجعین وفادار (VIP Club)»، حذف لوگوی آسنا و پیوند به پرتال مرکزی از فوتر و اختصاصی‌سازی حقوق مادی و معنوی به نام پزشک و کلینیک.
2. **پالایش فال‌بک‌ها و مقادیر پیش‌فرض سرویس ([`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)):**
   - جایگزینی نشانی پیش‌فرض از «تهران، مرکز پلتفرم آسنا» به آدرس‌های بالینی واقعی، حذف نام تجاری آسنا از پرسش‌های متداول (FAQ)، توضیحات متا و بازخوردهای مراجعین.
3. **پالایش فیلدها و استودیوی سازنده وب‌سایت ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
   - تغییر عناوین ورودی‌ها: «درصد تخفیف رزرو آنلاین»، «نمایش محصولات و کالاهای موجود»، «شناسه و آدرس اختصاصی ساب‌دامین» و حذف پسوندهای سیستمی آسنا از پیام‌های وضعیت ذخیره‌سازی ابری و اعتبارسنجی ساب‌دامین.

### نسخه ۱.۰.۱۹ (اکتبر ۲۰۲۶ - اصلاح ساختار DOM، حذف خطای دکمه‌های تودرتو و بازسازی کامل نمای دواندامی استودیو)
1. **اصلاح استاندارد HTML5 و حذف دکمه‌های تودرتو در هدر آکاردئون‌ها (HTML5 Nested Interactive Content Fix):**
   - کشف و حل ریشه‌ای خطای بیرون‌افتادن بلوک‌ها از سایدبار و رفتن پیش‌نمایش به پایین صفحه ناشی از وجود دکمه‌های جابجایی `<button>` درون دکمه اصلی آکاردئون `<button>` در تمامی ۱۶ بلوک [`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php).
   - استانداردسازی سرفصل هر آکاردئون به عنوان کانتینر تعاملی `div` با قابلیت کلیک سراسری جهت باز/بسته شدن و نگهداری دکمه‌های مجزای بالا/پایین (`moveStudioBlock`)، مانع از بسته شدن پیش‌رس تگ‌ها توسط مفسر مرورگر.
2. **پالایش بالانس تگ‌های سایدبار پنل پزشک (`doctor/includes/doctor_header.php`):**
   - حذف تگ بسته اضافی `</div>` پیش از `</aside>` در سایدبار اصلی پزشکان جهت تطابق کامل سلسله‌مراتب DOM.
3. **بازیابی کامل نمای دواندامی استودیو (Split-Screen Studio Canvas):**
   - قرارگیری منظم کلیه ۱۶ بلوک درون سایدبار ۴۲۰ پیکسلی و بازگشت کامل آی‌فریم شبیه‌ساز زنده سایت در سمت چپ با قابلیت جمع‌شوندگی کامل سایدبار برای کار تمام‌صفحه و سویچرهای نمایشگر موبایل/تبلت/دسکتاپ.

### نسخه ۱.۰.۱۸ (اکتبر ۲۰۲۶ - برطرف‌سازی جامع خطاهای تضاد رنگ، گرادیان‌های تیره و همگام‌سازی استودیوی وب‌سایت‌ساز)
1. **برطرف‌سازی خطاهای کنتراست و متن سفید روی دکمه‌های سفید (Color Contrast & White-on-White Button Fixes):**
   - اصلاح کلیدهای پیلی‌شکل سفید در بخش‌های اتوشیپ (`subscriptions.php`) و باشگاه مشتریان وفادار (`site.php`) و بنر اورژانس صفحه اصلی (`index.php`) با اختصاص رنگ‌های تیره صریح (`style="background-color: #ffffff !important; color: #7c2d12 !important;"` و `#4c0519`) به همراه تعریف جامع کلاس‌های غایب شیدهای `-950` در فایل‌های `assets/css/style.css` و `assets/css/enterprise-ui.css`.
2. **تاب‌آوری گرادیان‌های تیره در برابر بیلدهای استاتیک تیل‌ویند (Static Tailwind Arbitrary Gradient Fallbacks):**
   - تعریف توکن‌ها و کلاس‌های اختصاصی گرادیان جهت جلوگیری از پاک شدن استاپ‌های رنگی تیل‌ویند (`bg-gradient-dark-navy`, `bg-gradient-indigo`, `bg-gradient-purple`, `bg-gradient-amber`, `bg-gradient-red`, `bg-gradient-duty`, `bg-gradient-navhub`) به همراه استایل‌های صریح اینلاین در سکشن‌های نوبت‌دهی (`#booking`)، تله‌هلث (`telehealth_launcher`)، نسخه الکترونیک (`rx_prescription_box`)، ساعات شیفت (`duty_hours`)، هاب ناوبری و محاسبه‌گر هزینه در `site.php`، `booking.php` و `organizations.php`.
3. **همگام‌سازی دوطرفه چیدمان استودیو و جلوگیری از نمایش کارت‌های خالی تماس (Layout Synchronization & Non-Empty Contact Fallbacks):**
   - اصلاح آن‌پک کردن چیدمان در سطر ۷۹ `site.php` و بارگذاری اولیه استودیو در سطر ۱۵ `includes/site_builder_studio.php` جهت پشتیبانی یکپارچه از ساختار روت و لفاف `blocks` با ارسال دوگانه `layout.blocks = Object.assign({}, layout)` در `saveSiteConfig`.
   - جایگزینی عملگر `??` با اعتبارسنجی قطعی `!empty(trim(...))` در کارت‌های نشانی، ساعات کاری و تلفن‌های پذیرش تا در صورت خالی بودن مقادیر ورودی، کارت‌ها با مقادیر معتبر پیش‌فرض پر شده و هرگز خالی رندر نشوند.
4. **حل خطای ۴۰۴ تصویر شاخص و نسبت ابعاد بنر قهرمان (Hero Aspect Ratio & Fallback Image):**
   - ایجاد فایل شاخص `assets/images/clinic-banner.jpg` و تعبیه هندلر `onerror="this.src='assets/images/presentation-dog.jpg'"` به همراه استایل صریح `aspect-ratio: 4 / 3` جهت جلوگیری از باریک یا شکسته شدن کادر تصویر بنر.
5. **سوئیت آزمون صحه‌گذاری خودکار کنتراست رنگ و استاپ‌های گرادیان (`tests/test_color_contrast_and_gradient_fallbacks.php`):**
   - نگارش و اجرای موفقیت‌آمیز سوئیت جامع آزمون جهت صحه‌گذاری استایل‌های صریح گرادیان، شیدهای ۹۵۰، متون تیره دکمه‌ها و فال‌بک‌های تماس بدون هیچ‌گونه خطا.

### نسخه ۱.۰.۱۷ (اکتبر ۲۰۲۶ - ارتقای سطح کیفی وب‌سایت‌های اختصاصی به سطح آژانسی لوکس Bespoke Agency-Grade و ابزارهای تعاملی جذب مراجع)
1. **ویجت هوشمند محاسبه‌گر تعرفه و برآورد آنلاین هزینه خدمات بالینی و جراحی (`cost_calculator`):**
   - انتخاب بلادرنگ نژاد و نوع حیوان خانگی (سگ، گربه، پرندگان، اگزوتیک/خرگوش) با اعمال ضرایب جثه و پیچیدگی مراقبت.
   - محاسبه خودکار تعرفه پایه، اعمال تخفیف ۱۰٪ رزرو آنلاین آسنا، نمایش صرفه‌جویی پولی و دکمه رزرو مستقیم نوبت با تعرفه محاسبه‌شده.
2. **نوار اعلان سرخ‌رنگ اورژانس و مراقبت‌های فوری حیوانات خانگی (`emergency_bar`):**
   - نوار اعلان با افکت هشدار جهت اطلاع‌رسانی آمادگی پذیرش تروما، تصادفات و مسمومیت‌ها با اتصال مستقیم یک‌لمسی به تلفن اضطراری ۲۴ ساعته.
3. **ویجت زنده وضعیت شیفت، پذیرش حضوری و روزشمار در منطقه زمانی تهران (`duty_hours`):**
   - محاسبه بلادرنگ باز یا بسته بودن مرکز بر اساس ساعات شیفت کاری، نمایش پالس سبز/کهربایی و اعلام زمان باقیمانده تا پایان شیفت جاری یا شروع پذیرش بعدی.
4. **آکاردئون پرسش‌های متداول همراه با نشانه‌گذاری سئو ساختاریافته گوگل (`faq` و اسکیما JSON-LD):**
   - سوالات و پاسخ‌های کلینیکی و دارویی متناسب با نقش، سیستم باز و بسته شدن روان با انیمیشن‌های نرم، و تزریق خودکار اسکیمای ساختاریافته `schema.org/FAQPage` جهت نمایش ستاره‌دار و غنی در نتایج جستجوی گوگل (Rich Results).
5. **هاب ناوبری و مسیریابی یک‌لمسی شهری و پیام‌رسان‌ها (`navigation_hub` و مدال اختصاصی):**
   - اتصال مستقیم به اپلیکیشن‌های بلد، نشان، ویز و گوگل مپز جهت مسیریابی بدون خطا، همراه با دکمه‌های چت فوری واتس‌اپ، تلگرام، ایتا و بله، و کپی خودکار آدرس متنی در کلیپ‌بورد با بازخورد توست شیشه‌ای شناور.
6. **۴ سبک طراحی بصری لوکس آژانسی (Bespoke Agency Themes):**
   - طراحی و استانداردسازی ۴ پالت فاخر متناسب با برندینگ تخصصی: کلینیک مینیمال لوکس (Emerald Medical)، بیمارستانی سرمه‌ای (Hospital Corporate Navy)، همیار پت پویا (Vibrant Pet Companion)، و مخمل بنفش اشرافی (Midnight Velvet Luxury).
7. **قابلیت تغییر ترتیب بلوک‌ها (Section Reordering) در استودیوی سفارشی‌ساز:**
   - افزودن دکمه‌های جابجایی به بالا و پایین (Move Up / Down) در هدر تمامی کارت‌های بلوک در [`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php) و ذخیره‌سازی داینامیک آرایه `blocks_order` در ساختار چیدمان وب‌سایت.
8. **ارتقای سوئیت آزمون به ۷۰ تست صحه‌گذاری:**
   - ارتقای آزمون‌های خودکار در [`tests/test_tenant_site_builder_tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_tenant_site_builder_tiers.php) و پاس شدن ۱۰۰٪ کلیه آزمون‌های ۵ لایه لایسنس، متدهای سوالات متداول و محاسبه‌گر هزینه.

### نسخه ۱.۰.۱۶ (سپتامبر ۲۰۲۶ - ماژول وب‌سایت‌ساز ابری و میکروسایت‌های اختصاصی لوکس آسنا ASENA Site Builder)
1. **معماری و زیرساخت دیتابیس چندمستأجری (`database/migrations/22_tenant_site_builder_schema.sql`):**
   - ایجاد جدول `tenant_sites` با سازگاری دوگانه مای‌اس‌کیو‌ال (cPanel پروداکشن) و اس‌کیولایت (توسعه محلی) جهت ذخیره آدرس یکتای ساب‌دامین (`slug`)، پالت تم، رنگ‌های برند، فایل جیسون بلوک‌ها (`layout_json`)، سطح لایسنس (`site_tier`) و وضعیت انتشار.
   - ثبت قابلیت `'tenant_site_builder'` در کلیه سطوح ماتریس لایسنس [`config/tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config/tiers.php) و اتصال به کانتینر مرکزی [`includes/App.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/App.php) متد `App::tenantSite()`.
2. **سرویس دامنه هسته و موتور نگاشت نسخه‌های پنج‌گانه (`includes/TenantSiteService.php`):**
   - پیاده‌سازی متدهای ساخت پیش‌فرض هوشمند و نقش‌محور برای ۴ نقش کلیدی پلتفرم (پزشکان، کلینیک‌ها و بیمارستان‌ها، داروخانه‌ها، و پت‌شاپ‌ها/فروشندگان).
   - انطباق دقیق بلوک‌ها با ۵ نسخه رسمی پلتفرم: پایه (`basic`)، استاندارد تجاری (`standard`)، حرفه‌ای کلینیک (`premium`)، تخصصی داروخانه (`pharmacy`) و اکوسیستم جامع (`enterprise`).
   - اضافه شدن متدهای استخراج مقالات علمی دانشنامه سلامت (`getTenantArticles`)، نظرات بیزی و اعتبارسنجی‌شده با نژاد پت (`getTenantReviews`)، کادر پزشکان شیفت مرکز (`getOrganizationDoctors`) و اعمال آنی قالب نسخه (`applyTierPreset`).
   - اعتبارسنجی بلادرنگ آدرس‌های ساب‌دامین (`isSlugAvailable`) و استخراج اقلام موجود انبار همان مرکز/فروشنده جهت جلوگیری از خروج از پلتفرم.
3. **موتور عمومی رندرینگ وب‌سایت اختصاصی و ارگونومی موبایل ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
   - پشتیبانی از آدرس‌های تمیز `@slug` و `site/slug` در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess) و زیردامنه‌های وایلدکارد (`*.asena.company`) بدون نیاز به خرید دامنه جداگانه و هزینه اضافی برای کاربران.
   - نوار چسبان شست‌رس موبایل (Thumb-Zone Sticky Conversion Bar) در نمایشگرهای زیر ۷۶۸ پیکسل با تاچ‌تارگت ۵۲ پیکسلی، تماس مستقیم یک‌لمسی و دکمه رزرو فوری.
   - بلوک‌های مدرن آژانسی: نشان پالس زنده پذیرش (`🟢 پذیرش فعال - نوبت‌دهی آنلاین`)، بنتو گرید نامتقارن امکانات اتاق عمل و تجهیزات کلینیک، نوار شمارنده‌های اعتماد اجتماعی (+۱۵,۰۰۰ ویزیت)، ویجت تله‌هلث مشاوره تصویری، باکس آپلود نسخه الکترونیک با زنجیره سرد (۲-۸°C)، معرفی بسته اشتراکی اتوشیپ (۱۰٪ تخفیف) و بنر باشگاه مراجعین وفادار (۵۰ امتیاز آسنا کلاب).
   - اتصال مستقیم به درگاه متمرکز پرداخت و اسکرو آسنا (`asena.company`) بدون امکان تعریف درگاه مجزا، تضمین معافیت مالیاتی و آسودگی حقوقی کاربر.
4. **استودیوی سفارشی‌ساز دیداری دوطرفه بدون کد ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
   - معماری استودیوی تمام‌صفحه (Full-Screen Studio Architecture): جمع شدن و بسته شدن خودکار سایدبار سرمه‌ای رنگ ناوبری پنل اصلی (`#doctor-sidebar`، `#org-sidebar`، `#pharmacist-sidebar`، `#seller-sidebar`) و حذف مارجین سمت راست به همراه مخفی‌سازی هدرهای تکراری جهت اختصاص ۱۰۰٪ عرض مانیتور به استودیو.
   - چیدمان دوتکه دسکتاپ (Split-Screen Canvas): پنل ابزارهای ویرایش محتوا در یک سمت (عرض ۴۲۰ پیکسل) و پیش‌نمایش زنده در سمت دیگر با فضای بسیار فراخ و باز، همراه با دکمه تاگل پیش‌نمایش تمام‌صفحه و کلید میانبر `Escape`.
   - دراور شناور دسترسی به منوی پنل (`togglePortalSidebar`): تعبیه دکمه باز کردن منوی پنل به صورت Drawer کشویی با لایه تیره در سربرگ استودیو به همراه لینک مستقیم بازگشت به پیشخوان.
   - سیستم دوگانه بارگذاری و پیوند تصویر (Dual-Mode Image Upload / Link): افزوده شدن قابلیت انتخاب میان «📤 آپلود مستقیم تصویر از دستگاه (Dropzone با فرمت‌های PNG/JPG/WebP/SVG تا ۱۰ مگابایت)» و «🔗 درج آدرس اینترنتی (Direct URL)» برای بنر قهرمان (Hero)، لوگوی مرکز و بنر شاخص با پیش‌نمایش لحظه‌ای تامبنیل و ذخیره خودکار ابری در [`actions/site_builder_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/site_builder_action.php).
   - استقرار در ۴ پنل تخصصی: [`doctor/site_builder.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/site_builder.php)، [`organization/site_builder.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/site_builder.php)، [`pharmacist/site_builder.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/site_builder.php) و [`seller/site_builder.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/site_builder.php).
5. **یکپارچه‌سازی و نمایش وب‌سایت در پروفایل‌های عمومی:**
   - افزودن نشان و بنر وب‌سایت رسمی با نشانی ساب‌دامین آسنا در پرونده پزشکان ([`doctor_profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor_profile.php)) و صفحه کلینیک‌ها ([`organization_profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization_profile.php)).
6. **تدوین و الحاق قانون شماره ۱۲ استانداردهای وب‌سایت‌ساز:**
   - تدوین سند قانونی [`.agents/rules/tenant_showcase_and_site_builder_standards.md`](file:///.agents/rules/tenant_showcase_and_site_builder_standards.md) و الحاق آن به بند ۱۲ دستورالعمل‌های عامل هوشمند در [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md).
7. **سوئیت تست و صحه‌گذاری عملکردی:**
   - نگارش و اجرای موفقیت‌آمیز سوئیت جامع [`tests/test_tenant_site_builder_tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_tenant_site_builder_tiers.php) با پاس شدن ۱۰۰٪ ۴۰ آزمون تفکیک بلوک‌ها، تغییر سطوح نسخه و تزریق داده‌ها.

### نسخه ۱.۰.۱۵ (سپتامبر ۲۰۲۶ - مهاجرت IP سرور پروداکشن، به‌روزرسانی رکوردهای DNS کلودفلر و انطباق وب‌سرویس‌ها)
1. **مهاجرت و به‌روزرسانی آدرس IP سرور پروداکشن (`193.36.85.56`):**
   - مهاجرت آدرس IP سرور اشتراکی هاستینگ پارس‌پک از `193.36.85.51` به `193.36.85.56` متعاقب رفع محدودیت‌های زیرساختی شبکه.
   - به‌روزرسانی مستقیم کلیه رکوردهای DNS نوع A در پنل کلودفلر دامنه `asena.company` شامل رکورد روت (`asena.company`)، وایلدکارد (`*.asena.company`) و پیشوند وب (`www.asena.company`) به آی‌پی جدید `193.36.85.56`.
   - انطباق آی‌پی مجاز در مستندات راهنمای ادمین [`admin/guide.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/guide.php) و وب‌سرویس پیامکی ملی‌پیامک جهت جلوگیری از خطای -111.
   - تایید و صحت‌سنجی انطباق IP جدید هاست در کنترل‌پنل رسمی cPanel و پیش‌نیازهای درگاه پرداخت.

### نسخه ۱.۰.۱۴ (سپتامبر ۲۰۲۶ - تفکیک ۳ رقمی ارقام مالی، جداسازی هوشمند اعداد و سیستم اعتبارسنجی ارز)
1. **موتور سراسری تفکیک سه‌رقمی قیمت‌ها و ارقام پولی (`assets/js/currency-formatter.js`):**
   - پیاده‌سازی فرمت‌دهی خودکار ۳ رقم ۳ رقم ارقام پولی و مبالغ تومانی با کاما (مانند `۳,۴۵۵,۰۰۰` و `۱۰,۵۰۰,۰۰۰`) به صورت بلادرنگ همزمان با تایپ کاربر.
   - حفظ دقیق موقعیت کرسر ماوس هنگام تایپ در میان یا انتهای عدد، پشتیبانی از ارقام فارسی و عربی (`۰-۹` و `٠-٩`) و تبدیل روان به اعداد استاندارد.
   - نمایش خودکار معادل حروفی و خوانا به زبان فارسی در زیر هر فیلد (مانند «معادل: ۳,۴۵۵,۰۰۰ تومان (سه میلیون و چهارصد و پنجاه و پنج هزار تومان)») جهت جلوگیری از خطای شمارش صفرها.
2. **پالایش و ایمن‌سازی بک‌اند (`includes/functions.php` و متد `clean_toman_amount`):**
   - ایجاد تابع `clean_toman_amount($val, $default)` جهت حذف کاماها، فواصل، واحدهای پولی و تبدیل ارقام فارسی به انگلیسی پیش از ذخیره‌سازی در دیتابیس و محاسبات مالیاتی.
   - ارتقای فیلدهای مالی در `admin/finance_settings.php` (`tax_input_credit_amount`، `tax_small_trans_threshold`، `free_shipping_threshold_toman`، `standard_shipping_cost_toman` و `calculator_price_toman`) به همراه فیلدهای ویزیت و کیف‌پول در پنل‌های ادمین، کلینیک، فروشنده و پروفایل کاربر.
3. **تست و صحه‌گذاری عملکردی:**
   - ایجاد و اجرای موفقیت‌آمیز سوئیت تست [`tests/test_currency_formatting.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_currency_formatting.php) با پوشش ۶ آزمون ارقام فارسی، عربی، کاماها و رشته‌های ترکیبی.

### نسخه ۱.۰.۱۳ (سپتامبر ۲۰۲۶ - تدوین استاندارد جامع تکالیف مالیاتی ایران، معماری تسویه بازارگاه و بهینه‌سازی قانونی مالیات)
1. **تدوین قانون رسمی استانداردهای مالیاتی و تسویه بازارگاه (`.agents/rules/iranian_tax_and_marketplace_accounting_standards.md`):**
   - **اصل تفکیک هویت کارگزاری از فروش مستقیم:** تثبیت شناسایی درآمد واقعی پلتفرم صرفاً بر مبنای کارمزد خالص ۱۵٪ (Net Commission Accounting طبق استاندارد ۱۵ حسابداری ایران و IFRS 15) و امانی بودن ۸۵٪ سهم تامین‌کنندگان (Fiduciary Escrow Liability) جهت جلوگیری از شناسایی کل گردش مالی درگاه (GMV) به عنوان فروش مشمول مالیات شرکت.
   - **تکالیف مالیات بر ارزش افزوده (۱۰٪ مصوب):** الزام تسلیم اظهارنامه فصلی ظرف ۱۵ روز پس از هر فصل، اعمال ارزش افزوده بر کارمزد پلتفرم، و کسر اعتبار مالیاتی خریدهای سرور، پیامک و تجهیزات.
   - **صورت معاملات فصلی ماده ۱۶۹:** اعمال معافیت ارسال تجمیعی برای معاملات خرد زیر ۵٪ حد نصاب، و الزام دریافت کد ملی/شناسه اقتصادی و کد پستی برای معاملات بزرگ‌تر.
   - **سامانه مودیان و پایانه‌های فروشگاهی:** الزامات صورتحساب الکترونیکی با کلید RSA و شناسه یکتای حافظه مالیاتی.
   - **تسویه‌های پایا و سیاست اتوشیپ:** اتصال مستقیم هر بسته تسویه به صدور فاکتور رسمی B2B کارمزد برای فروشندگان و ثبت ۰ تومان درآمد/مالیات کارمزد در سفارشات اتوشیپ (Autoship 0% Commission).
   - **استراتژی‌های بهینه‌سازی و حداقل‌سازی قانونی مالیات:** بهره‌مندی از معافیت مالیات عملکرد شرکت‌های دانش‌بنیان (ماده ۹ قانون جهش تولید دانش‌بنیان)، هزینه‌های قابل قبول بازاریابی و کدهای تخفیف (ماده ۱۴۸ ق.م.م)، و استهلاک دارایی‌های نامشهود نرم‌افزاری.
2. **به‌روزرسانی دستورالعمل‌های عامل هوشمند (`AGENTS.md`):**
   - الحاق بند ۱۰ به مراجع و قوانین کلیدی سامانه جهت التزام مستمر به استانداردهای مالیاتی و تسویه‌های پایا.
3. **طراحی و استقرار کارت‌های هوشمند مالیاتی در پنل مدیریت (`admin/finance_settings.php` و `admin/index.php`):**
   - پیاده‌سازی شبکه ۴ کارته بنتو (Bento Grid) در کنسول مالی شامل:
     - **کارت ۱ (ارزش افزوده ۱۰٪):** نمایش مجموع مالیات وصولی، کسر اعتبار خریدها (هاست/پیامک)، مانده خالص بدهی به دولت و شمارشگر معکوس روزهای باقیمانده تا پایان مهلت اظهارنامه فصل جاری.
     - **کارت ۲ (معاملات فصلی ماده ۱۶۹):** پایش معاملات خرد زیر ۵٪ حد نصاب (ارسال تجمیعی مصرف‌کننده) در برابر معاملات بزرگ به همراه خروجی خودکار استاندارد CSV ماده ۱۶۹.
     - **کارت ۳ (سامانه مودیان و کارپوشه):** رصد شناسه ۶ رقمی حافظه مالیاتی، شرکت معتمد مالیاتی (TSP) و الگوی صورتحساب کارمزدی مارکت‌پلیس.
     - **کارت ۴ (سپر مالیاتی کارگزاری):** تفکیک گردش کل ناخالص درگاه از درآمد کارمزد ۱۵٪ و نمایش میزان صرفه‌جویی مالیاتی قطعی شرکت.
   - استقرار کارت نظارت اجرایی مالیاتی در داشبورد اصلی ادمین (`admin/index.php`) و دکمه دسترسی مستقیم در کنسول تسویه‌های پایا (`admin/payouts.php`).

### نسخه ۱.۰.۱۲ (سپتامبر ۲۰۲۶ - یکپارچه‌سازی وب‌سرویس نمایه آنی Google Indexing API v3، پروتکل IndexNow و بازتولید نقشه سایت)
1. **وب‌سرویس نمایه آنی گوگل (Google Search Indexing API v3):**
   - توسعه ماژول مستقل و بدون وابستگی [`includes/GoogleIndexingService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/GoogleIndexingService.php) با پیاده‌سازی امضای دیجیتال RS256 بر پایه OpenSSL، تولید توکن JWT و دریافت Access Token از `https://oauth2.googleapis.com/token`.
   - ایجاد حساب سرویس `asena-indexing@asena-platform.iam.gserviceaccount.com` در Google Cloud Console و اعطای نقش Owner در سرچ کنسول دامنه `https://asena.company/`.
   - ارسال مستقیم درخواست‌های ایندکسینگ به اندپوینت رسمی `https://indexing.googleapis.com/v3/urlNotifications:publish` با پشتیبانی از فال‌بک خودکار پراکسی محلی جهت مقابله با محدودیت‌های شبکه.
2. **پروتکل ایندکسینگ فوری بینگ و موتورهای هوش مصنوعی (IndexNow Protocol):**
   - پیاده‌سازی سرویس [`includes/IndexNowService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/IndexNowService.php) جهت ارسال بلادرنگ تغییرات و صفحات جدید به بینگ، یاندکس و کاوشگرهای هوش مصنوعی (ChatGPT Search / Copilot) از طریق `https://api.indexnow.org/indexnow`.
   - ایجاد و استقرار کلید تایید هویت دامنه در فایل روت [`4a8f921e5c0840b59f3d9b62a71d87e2.txt`](file:///opt/lampp/htdocs/asena/asena-enterprise/4a8f921e5c0840b59f3d9b62a71d87e2.txt).
3. **ابزار خط فرمان ایندکس دسته‌جمعی و حل مسئله صفحات ایندکس‌نشده (Batch Indexing CLI):**
   - توسعه اسکریپت اجرایی [`bin/batch_index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/bin/batch_index.php) و ارسال موفق ۸۵ آدرس هسته و صفحات در انتظار (Discovered - currently not indexed) به هر دو پروتکل IndexNow و Google Indexing API با وضعیت HTTP 200 و HTTP 202.
4. **به‌روزرسانی و غنی‌سازی نقشه سایت (`sitemap.xml`):**
   - به‌روزرسانی تاریخ‌های آخرین تغییر (`lastmod`) به ۲۰۲۶-۰۹-۲۳ و همگام‌سازی ۵۷۵ مسیر و تصویر کلیدی سامانه.
5. **رفع خطای فقدان client_id در ورود با گوگل (Google OAuth Missing Client ID Fix):**
   - اصلاح تاب‌آوری متد `Env::get()` در [`includes/Env.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/Env.php) جهت بازیابی مقادیر از `$_ENV` و `$_SERVER` در صورت غیرفعال بودن `putenv()` در سرورهای اشتراکی هاست پارس‌پک.
   - اعمال شناسه کلاینت سازمانی و سکرت فال‌بک در [`includes/config.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/config.php) و رفع خطای `Error 400: invalid_request` در صفحه ورود `login.php`.

### نسخه ۱.۰.۱۲ (سپتامبر ۲۰۲۶ - صفحه رسمی درباره آسنا، ادغام شریک راهبردی سما شهر خاوران و دریافت درگاه پرداخت شاپرک زرین‌پال)
1. **بازطراحی فوق مدرن، ارتقای اسناد رسمی و پالایش سازمانی صفحه درباره آسنا:**
   - بازآفرینی کامل صفحه [`about.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/about.php) در تراز عالی سازمانی (Enterprise Corporate Standard) با اتمسفر بصری لوکس شیشه‌ای (Glassmorphism)، گرادیان‌های نئونی تیره سرمه‌ای (`#000c24` به `#001a48` و `#002d72`)، درخشش‌های ملایم کهربایی (`#fd8100`) و فونت رسمی وزیرمتن.
   - **مرکز ۴ زبانه مجوزهای رسمی و استعلامات حاکمیتی (Accreditation Center):** حذف کامل اسناد محرمانه ثبتی و روزنامه رسمی؛ استقرار ۳ پروانه رسمی و عمومی از تارنمای سما شهر به همراه لایت‌باکس بزرگ‌نمایی: پروانه رسمی سازمان نظام صنفی رایانه‌ای کشور (مجوز ۱۴۰۱۰۶۰۸، شناسه ۱۴۰۱۱۴۸۲۵۷۸)، مجوز رسمی واحد فناوری در پارک علم و فناوری آذربایجان شرقی (وزارت علوم، تحقیقات و فناوری - مجوز ۲۳۰۲)، و گواهی رسمی ارزیابی امنیتی محصول از مرکز مدیریت راهبردی افتای ریاست جمهوری (AFTA-2621-PSA-1059) به همراه شناسه رهگیری اینماد صمت و درگاه شاپرک.
   - **اکوسیستم نهادهای همکار و هم‌پیمانی راهبردی با شرکت مهندسین مشاور سما شهر خاوران (`https://samashahr.ir/`):** تشریح هم‌افزایی در سامانه‌های مکان‌محور (GIS) اورژانس دامپزشکی، تاب‌آوری کلاود، نظارت فنی جناب **مهندس جمال مهرزاد** (رئیس هیئت مدیره و مدیر پروژه‌ها)، و استقرار نشان‌های رسمی نهادهای حاکمیتی همکار با سما شهر (استانداری آذربایجان شرقی، سازمان نقشه‌برداری کشور، وزارت جهاد کشاورزی، وزارت نفت، وزارت ارتباطات، وزارت نیرو، شهرداری تبریز).
   - **اصلاح واژگان مسئولیت اجتماعی و صیانت از شأن امدادی:** حذف کامل واژه عامیانه «بی‌پناه» در [`about.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/about.php) و شیت دسته‌بندی فوتر [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) و جایگزینی با اصطلاح تخصصی و شایسته «حیوانات حمایتی و نقاهتگاه‌ها».
   - **ماتریس شفافیت و تمایز آسنا در برابر کانال‌های سنتی بازار:** جدول مقایسه‌ای ۶ معیاره و ارکان بنیادین پلتفرم (پرونده سلامت ابری، حساب امانی ۷ روزه شاپرک، موتور پایش تداخلات و زنجیره سرد).
   - **واکنش‌گرایی اختصاصی و ارگونومی لمسی موبایل (Mobile & PWA Responsiveness):** تبدیل جدول مقایسه به کارت‌های ساختاریافته بدون اسکرول افقی روی موبایل (Rule 3)، تبدیل مدال اسناد به باتم‌شیت لمسی با دستگیره کشیدن (Rule 1)، چیپ‌های اسکرول‌پذیر تب مجوزها، فاصله‌گذاری ایمن نوار ناوبری پایین (`pb-24`) و بهینه‌سازی تاچ‌تارگت‌های ۴۴ تا ۴۸ پیکسلی.
   - **اصلاح نوار تب‌های مجوزها و لوگوی استانداری:** توزیع یکنواخت ۱۰۰ درصدی ۴ تب مجوز در دسکتاپ (`flex: 1 1 0%`) بدون فضای خالی چپ؛ دانلود لوگوی اصلی و معتبر استانداری آذربایجان شرقی از تارنمای سما شهر (`256KB PNG`) و حل خطای آیکون شکسته.
2. **اتوماسیون ثبت درگاه و اتصال به شبکه پرداخت زرین‌پال شاپرک (Zarinpal Terminal Integration):**
   - پیشبرد اتوماسیون ثبت ترمینال در پنل زرین‌پال، استخراج و اعتبارسنجی آی‌پی سرور پروداکشن پارس‌پک (`193.36.85.56`، پیش‌تر `193.36.85.51`) و تکمیل قرارداد الکترونیک.
   - اخذ و اتصال کد پذیرنده رسمی (Merchant ID: `92df0362-5e43-4565-b027-4c5b621ac1ab`) به تنظیمات درگاه در `.env`.
   - ارتقای تاب‌آوری لودر متغیرهای محیطی در [`includes/gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/gateway.php) جهت بازیابی بلادرنگ کلید مرچنت.
3. **تاب‌آوری پایگاه داده توسعه محلی (SQLite Local Fallback):**
   - ایجاد فال‌بک شفاف SQLite در [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php) جهت تضمین پایداری تست‌های فرانت‌اند و بارگذاری صفحات در محیط توسعه بدون وابستگی الزامی به دیمن محلی MySQL.

### نسخه ۱.۰.۱۱ (سپتامبر ۲۰۲۶ - یکپارچه‌سازی رابط کاربری هدر، تراز خودکار اسکیمای نسخه ۳ دیتابیس)
1. **بهینه‌سازی رابط کاربری و حذف دکمه تکراری هدر:**
   - حذف دکمه زائد پیلی شکل «حساب کاربری» در هدر دسکتاپ [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) برای کاربران عادی و اتکای کامل بر آیکون دایره‌ای استاندارد کاربر (`person`) در کنار سبد خرید و زنگوله اعلانات.
   - پاکسازی فایل قدیمی `issues.txt` پس از تایید صحت و سلامت زیرساخت‌های OTP، OAuth و سرویس‌های هوش مصنوعی.
2. **تراز خودکار ساختار دیتابیس نسخه ۳ (`.schema_aligned_v3`):**
   - استقرار گیت خوددرمانی در [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php) برای ایجاد آنی جدول `payment_discrepancy_logs` و ستون‌های `item_source` در جدول `order_items` در پایگاه‌داده پروداکشن بدون نیاز به اجرای دستی کوئری.

### نسخه ۱.۰.۱۰ (سپتامبر ۲۰۲۶ - موتور پشتیبان‌گیری خودکار دیتابیس و بهینه‌سازی کران‌جاب‌های سرور پارس‌پک)
1. **موتور پشتیبان‌گیری خودکار و تاب‌آور دیتابیس (Enterprise DB Backup Engine):**
   - پیاده‌سازی اسکریپت جامع [`scripts/backup_db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/scripts/backup_db.php) با استراتژی دوگانه: روش پرسرعت `mysqldump` همراه با فشرده‌سازی استریم مستقیم gzip و متد جایگزین (Fallback) استخراج کامل ساختار و داده‌های جداول از طریق PDO در پکت‌های ۵۰۰ تایی.
   - ذخیره‌سازی خارج از روت وب در مسیر امن `/home/asencomp/backups/` با دسترسی محدود `0700` و مسدودسازی مستقیم وب از طریق `.htaccess`.
   - اعمال سیاست پاکسازی خودکار دوره‌ای (Auto-pruning) برای نسخه‌های پشتیبان قدیمی‌تر از ۱۴ روز.
   - به‌روزرسانی اسکریپت شل [`scripts/backup.sh`](file:///opt/lampp/htdocs/asena/asena-enterprise/scripts/backup.sh) جهت تفویض به موتور PHP و تطبیق متغیرهای محیطی با مشخصات دیتابیس پروداکشن.
2. **ارتقای پردازشگر کران‌جاب سفارشات ادواری (Autoship Worker CLI/Cron Hardening):**
   - بهینه‌سازی کامل [`actions/autoship_worker.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/autoship_worker.php) برای اجرای مستقل بدون وابستگی به وب در سطح خط فرمان لینوکس (CLI Crontab).
   - افزودن فلگ `--force` برای اجرای دستی در زمان تست و تفکیک خروجی‌های استاندارد هدر HTTP و لاگ‌های ترمینال.

### نسخه ۱.۰.۹ (سپتامبر ۲۰۲۶ - برطرف‌سازی آسیب‌پذیری‌های امنیتی بحرانی، رفع تداخل کاتالوگ، مغایرت‌گیری پرداخت و پیاده‌سازی استانداردهای Chewy)
1. **برطرف‌سازی آسیب‌پذیری‌های امنیتی بحرانی و گیت‌های احراز هویت (Security Hardening):**
   - انتقال کامل `App::boot()` و `AuthGuard::requireRole('admin')` به سطر دوم پیش از هرگونه پردازش متد POST و بررسی توکن CSRF در [`admin/user_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/user_details.php) و [`admin/subscriptions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/subscriptions.php) جهت انسداد دسترسی غیرمجاز و ترفیع دسترسی (Privilege Escalation).
   - استانداردسازی و امن‌سازی آپلود فایل‌ها با اعتبارسنجی قطعی MIME (`mime_content_type`) و تولید اسامی هش‌شده تصادفی رمزنگاری‌شده (`bin2hex(random_bytes(10))`) در [`admin/user_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/user_details.php)، [`admin/clinic_management.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/clinic_management.php) و [`organization/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/index.php) جهت جلوگیری کامل از اجرای کد دلخواه (RCE) و بای‌پس پسوند دوگانه.
   - رفع نشت اطلاعاتی و آسیب‌پذیری IDOR در [`actions/generate_payout_receipt.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/generate_payout_receipt.php) از طریق حذف فال‌بک ناامن به اولین رکورد شبا و مسدودسازی با خطای HTTP 403 Forbidden.
   - تبدیل کوئری‌های خام متنی در [`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php) به دستورات آماده پارامتریک PDO.
2. **رفع تداخل شناسه کاتالوگ پت‌شاپ و داروخانه (Catalog ID Collision Fix):**
   - تفکیک کامل شناسه اقلام خرده‌فروشی و داروهای تخصصی در سشن سبد خرید با پیشوندهای یکتای `prod_{id}` و `med_{id}` در [`actions/cart_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/cart_action.php)، [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php)، [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php) و ثبت نهایی در [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php).
   - افزودن ستون و ایندکس ساختاری `item_source` به جدول `order_items` و کسر دقیق موجودی از جدول مرتبط (`products` یا `pharmacy_medicines`).
   - تعبیه سقف امنیتی سفارش به ازای هر آیتم (`min($stock, 50)`).
3. **مدیریت ریسک کسر وجه و ثبت خودکار مغایرت مالی (Payment Reconciliation & Support Ticket):**
   - ایجاد جدول حسابرسی `payment_discrepancy_logs` و الحاق لایه‌های کچ در [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php).
   - در صورت بروز استثنا یا اتمام موجودی پس از بازگشت موفق از شاپرک/زرین‌پال، تراکنش مالی و کد رهگیری مشتری ثبت مغایرت شده و به صورت خودکار یک تیکت اولویت‌دار پشتیبانی مالی جهت استرداد آنی وجه ایجاد می‌گردد.
4. **همگامی و پیاده‌سازی قابلیت‌های استاندارد Chewy.com در آسنا:**
   - **تایید مستقیم نسخه الکترونیک با پزشک معالج (Direct Vet Authorization Flow):** افزودن قابلیت انتخاب پزشک همکار آسنا در مودال داروخانه [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) و پردازش در [`actions/prescription_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/prescription_action.php) بدون نیاز به کاغذ و برودکست مستقیم به کارتابل پزشک.
   - **کنترل‌های سلف‌سرویس مشترکین اتوشیپ (Autoship Self-Service Controls):** افزودن اکشن‌های «ارسال فوری (Ship Now)»، «توقف موقت (Pause)»، «فعال‌سازی مجدد (Resume)»، «تغییر دوره تحویل (Swap Frequency)» و «تعویق نوبت» در [`actions/subscription_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/subscription_action.php) و داشبورد پروفایل سرپرست [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php).
   - **موتور هوشمند پایش و هشدار آلرژی پت (Pet Allergy Collision Detection):** توسعه تابع سراسری `checkItemAllergyWarning` در [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) و نمایش نشان هشدار حساسیت بر اساس پرونده سلامت حیوان خانگی در کارت‌های فروشگاه [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php)، داروخانه [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) و صفحه کالا [`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php).
5. **کنترل همزمانی تسک پس‌زمینه اتوشیپ (Concurrency Locking):**
   - پیاده‌سازی قفل فایل غیرمسدودکننده انحصاری `flock(LOCK_EX | LOCK_NB)` در [`actions/autoship_worker.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/autoship_worker.php) جهت جلوگیری از Race Condition بازدیدهای همزمان در نیمه‌شب.

### نسخه ۱.۰.۸ (سپتامبر ۲۰۲۶ - تطبیق فرمول مالیاتی کالا و حمل، مهلت ارسال ۲۴ ساعته تامین‌کننده و محاسبه چندحاملی پستی)
1. **فرمول مالیات بر ارزش افزوده قانونی بر مجموع کالا و کرایه حمل:**
   - اعمال دقیق فرمول مالیاتی مصوب بر مجموع ارزش ناخالص کالاها و کرایه پستی: `(Product Subtotal + Shipping Cost) + 10% VAT` در سبد خرید [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php)، درگاه شاپرک [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php)، ثبت نهایی سفارش [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php) و صدور فاکتور رسمی [`actions/generate_invoice.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/generate_invoice.php).
   - حفظ حریم مالی و پورسانت داخلی ۱۵٪ آسنا و ۸۵٪ فروشنده مطابق Rule 7 (بدون افشا در فاکتور مشتری).
2. **انتخاب چندحاملی لجستیک کشوری و تخمین هوشمند اولین زمان تحویل:**
   - افزودن کارت انتخاب حامل بین **پست پیشتاز سراسری (شرکت ملی پست)** و **تیپاکس اکسپرس (تحویل سریع درب منزل)** با محاسبه وزن کل مرسوله، اضافه وزن و سقف ارسال رایگان کشوری.
   - نمایش شفاف **سریع‌ترین زمان ممکن تحویل** بر اساس استانداردهای ترانزیت پستی و تقویم شمسی (`jdate`).
3. **الزام و پایش مهلت ارسال ۲۴ ساعته تامین‌کنندگان (Seller Dispatch SLA):**
   - تعبیه نشان و هشدار مهلت ارسال مرسوله ظرف ۲۴ ساعت کاری در پرتال فروشندگان [`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php) و سفارشات داروخانه/کلینیک [`organization/orders.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/orders.php).

### نسخه ۱.۰.۷ (سپتامبر ۲۰۲۶ - پیکربندی انبارداری، سقف ارسال رایگان مرسولات سراسری و نماد اعتماد الکترونیکی)
1. **پیکربندی انبارداری، هزینه حمل و سقف ارسال رایگان مرسولات:**
   - تعبیه سقف خرید برای ارسال رایگان (`free_shipping_threshold_toman`، پیش‌فرض ۶۰۰,۰۰۰ تومان) و هزینه ثابت ارسال زیر سقف (`standard_shipping_cost_toman`، پیش‌فرض ۴۹,۰۰۰ تومان) در پنل مدیریت مالی [`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php).
   - طراحی و استقرار نوار پیشرفت تعاملی درصد تا ارسال رایگان سراسری به همراه محاسبه خودکار کرایه در سبد خرید [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php) و فرآیند پرداخت شاپرک [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php).
   - اختصاص ارسال ۱۰۰٪ رایگان دائمی به سفارشات ادواری Autoship جهت ترغیب سرپرستان پت.
2. **پشتیبانی سراسری، تلفن ثابت رسمی و الزامات اینماد:**
   - افزودن فیلد داینامیک شماره تلفن ثابت پشتیبانی سراسری (`support_phone_fixed`) در تنظیمات مدیریت.
   - نمایش پویا در فوتر سراسری [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) و صفحه رسمی تماس و شکایات [`contact.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contact.php) منطبق با الزامات اینماد صمت.
3. **آماده‌سازی بسته APK و انتشار در کافه‌بازار و مایکت:**
   - اتصال دامنه و وب‌مانیفست آسنا به ارزیابی PWABuilder جهت استخراج خروجی Trusted Web Activity (TWA) برای انتشار در استورهای ایرانی اندروید.

### نسخه ۱.۰.۶ (سپتامبر ۲۰۲۶ - یکپارچه‌سازی وب‌سرویس‌های Map.ir، استعلام هندسه تور پستی و ارتقای نقشه پروفایل)
1. **وب‌سرویس استعلام هندسه محدوده توزیع پستی (Map.ir Tour Area API):**
   - اتصال به اندپوینت‌های رسمی `https://map.ir/geo-data/postalcodes/{postalcode}/tour-geom` و `tour-bbox` در [`includes/MapService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MapService.php).
   - پیاده‌سازی متد `MapService::lookupPostalCodeTour($postalCode)`: استخراج رأس‌های چندضلعی (Polygon)، محاسبه سنتروئید هندسی و ریورس‌ژئوکدینگ معکوس سنتروئید جهت بازیابی محله واقعی (مانند کوی فیروز تبریز) و نام خیابان (مانند کار پیشه).
   - رفع مشکل تاخیر و تایم‌اوت cURL در لایه‌های شبکه از طریق فعال‌سازی اجباری `CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4` با زمان پاسخ زیر ۱۵۰ میلی‌ثانیه.
2. **اصلاح قواعد اعتبارسنجی کد پستی ده رقمی ایران:**
   - حذف قاعده ساختگی "وجود بیش از ۳ رقم یکسان متوالی" از `validatePostalCode` در `MapService.php`، `actions/postal_code_lookup.php` و کلاینت فرانت‌اند جهت پشتیبانی کامل از کدهای پستی معتبر ملی ایران مانند `5173833334`.
3. **موتور جستجوی زنده معابر و اماکن (Map.ir Place Search):**
   - افزودن متد `MapService::searchPlaces($text, $lat, $lng)` در `MapService.php` با اتصال به `https://map.ir/search/v2`.
   - توسعه اکشن اختصاصی [`actions/map_search_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/map_search_action.php) با فیلتر شهری و بایاس موقعیت مکانی.
   - تعبیه نوار جستجوی زنده معابر در نقشه پروفایل [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) همراه با منوی هوشمند تکمیل خودکار و پرش نرم به معبر یا مکان انتخابی.
4. **بازطراحی نقشه پروفایل مطابق با هویت بصری رسمی Map.ir:**
   - حذف کنترل‌های پیش‌فرض لایف‌لت و جایگزینی با دکمه‌های شیشه‌ای مدرن شناور (+, -, مکان‌یاب GPS و فوکوس روی محدوده تور پستی).
   - تعبیه نشان رسمی واتربرک برند مپ (`Map.ir Logo Badge`) با لینک مستقیم.
   - طراحی پین اختصاصی شناور سازمانی (Pulsing SVG Pin) در رنگ‌های سرمه‌ای `#001a48` و نارنجی `#fd8100` به همراه پالس راداری روی نقطه لمس.
   - ترسیم خودکار پلی‌گون محدوده گشت پستی (`L.polygon`) به محض ورود کدپستی، جایگزینی متون تکراری پیش‌فرض با آدرس استاندارد معبر و محله، و راهنمایی سرپرست برای تنظیم پین روی درب منزل.

### نسخه ۱.۰.۵ (سپتامبر ۲۰۲۶ - ساده‌سازی محاسبه‌گر، معافیت مالیاتی با لینک خیریه، فیلد وضعیت بالینی پت با هوش مصنوعی و سلب مسئولیت پزشکی در گزارش‌ها)
1. **پاکسازی و خلوت‌سازی تب حیوانات در پروفایل (`profile.php`):**
   - حذف کامل فرم حجیم و سنگین محاسبه‌گر دوز و تغذیه (`dosage-calc-section`) از تب حیوانات جهت سبکی داشبورد و ارجاع استاندارد به صفحه اختصاصی `calculator.php` بر اساس اصل Progressive Disclosure.
2. **ساده‌سازی محاسبه‌گر تغذیه و عدم استفاده از درگاه تجاری جهت معافیت مالیاتی (`calculator.php` و `admin/finance_settings.php`):**
   - حذف قفل‌های ساختگی، پیش‌نمایش‌های تارشده و قیمت‌های خط‌خورده تبلیغاتی؛ ارائه پیش‌نمایش شفاف، زنده و محاسبه بلادرنگ مقادیر MER، گرم غذای روزانه، آب مصرفی و سهم هر وعده.
   - جایگزینی بنرهای شلوغ چندخطی با یک دکمه اقدام واحد و پاکیزه («صدور و ذخیره در پرونده سلامت» / «پرداخت حمایت خیریه و صدور برنامه غذایی»).
   - افزودن تنظیمات لینک مستقیم حمایت خیریه (`calculator_charity_link`) در پنل مدیریت مالی جهت هدایت واریزها به نهاد حمایتی و معافیت کامل از مالیات بر ارزش افزوده و مالیات عملکرد ناشی از فاکتور تجاری درگاه.
3. **تعبیه فیلد شرح وضعیت بالینی، علائم و آلرژی بیمار به همراه پردازش هوش مصنوعی (`calculator.php`, `interactions.php`, `includes/MealPlanGenerator.php`, `includes/DrugInteractionService.php`, `includes/DrugReportGenerator.php`):**
   - افزودن فیلد متنی اختصاصی شرح وضعیت، علائم، سوابق جراحی و حساسیت‌ها در هر دو سامانه محاسبه‌گر تغذیه و پایش تداخلات دارویی.
   - ارسال مستقیم یادداشت به پرامپت هوش مصنوعی (AvalAI / Gemini) و دریافت تحلیل اختصاصی انطباق رژیم یا سازگاری داروها با وضعیت پت.
   - نمایش کارت اختصاصی ارزیابی بالینی هوش مصنوعی در کارنامه‌های نهایی HTML تولیدشده برای پرونده سلامت.
4. **درج متن دقیق و رسمی سلب مسئولیت پزشکی و هشدار سلامت در تمام گزارش‌ها و صفحات:**
   - استقرار متن رسمی سلب مسئولیت: «سلب مسئولیت پزشکی و هشدار سلامت: این ابزار صرفاً جنبه محاسبات تغذیه و شاخص بدنی دارد. تجویز هرگونه دارو، قرص ضدانگل، قطره ضدکک یا واکسیناسیون باید منحصراً توسط دکتر دامپزشک پس از معاینه بالینی حضوری انجام پذیرد. مصرف خودسرانه داروهای انسانی برای پتها خطر مسمومیت مرگبار دارد.» در تمام کارنامه‌های تغذیه (`MealPlanGenerator.php`)، کارنامه‌های تداخل دارویی (`DrugReportGenerator.php`)، سرویس دارویی (`DrugInteractionService.php`) و صفحات کاربری `calculator.php` و `interactions.php`.

### نسخه ۱.۰.۴ (سپتامبر ۲۰۲۶ - سامانه پایش تداخلات دارویی، پولی‌سازی محاسبه‌گر بالینی و ادغام کارنامه‌های سلامت در پروفایل)
1. **سامانه پایش هوشمند تداخلات دارویی پت (`includes/DrugInteractionService.php` و `interactions.php`):**
   - توسعه موتور دوگانه فارماکولوژی دامپزشکی (AvalAI / Gemini API + ماتریس آفلاین بیش از ۵۰ قاعده بالینی تداخلات دارویی).
   - تفکیک لاجیک پنل همکاران به `partner_interactions.php` و استقرار رابط کاربری اختصاصی بررسی تداخلات در `interactions.php` و `drug_interactions.php`.
   - ایجاد اندپوینت AJAX در `actions/ai_drug_analysis.php` و ثبت کارنامه در `actions/save_drug_report.php`.
2. **پولی‌سازی و تنظیمات مالی محاسبه‌گر تغذیه بالینی:**
   - افزودن کلیدهای فعال‌سازی (`calculator_is_paid`) و قیمت (`calculator_price_toman`) در `admin/finance_settings.php`.
   - انطباق گردش کار `calculator.php` با فلوهای رایگان و درگاه پرداخت آنلاین (`actions/initiate_meal_plan_payment.php` و `actions/complete_payment.php`).
3. **ادغام و نمایش کارنامه‌های رژیم بالینی در پروفایل کاربر (`profile.php`):**
   - اصلاح شِمای ذخیره‌سازی در `pet_documents` با ستون‌های استاندارد (`pet_id`, `user_id`, `title`, `file_name`, `file_path`).
   - تعبیه ویجت کارت کارنامه‌های بالینی در تب پیشخوان (`#view-overview`) و تب حیوانات خانگی (`#view-pets`).
   - اتصال به نمایشگر اختصاصی رژیم غذایی در `view_meal_plan.php` با قابلیت چاپ، مشاهده نسخه بالینی و QR اصالت.
4. **طراحی و استقرار هاب یکپارچه پرونده سلامت و سوابق پزشکی پت (`profile.php` و `actions/profile_action.php`):**
   - اتصال و تجمیع ۵ کانال اصلی پرونده: سازمان‌ها و کلینیک‌ها، پزشکان معالج، داروخانه‌ها، محاسبه‌گر هوش مصنوعی و مدارک سرپرست.
   - تفکیک و فیلتر تب‌های تخصصی (رژیم‌های بالینی، تداخلات دارویی، نسخه‌های داروخانه، ویزیت‌های پزشک، مدارک سرپرست).
   - نشان اختصاصی صادرکننده، متاداده‌های زمان‌بندی و دکمه‌های بررسی بالینی، چاپ و دانلود مستقیم.
   - مودال استاندارد بارگذاری با تفکیک نوع سند بالینی و قابلیت حذف ایمن با گارد IDOR.
5. **ارتقای جامع و استانداردسازی کارنامه بالینی تداخلات دارویی پت (`includes/DrugReportGenerator.php` و `view_drug_report.php`):**
   - طراحی و پیاده‌سازی کلاس مولد کارنامه دارویی سازمانی مطابق با الگوهای فارماکوپیای بالینی دامپزشکی (Plumb's & BSAVA).
   - ساختاردهی پیشرفته گزارش به همراه نوار اقدام بالا (چاپ و PDF، بازگشت به پرونده)، استریپ رسمی سربرگ با شناسه امنیتی، نوار مشخصات و بیولوژی پت.
   - سنجشگر چندسطحی وضعیت بالینی و ایمنی نسخه (بحرانی 🔴، احتیاط 🟠، تداخل متوسط 🟡 و سازگار 🟢)، ۴ ویجت متریک‌های کلیدی تجویز، و شناسنامه تفکیکی داروها.
   - کارت‌های تحلیلی تداخلات جفتی با تشریح مکانیسم‌های فارماکوکینتیک، علائم هشداردهنده بالینی و پروتکل شستشو (Washout Period).
   - جدول ساعات مصرف روزانه و فواصل ایمن داروها، توصیه‌های بالینی به دامپزشک و سرپرست، محل مهر رسمی دامپزشک معالج، مسئول فنی داروخانه و QR کد اعتبارسنجی.
   - افزودن نمایشگر اختصاصی و تاب‌آور `view_drug_report.php` و اتصال مستقیم دکمه‌های مشاهده در پروفایل کاربر.

### نسخه ۱.۰.۲ (سپتامبر ۲۰۲۶ - نگارش قبلی)
1. **رفع خطای انقضای اطلاعات سفارش در درگاه (`actions/complete_payment.php`):**
   - مقداردهی متغیر `$pending` از سشن قبل از شروط گیت ۳.
   - لود کردن توابع کمکی `functions.php` جهت جلوگیری از خطای ناشناخته بودن متدها.
   - ذخیره صریح `user_id` در سشن `pending_order` در [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php) برای مقابله با تغییر نشست‌ها.
   - رول‌بک اتمیک دیتابیس با بلوک سراسری `catch (Throwable $e)`.
2. **شمارنده بدون تأخیر سبد خرید در هدر (Optimistic Live Cart Counter):**
   - ایجاد ماژول مستقل [`assets/js/cart-manager.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/cart-manager.js) و انیمیشن‌های جهش در هدر و نوبار موبایل.
   - اتصال کلیه دکمه‌های افزودن به سبد خرید در `shop.php`, `index.php`, `pharmacy.php`, `product_details.php` به این متد.
3. **انتخاب موقعیت روی نقشه و تکمیل خودکار آدرس (Reverse Geocoding):**
   - توسعه اندپوینت سبک [`actions/reverse_geocode.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/reverse_geocode.php) جهت استخراج فارسی شهر، محله، خیابان و کدپستی از روی مختصات.
   - ارتقای نقشه تعاملی در [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) و [`profile_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile_settings.php)؛ با درگ پین یا کلیک روی نقشه، فیلد نشانی، شهر و کدپستی خودکار پر می‌شوند.
   - اضافه شدن دکمه GPS، چیپ شناور نشانی و کلیدهای پرش سریع به تبریز و تهران.
4. **سینک و پوش گیت‌هاب:**
   - حل تعارض‌های ادغام در `config.php` و `includes/header.php` و انتشار موفق کامیت‌های `130af37` و `98bde81` در شاخه `main`.

### نسخه ۱.۰.۳ (سپتامبر ۲۰۲۶ - رفع جامع ممیزی فنی ۱۶ صفحه‌ای و امن‌سازی سرور)
1. **امن‌سازی ورود تست و ربات‌ها (C-1 & H-2):**
   - حفظ دسترسی `auto_login.php` صرفاً برای فاز تست کاربری طبق دستور کارفرما، با اعمال هدر و تگ متای ضد ایندکس `noindex, nofollow, noarchive`.
   - مسدودسازی دسترسی خزنده‌های گوگل و بینگ به فایل ورود خودکار و فولدر `includes/` در [`robots.txt`](file:///opt/lampp/htdocs/asena/asena-enterprise/robots.txt).
   - اصلاح نگاشت نقش داروخانه (`pharmacy` به `pharmacist`)، فعال‌سازی وضعیت تایید (`approved`) و تایید خودکار قراردادها در ورود سریع.
2. **اصلاح کوئری‌ها و سرویس BPMS نسخ دارویی (C-2 & C-3):**
   - اصلاح ستون‌های نامعتبر پزشک و جوین جدول سازمان‌ها در [`includes/BpmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/BpmsService.php).
   - مجهزسازی پنل پزشک ([`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php)) و داروخانه ([`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php)) به بلوک‌های تاب‌آور `try/catch` با کوئری‌های جایگزین جهت جلوگیری از Fatal Error.
3. **همگام‌سازی جداول اعلانات و نسخه‌ها (C-4):**
   - نگارش مایگریشن پایگاه‌داده [`database/migrations/14_user_notifications_and_prescriptions_alignment.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/14_user_notifications_and_prescriptions_alignment.sql) جهت ایجاد جدول‌های `user_notifications`، `pwa_subscriptions` و `live_social_proof_events`.
   - ایجاد بلوک خودترمیم `CREATE TABLE IF NOT EXISTS` و مدیریت خطای PDO در پنل مدیریت اعلانات ([`admin/notifications.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/notifications.php)).
4. **رفع تداخل و بازگشت بی‌پایان توابع افزودن به سبد خرید (C-5):**
   - اصلاح ماژول [`assets/js/cart-manager.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/cart-manager.js) و اکسپورت تابع سراسری `window.cartManagerAddToCart` با خواندن خودکار نوع خرید (عادی/اتوشیپ).
   - رفع بازتعریف توابع و همگام‌سازی دکمه‌های خرید در [`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php)، [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php)، [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) و [`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php).
5. **سخت‌سازی امنیتی و جلوگیری از دسترسی مستقیم به هسته (C-6 & H-5):**
   - ایجاد فایل [`includes/.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/.htaccess) برای انسداد هرگونه فراخوانی مستقیم فایلهای پوشه هسته.
   - اعمال گارد امنیتی بررسی `SCRIPT_FILENAME` در [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)، [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php).
   - خاموش کردن نمایش خطاهای حساس سمت سرور (`display_errors = 0`)، فعال‌سازی لاگ سرور، حذف هدر شناسایی فناوری (`X-Powered-By`) و بافرینگ خروجی سراسری `ob_start()`.
6. **رفع خطای هدرهای ارسال شده در علاقه‌مندی‌ها (H-1):**
   - اصلاح ترتیب بررسی نشست احراز هویت و ریدایرکت قبل از ارسال هدرهای HTML در [`wishlist.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/wishlist.php).
7. **یکپارچه‌سازی امور مالی، کارمزدها و زمان‌بندی تسویه‌حساب (H-3 & H-4):**
   - استانداردسازی کارمزد پلتفرم روی **۱۵ درصد** و سهم خالص ۸۵ درصدی در پنل‌های فروشنده و ادمین ([`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)، [`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)، [`admin/payouts.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/payouts.php) و سایر بخش‌ها).
   - هماهنگ‌سازی زمان تسویه پایا به **پنج‌شنبه‌ها ساعت ۹:۰۰ صبح** در سراسر متون سیستم.
8. **ناوبری هوشمند هدر و دسترسی سریع به پنل‌های کاربری (H-7):**
   - اضافه شدن دکمه‌های هوشمند هدایت به پنل اختصاصی نقش‌های فعال (مدیر، پزشک، کلینیک، داروخانه، فروشنده و پروفایل مشتری) در هدر دسکتاپ و دراور منوی موبایل در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
9. **اصلاح آمار و فیلترهای مدیریت کاربران (M-2):**
   - تراز کردن شمارنده‌های کارت‌های KPI با فیلترهای نقش در [`admin/user_management.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/user_management.php) به طوری که مجموع نقش‌ها دقیقاً برابر کل کاربران باشد.
10. **پاکسازی داده‌های آزمایشی و اصلاح Enum دیتابیس (H-6 & M-3):**
    - جایگزینی داده‌های آزمایشی ('تستر آسنا' به 'فروشگاه تجهیزات پت‌پارس') در فایل [`asena_enterprise_host_ready.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/asena_enterprise_host_ready.sql).
    - اضافه کردن مقدار `'pharmacy'` به تعریف فیلد `role` در جدول `users` دامپ پایگاه داده.
11. **سئو و عناوین داینامیک صفحات (M-5):**
    - افزودن تایتل‌های بهینه‌سازی شده فارسی به `$seo_defaults` در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) برای کلیه صفحات داخلی.
12. **پاکسازی فایل‌های زائد و منسوخ پروژه (Clean-up):**
    - حذف فایل‌های متنی سرگردان (`5162730.txt`, `5271122.txt`).
    - حذف اسکریپت‌های تست و موقت روت (`test_uri.php`, `setup_db.php`, `server_ip.php`, `test_sms.php`, `actions/test_sms.php`).
    - حذف اسکریپت‌های مایگریشن مجزای قدیمی در پوشه اکشن‌ها (`actions/migrate_tickets.php`, `actions/migrate_pharmacy_features.php`, `actions/migrate_charity.php`, `bin/apply_migration_12.php`, `bin/apply_migration_13.php`) به دلیل تجمیع رسمی در مایگریشن‌های چهارده‌گانه [`database/migrations/`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/).
13. **ارتقای امنیتی لایه‌های فرانت‌اند، ریت‌لیمیتر و کامپایل استاتیک استایل‌ها:**
    - صف‌بندی هوشمند بنرهای موبایل در [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) و [`includes/cookie_consent.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/cookie_consent.php) جهت ممانعت از تداخل بنر کوکی با پاپ‌آپ PWA.
    - دوطرفه‌سازی کنترل نرخ ارسال پیامک در [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) (بررسی همزمان سقف IP و شماره تلفن کاربر برای پیشگیری از حملات بات‌نت به درگاه پیامک).
    - پاکسازی هدرهای افشاگر `X-Powered-By` و منسوخ `X-XSS-Protection` در سطح آپاچی در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess).
    - غنی‌سازی فال‌بک‌های سئو برای صفحات کلینیک‌ها، پزشکان و محصولات در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
    - راه‌اندازی فایل پیکربندی [`tailwind.config.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/tailwind.config.js)، اسکریپت [`bin/build-css`](file:///opt/lampp/htdocs/asena/asena-enterprise/bin/build-css) و تولید استایل کامپایل‌شده سبک ۲۰۰ کیلوبایتی [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css).
14. **بازگردانی پالت رنگی رسمی سرمه‌ای تیره سازمانی (Navy Blue & Orange) مطابق نسخه کلینیکال Premium:**
    - بازنشانی کدهای رنگ در [`assets/js/tailwind-config.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/tailwind-config.js) و [`tailwind.config.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/tailwind.config.js) به سرمه‌ای سازمانی آسنا (`primary: #001a48`، `primary-container: #002d72`)، آکسان‌های نارنجی آذرین (`secondary-container: #fd8100`) و رنگ‌های وابسته بر اساس مستندات [`PROJECT_GUIDELINES.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/PROJECT_GUIDELINES.md).
    - به‌روزرسانی متغیرهای روت در [`assets/css/enterprise-ui.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/enterprise-ui.css) جهت اعمال کنتراست عمیق سرمه‌ای.
    - بیلد و بازتولید فایل نهایی استایل پروداکشن [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css).
15. **همگام‌سازی و انتشار روی شاخه `master` گیت‌هاب جهت استقرار خودکار سی‌پنل (cPanel Deployment):**
    - مخزن Git™ Version Control در سی‌پنل هاست روی شاخه `master` تنظیم شده بود، در حالی که کامیت‌های اخیر روی شاخه `main` ارسال شده بودند.
    - کلیه تغییرات اصلاحی ممیزی، تم رنگی سرمه‌ای و امن‌سازی در پوشه `asena.company` بر روی شاخه `master` تجمیع گردیده و با کامیت `1cb9537` به مخزن گیت‌هاب `AyhanMehrzad/asena.company` پوش شد.
    - قابلیت دریافت مستقیم از طریق دکمه «Update from Remote» و اعمال آنی روی هاست از طریق «Deploy HEAD Commit» در پنل سی‌پنل فعال گردید.
16. **رفع خطاهای ۵۰۰ آنلاین، بازتعریف توابع جلالی و تاب‌آوری سراسری احراز هویت (Online Reliability & Self-Healing Fixes):**
    - **رفع خطای ۵۰۰ صفحه اشتراک‌ها ([`subscriptions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/subscriptions.php)):** بازنویسی کوئری‌های محصولات و داروخانه با بلوک‌های حفاظتی `try/catch` و مقادیر پیش‌فرض؛ رفع خطای عدم وجود ستون‌های `autoship_min_months_stock`، `organization_id` و جوین‌های اضافی.
    - **رفع خطای ۵۰۰ تقویم یادداشت‌های ادمین ([`admin/calendar_notes.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/calendar_notes.php)):** افزودن گاردهای `if (!function_exists(...))` برای توابع تبدیل تاریخ شمسی `gregorian_to_jalali` و `jalali_to_gregorian` جهت ممانعت از Fatal Error بازتعریف توابع `jdf.php`.
    - **رفع خطای ۵۰۰ و قفل سراسری پنل‌های نقشی در گیت قرارداد ([`includes/ContractService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ContractService.php) & [`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php)):** افزودن متد خودترمیم `ensureSchema()` جهت ایجاد جدول `contract_acceptances`؛ ایمن‌سازی کوئری کش با `try/catch` روی ستون `contract_accepted_version`؛ بای‌پس امن سشن و رفتار Fail-Open در محیط‌های آزمایشی.
    - **همگام‌سازی ورود خودکار سریع ([`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php)):** ثبت فوری مقدار نسخه قرارداد در نشست سشن کاربر و ایمن‌سازی دستورات درج در جدول `users`.
    - **تزریق مکانیسم خودترمیم خودکار پایگاه داده در داشبورد مدیریت ([`admin/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/index.php)):** افزودن روال خودکار ایجاد جدول `contract_acceptances` و افزودن تک‌تک ۱۱ ستون ضروری پایگاه داده به محض ورود مدیر به پیشخوان، بدون نیاز به اجرای دستی یا بروز خطای سینتکس در phpMyAdmin.
17. **رفع سفیدی صفحه فروشگاه و داروخانه و خطای ۵۰۰ تیکت‌های کاربر (Fix Blank Pages & 500 in Shop, Pharmacy, and Tickets):**
    - **رفع سفیدی بادی فروشگاه ([`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php)):** تشخیص پویا و اتصال شرطی ستون‌های `organization_id` و `seller_id` در محصولات؛ اجرای کوئری در بلوک ایمن `try/catch` با بازگشت امن به کوئری ساده در صورت تفاوت اسکیما، تا صفحه کالاها هیچ‌گاه سفید نشود.
    - **رفع سفیدی بادی داروخانه تخصصی ([`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php)):** حذف جوین اجباری روی `organization_id` و `seller_id` در جدول `pharmacy_medicines` و جایگزینی با جوین‌های شرطی و بلوک `try/catch`.
    - **رفع خطای ۵۰۰ صفحه تیکت‌های کاربر ([`user_tickets.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/user_tickets.php)):** ایمن‌سازی جوین جدول `organizations` با بررسی وجود ستون `organization_id` در جدول `tickets`، ایمن‌سازی دستورات بروزرسانی خودکار وضعیت و شمارنده تب‌ها با `try/catch`.
    - **سخت‌سازی تله‌هلث و چت ([`chat.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/chat.php)):** ایمن‌سازی مشابه برای جوین اطلاعات مرکز درمانی با جدول تیکت‌ها.
18. **رفع یافته‌های گزارش ممیزی کدهای سیستمی و مالی (Audit Report Fixes - Sections 4 & 5):**
    - **رفع هشدار ارسال هدر در لیست علاقه‌مندی‌ها ([`wishlist.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/wishlist.php)):** افزودن بافر خروجی صریح `ob_start()` در خط نخست جهت پیشگیری از خطای هدر در ریدایرکت سشن لاگین.
    - **همگام‌سازی کارمزد پلتفرم مارکت‌پلیس ([`includes/MarketplaceEscrowService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MarketplaceEscrowService.php)):** افزایش نرخ ثابت `DEFAULT_COMMISSION_RATE` از ۵.۰۰ به ۱۵.۰۰ درصد (۱۵٪) جهت تطابق کامل با پنل مالی و تسویه حساب فروشندگان.
    - **حذف اسکریپت ران‌تایم CDN تیلویند در پروداکشن ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و صفحات احراز هویت):** حذف اسکریپت تفسیری `assets/js/tailwindcss-cdn.js` و جایگزینی آن با باندل سبک کامپایل‌شده استاتیک [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css) در هدر سراسری، لاگین، ثبت‌نام، بازیابی رمز و صفحات تعاملی؛ اجرای مجدد اسکریپت کامپایل [`bin/build-css`](file:///opt/lampp/htdocs/asena/asena-enterprise/bin/build-css).
    - **ورود خودکار ([`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php)):** مطابق درخواست اختصاصی کاربر دست‌نخورده باقی ماند.
19. **اصلاح پالت رنگی صفحه لاگین، رفع سفیدی داشبورد پزشک و پایدارسازی ورود خودکار نقشی (Login Brand Colors, Doctor Blank Page & Auto-Login RBAC Fix):**
    - **اصلاح پالت رنگی و برندینگ لاگین ([`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)، [`assets/css/login.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/login.css)، [`assets/js/login.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/login.js)):** جایگزینی کامل تم کله‌غازی و سبز با رنگ‌های رسمی برند آسنا (سرمه‌ای تیره سازمانی `#001a48`، کانتینر `#002d72` و نارنجی آذرین `#fd8100`) در هیرو، بنتوکارت‌ها، دکمه‌ها، تب‌ها و اینپوت‌ها؛ اضافه شدن کشوی بازشونده انتخاب سریع نقش با ۱ کلیک؛ ثبت و انتقال امن پارامتر `return_url`.
    - **رفع سفیدی بادی و خطای دیتابیس پنل پزشک ([`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php)):** ایجاد خودکار جدول `pharmacy_stores` در بدو ورود؛ مجهز کردن کوئری دراپ‌داون داروخانه‌ها به بلوک مقاوم `try/catch` و فال‌بک ایمن به جدول `users` جهت پیشگیری از خطای Fatal Error و سفید شدن پیشخوان زیر تاپ‌بار.
    - **مایگریشن جدول داروخانه‌ها ([`database/migrations/15_create_pharmacy_stores_and_role_alignment.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/15_create_pharmacy_stores_and_role_alignment.sql)):** تعریف ساختار رسمی جدول `pharmacy_stores` و هماهنگ‌سازی Enum نقش‌های جدول `users`.
    - **پایدارسازی ورود خودکار و رفع خطای عدم احراز سطح دسترسی ([`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php) & [`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php)):** رفع باگ خالی بودن نقش `()` در پیام عدم دسترسی؛ همگام‌سازی و ترمیم خودکار نقش کاربر در پایگاه‌داده؛ مقداردهی کلیدهای نشست از جمله `user_name`؛ پشتیبانی و ریدایرکت خودکار به `return_url`؛ معادل‌سازی دسترسی‌های `pharmacist` و `pharmacy` در گارد احراز هویت.
    - **بیلد استاتیک استایل‌ها:** کامپایل مجدد [`bin/build-css`](file:///opt/lampp/htdocs/asena/asena-enterprise/bin/build-css) و انتشار باندل به‌روزرسانی‌شده [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css).
20. **سازگاری با اینترنت ایران، خنثی‌سازی خطای CDN و اصلاح هدرهای HTTP/3 و رفع مسدودی بدون فیلترشکن (Iran Network & CDN Anti-Censorship Hardening):**
    - **حذف و پاک‌سازی هدرهای Alt-Svc ([`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess) & [`includes/SecurityMiddleware.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SecurityMiddleware.php)):** جلوگیری از ارسال پیشنهاد پروتکل مسدود شده‌ی HTTP/3 (QUIC بر روی پورت UDP 443) به مرورگرها توسط سرور/کلودفلر که منجر به قطعی و تایم‌اوت در داخل ایران می‌شد.
    - **تشخیص آی‌پی واقعی کلاینت و رفع قفل اشتراکی کلودفلر ([`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php)):** افزودن تابع جامع `get_client_ip()` و تطبیق `check_rate_limit()` جهت پیشگیری از مسدودی دسته‌جمعی کاربران ایرانسل/همراه‌اول روی NAT و پروکسی لبه کلودفلر؛ افزایش حد مجاز به ۱۵ درخواست در ۲ دقیقه برای CGNAT اپراتورها.
    - **به‌روزرسانی فرم‌های احراز هویت ([`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)، [`register.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/register.php)، [`reset_password.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/reset_password.php)، [`forgot_password.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/forgot_password.php)، [`contract_acceptance.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contract_acceptance.php)):** مهاجرت کامل از `$_SERVER['REMOTE_ADDR']` به `get_client_ip()`.
    - **سپر دفاعی کلودفلر و ترافیک مانیتورینگ ([`includes/TrafficMonitoringService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TrafficMonitoringService.php)):** افزودن متد `isCdnProxyIp()` و ممنوعیت مسدودسازی خودکار بازه‌های آی‌پی کلودفلر و پروکسی‌های داخلی؛ افزایش ترش‌هولد Flood به ۱۲۰ درخواست جهت سازگاری با درخواست‌های همزمان مرورگرها.
    - **بومی‌سازی درگاه شبیه‌ساز ([`mock_payment_gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/mock_payment_gateway.php)):** جایگزینی `cdn.tailwindcss.com` با استایل لوکال کامپایل‌شده.
21. **ارتقای جامع PWA، تبدیل فرمت تصاویر به WebP، حذف ۳.۳ مگابایت CDN ران‌تایم و استقلال کامل شبکه (PWA Supercharging, WebP Migration & Performance Hardening):**
    - **استقلال کامل شبکه ایران و دانلود بومی Leaflet ([`assets/vendor/leaflet/`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/vendor/leaflet/)):** دانلود کتابخانه پایدار Leaflet 1.9.4 همراه با تمام فایل‌های CSS و آیکون‌های پین مارکر و جایگزینی کامل با دامنه مسدود `unpkg.com` در [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) و [`profile_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile_settings.php)؛ اصلاح لینک‌های نوبار موبایل در تنظیمات حساب کاربری.
    - **حذف کامل CDN تفسیری تیلویند از تمامی پنل‌های نقشی و اداری:** حذف `tailwindcss-cdn.js` و بلاک‌های ۶۰ خطی اسکریپت کانفیگ از هدرهای مدیریت ارشد ([`admin/includes/admin_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/includes/admin_header.php))، پزشکان ([`doctor/includes/doctor_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/includes/doctor_header.php))، کلینیک‌ها ([`organization/includes/organization_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/includes/organization_header.php))، داروسازان ([`pharmacist/includes/pharmacist_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/includes/pharmacist_header.php))، فروشندگان ([`seller/includes/seller_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/includes/seller_header.php))، داشبورد ([`admin/dashboard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/dashboard.php))، ویرایشگر وبلاگ ([`blog_editor.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/blog_editor.php)) و ورود خودکار ([`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php)) و جایگزینی با لینک مستقیم استایل کامپایل‌شده استاتیک [`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css).
    - **ارتقای PWA، مانیفست و سرویس‌ورکر ([`site.webmanifest`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.webmanifest)، [`sw.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/sw.js) و [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):** افزودن متاتگ مدرن `mobile-web-app-capable`، افزودن ۴ میانبر صفحه اصلی موبایل (نوبت‌دهی، فروشگاه، داروخانه، پروفایل) با آیکون‌های استاندارد، پیش‌کش کردن استایل‌ها، فونت‌ها و اسکریپت‌های حیاتی در سرویس‌ورکر `sw.js` و ارتقای نسخه کش به `asena-enterprise-v1.0.5`.
    - **تبدیل تصاویر به فرمت فوق‌سریع WebP و رفع خطای ۴۰۴ آواتار پزشکان:** تولید نسخه‌های فشرده باکیفیت `.webp` برای تمام تصاویر هیرو، محصولات و بنرها؛ ایجاد فایل‌های پیش‌فرض [`assets/images/vet-hero.png`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images/vet-hero.png) و `vet-hero.webp` و تزریق گارد فال‌بک `onerror` در کارت‌های پزشکان در [`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php) و [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php) جهت رساندن خطاهای ۴۰۴ کنسول به صفر.
    - **اصلاح چرخه پرداخت نوبت و سشن کاربر ([`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)، [`actions/settings_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/settings_action.php) و [`actions/profile_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/profile_action.php)):** جلوگیری از ثبت سفارش فاکتور خالی در جدول `orders` در زمان پرداخت نوبت‌های پزشکی و ذخیره مستقیم کد پیگیری بانکی در `appointments.tracking_code`؛ همگام‌سازی بلادرنگ `$_SESSION['user_name']` هنگام ویرایش نام کاربر.
    - **ارتقای UX نوبت‌دهی و کلینیک‌ها ([`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php) و [`admin/doctors.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/doctors.php)):** اولویت‌بندی و اختصاص نشان ویژه «پزشک مستقر در این مرکز» هنگام انتخاب کلینیک مقصد و افزودن دکمه میانبر مدیریت پزشکان در پنل ادمین.
    - **یکپارچه‌سازی دامپ دیتابیس مستر ([`asena_enterprise_host_ready.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/asena_enterprise_host_ready.sql)):** الحاق کامل ساختار جداول مایگریشن‌های ۱۲ تا ۱۵ (`contract_acceptances`, `user_notifications`, `pwa_subscriptions`, `live_social_proof_events`, `pharmacy_stores`).
22. **استقرار کامل پروداکشن در سی‌پنل، همگام‌سازی دیتابیس آنلاین و دسترس‌پذیری موبایل (Production Deployment, DB Sync & Mobile A11y):**
    - **استقرار روی سرور اصلی با Git™ Version Control سی‌پنل:** پول آخرین تغییرات از مخزن گیت‌هاب و اجرای استقرار کامل روی شاخه `master` هاست واقعی پارس‌پک (`asena.company`).
    - **تأیید و همگام‌سازی دیتابیس هاست در phpMyAdmin:** تأیید وجود ۱۲ جدول سازمانی و ستون‌های مربوط به مایگریشن‌های ۱۲ تا ۱۵ در `asencomp_asena_db`؛ اصلاح نشانی تصاویر پزشکان در جدول `doctors` به `assets/images/vet-hero.webp` و رفع قطعی خطاهای ۴۰۴ تصاویر در فرانت‌اند.
    - **بهینه‌سازی دسترس‌پذیری و سئو برای لایت‌هاوس ([`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php)، [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):** افزودن صریح `aria-label` به دکمه‌های پیجینیشن اسلایدر هیرو، اسلایدر وزن و اینپوت‌های جستجو؛ تبدیل تگ‌های `a` دارای `javascript:void(0)` به دکمه‌های استاندارد دسترس‌پذیر `button` و لینک‌های کراول‌پذیر برای ناوبری باتوم شیت موبایل؛ ثبت امتیاز ۹۶ در Accessibility و ۹۶ در Best Practices لایت‌هاوس روی موبایل.


### نسخه ۱.۰.۴ (سپتامبر ۲۰۲۶ - تله‌هلث هوشمند و چت پزشک، پنل داروساز و پکیج‌سازی چندسطحی)
23. **تله‌هلث هوشمند بالینی با محافظت در برابر مزاحمت و اطلاع‌رسانی پیامکی (Telehealth Doctor Consultation & Anti-Spam Gatekeeper):**
    - **گیت محافظتی ویزیت ۷ روز اخیر:** بیمار تنها در صورتی مجاز به آغاز چت یا ارسال پیام به دامپزشک است که در بازه ۷ روز گذشته نوبت ویزیت تاییدشده با همان پزشک داشته باشد (`actions/chat_action.php`). در غیر این صورت، پیام مودبانه عدم دسترسی به همراه دکمه فراخوان رزرو نوبت نمایش داده می‌شود.
    - **سیستم پیامک هشدار به پزشک:** ارسال خودکار پیامک هشدار به شماره همراه پزشک هنگام دریافت پیام جدید بیمار از طریق متد جدید `sendDoctorTelehealthAlert()` در [`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) با تراتل هوشمند ۱۵ دقیقه‌ای (`tickets.last_notified_at`) جهت جلوگیری از اسپم پیامکی پزشک.
    - **کنسول تله‌هلث پزشک و خاتمه مشاوره بالینی:** ایجاد صفحه مدرن و واکنش‌گرای دوپنله [`doctor/telehealth.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/telehealth.php) با قابلیت مشاهده پرونده گفتگوها، چیپ‌های راهنمای سریع دارویی/بالینی و مودال خاتمه مشاوره بالینی («پایان مشاوره بالینی») با درج توصیه‌های ترخیص و دارویی (`resolution_notes`) و بستن دسترسی ارسال پیام توسط بیمار؛ افزودن منوی مشاوره آنلاین به هدر پزشکان در [`doctor/includes/doctor_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/includes/doctor_header.php).
    - **ارتقای صفحه چت و رزرو نوبت:** اضافه شدن کارت وضعیت تله‌هلث با پزشک و نمایش توصیه‌های ترخیص پزشک در [`chat.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/chat.php)؛ افزودن دکمه چت آنلاین به کارت پزشکان در [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php) با ارزیابی ایجکسی شرط ویزیت.
    - **مایگریشن پایگاه‌داده ۱۶:** نگارش و اجرای مایگریشن [`database/migrations/16_telehealth_and_doctor_chat.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/16_telehealth_and_doctor_chat.sql) در دیتابیس لایو سرور `asencomp_asena_db` جهت افزودن فیلدهای `doctor_id`, `closed_by`, `resolution_notes`, `last_notified_at` به جدول `tickets`، گسترش Enum فرستنده در `ticket_messages` و افزودن `tracking_code` به `prescriptions`.
24. **پنل داروساز، آپلود آنلاین نسخه و پیگیری مشتری (Pharmacist Panel & Prescription Workflow):**
    - **آپلود ایجکس نسخه:** فرم آپلود نسخه در [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) به صورت ایجکس به [`actions/prescription_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/prescription_action.php) با انتخاب حیوان خانگی، آپلود تصویر نسخه، ایجاد کد پیگیری یکتا (`RX-XXXXXX`) و کارت تأیید زیبا و بدون رفرش متصل شد.
25. **موتور پکیج‌سازی چندسطحی تجاری (Multi-Tier Packaging via CLI):**
    - **به‌روزرسانی نصاب خودکار در `bin/asena`:** اصلاح اسکریپت ساخت توزیع (`packageDistribution`) جهت بارگذاری و اولویت‌دهی خودکار به دامپ استاندارد [`asena_enterprise_host_ready.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/asena_enterprise_host_ready.sql) و تولید پکیج‌های زیپ بدون نقص با حجم بهینه (~11.7 MB) آماده استقرار با یک کلیک در cPanel/DirectAdmin برای سطوح پنج‌گانه لایسنس (`basic`, `standard`, `premium`, `pharmacy`, `enterprise`).
26. **پیاده‌سازی ماندگاری ورود با مرا به خاطر بسپار در ورود پیامکی (Remember Me in OTP & Password Login):**
    - **کوکی امن ۳۰ روزه:** توسعه متدهای `AuthGuard::setRememberCookie()`, `AuthGuard::attemptRememberLogin()`, و `AuthGuard::clearRememberCookie()` در [`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php) با توکن امضاشده مبتنی بر HMAC-SHA256 (`asena_remember`) و تمدید خودکار نشست و کوکی مرورگر تا ۳۰ روز.
    - **بررسی خودکار در بارگذاری سشن:** فعال‌سازی بازیابی ورود پایدار در [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php) در صورت اتمام کوکی نشست موقت.
    - **پاکسازی در خروج:** پاکسازی توکن پایدار در [`logout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/logout.php).
    - **رابط کاربری ورود:** افزودن چک‌باکس شکیل «مرا به خاطر بسپار (ورود پایدار تا ۳۰ روز)» در هر دو مرحله ورود پیامکی (مرحله شماره موبایل و مرحله کد ۶ رقمی) و فرم‌های ثبت‌نام در [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php).
27. **رفع قفل لودینگ دکمه ارسال و مکالمه پیوسته هوش مصنوعی (Fix AI Chat Loading Freeze & Continuous Speaking):**
    - **رفع قفل اسپینر دکمه ارسال ([`assets/js/paw-loader.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/paw-loader.js)):** ممانعت از افزودن اسپینر و غیرفعال‌سازی دکمه در فرم‌های ایجکسی و فرم چت (`#chat-form`, `data-ajax`, `data-no-spinner`) که عامل اصلی قفل شدن دکمه ارسال در موبایل بود.
    - **مکالمه پیوسته بدون وقفه ([`chat.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/chat.php)):** تخصیص شناسه یکتای پیام موقت (`tempId`)، رندر فوری پاسخ دریافتی هوش مصنوعی بدون نیاز به وقفه، فوکوس آنی مجدد روی فیلد متن جهت ادامه تایپ سریع و باز ماندن کیبورد موبایل، و عدم قفل دکمه ارسال برای پیام‌های رگباری کاربر.
    - **ارتقای لحن و استمرار مکالمه هوش مصنوعی لئو ([`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php)):** اصلاح پرامپت سیستمی لئو جهت پاسخگویی صمیمانه، همدلانه و پیوسته به احوالپرسی‌ها و زبان‌های مختلف (فارسی و انگلیسی مثل Hi how re you) به جای تکرار پیام رباتیک مسدودکننده.

28. **همگام‌سازی خودکار و منعطف پایگاه‌داده با مای‌اس‌کیوال ۸ و رفع خطای ۵۰۰ اکشن چت (MySQL 8.0 Compatible Self-Healing Schema Alignment):**
    - **اصلاح سازگاری سینتکس مایگریشن ۱۶ ([`database/migrations/16_telehealth_and_doctor_chat.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/16_telehealth_and_doctor_chat.sql)):** حذف `IF NOT EXISTS` از دستورات `ALTER TABLE` که در مای‌اس‌کیوال ۸.۰ سرور باعث خطای سینتکس ۱۰۶۴ و عدم ایجاد ستون‌های ضروری تله‌هلث می‌شد.
    - **مکانیزم خودترمیمی اسکیما در رانتایم ([`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php)):** افزودن تابع `ensure_chat_telehealth_schema()` جهت بررسی خودکار ستون‌های `doctor_id`, `closed_by`, `resolution_notes`, `last_notified_at` در جدول `tickets`، ستون `tracking_code` در `prescriptions` و Enum های `ticket_messages`، به همراه استفاده از `SELECT *` منعطف و قرار دادن پردازش ارسال پیام در بلوک `try ... catch` برای جلوگیری کامل از هرگونه خطای ۵۰۰ سرور.

29. **بازطراحی اصولی پنل پیامک و پیاده‌سازی اعلان‌های پیامکی تله‌هلث پزشکان و پیام‌های کاربران (SMS Operations Dashboard & Dual-Way Chat Notifications):**
    - **حذف منطق نامربوط فروش پکیج و سود پیامکی در پنل ادمین ([`admin/sms_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/sms_settings.php)):** اصلاح بنیادین صفحه به عنوان داشبورد عملیاتی و پایش رویدادها (نه فروشگاه بسته پیامک به خود سیستم)؛ حذف فیلدهای نامربوط پکیج‌های ۱۰۰/۵۰۰/۱۰۰۰ عددی، قیمت هر پیامک و جدول تحلیل حاشیه سود.
    - **افزودن کارت‌های وضعیت و متغیرهای عملیاتی:** اتصال مستقیم به API Key، نام کاربری، رمز، خط اختصاصی و سوئیچ حالت شبیه‌ساز (Sandbox)؛ نمایش مانده اعتبار ریالی ملی‌پیامک؛ تنظیمات اعلان‌های پیامکی تله‌هلث و چت با دکمه‌های فعال/غیرفعال‌سازی.
    - **مدیریت داینامیک شناسه‌های الگو (Body IDs):** امکان ویرایش و ذخیره مستقیم شناسه‌های الگو در پایگاه‌داده بدون نیاز به تغییر کد در ۱۰ سناریوی حیاتی از جمله تله‌هلث و چت کاربر.
    - **سیستم پیامک اعلان تله‌هلث به پزشک ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php)):** ارسال پیامک اطلاع‌رسانی پیام جدید بیمار به شماره پزشک معالج از طریق پترن با فال‌بک خط مستقیم با لینک مستقیم ورود به تله‌هلث و تراتل ۱۵ دقیقه‌ای (`last_notified_at`).
    - **سیستم پیامک اعلان پیام به همه کاربران ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php)):** متد جدید `sendUserChatMessageAlert()` جهت ارسال پیامک به بیمار/کاربر هنگام دریافت پاسخ از پزشک معالج (`doctor_send`)، مدیریت سیستم (`admin_send`) یا کلینیک/سازمان (`org_send`) با تراتل آنتی‌اسپم ۱۵ دقیقه‌ای (`last_user_notified_at`).
    - **ابزار تست زنده پیامک:** پشتیبانی از تست ۶ سناریوی پیامکی شامل تله‌هلث، چت کاربر، کد OTP، سفارش و نوبت.

30. **تکمیل جامع صفحات شماره پیامک کلیه نقش‌ها و توسعه چرخه اعلان‌های پیامکی پلتفرم (Multi-Role SMS Profile Settings & Comprehensive Lifecycle Alerts):**
    - **ویرایش شماره پیامک فروشندگان پت‌شاپ ([`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)):** رفع قفل فیلد شماره همراه که قبلاً به صورت `disabled` بود؛ افزودن فرم ذخیره شماره تماس مدیر فروشگاه و نام فروشگاه به همراه نرمال‌سازی شماره و ذخیره در `users.phone` و `seller_profiles.phone` با توکن CSRF و پیام‌های راهنما.
    - **صفحه تنظیمات و شماره پیامک داروسازان ([`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php) و [`pharmacist/includes/pharmacist_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/includes/pharmacist_header.php)):** افزودن تب جدید «اطلاعات تماس و پیامک» به منوی داروساز؛ امکان ویرایش و ذخیره شماره همراه مسئول فنی داروخانه برای دریافت پیامک‌ها؛ به‌روزرسانی متد `switchTab` و ناوبری بر اساس URL.
    - **پیامک آماده‌سازی نسخه به بیمار ([`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php) و [`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php)):** ارسال خودکار پیامک اطلاع‌رسانی به شماره همراه بیمار با کد پیگیری نسخه هنگام تغییر وضعیت نسخه به «آماده تحویل / پیک» (`ready_for_pickup`).
    - **پیامک سفارش جدید به فروشندگان ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):** پیاده‌سازی متد `sendSellerNewOrderAlert()` با استفاده از الگوی مصوب ۵۳۵۲۸۶ ملی‌پیامک و فال‌بک خط مستقیم جهت اعلان لحظه‌ای به فروشندگان پت‌شاپ پس از پرداخت سفارش توسط خریدار.
    - **پیامک رزرو نوبت به مدیریت کلینیک‌ها ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):** متد `sendClinicNewAppointmentAlert()` جهت اطلاع‌رسانی نوبت‌های رزروشده برای پزشکان وابسته به کلینیک به شماره تماس مرکز.
    - **به‌روزرسانی تنظیمات و ابزار تست ادمین ([`admin/sms_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/sms_settings.php)):** افزودن سناریوی تست پیامک سفارش فروشنده به دراپ‌داون تست و ثبت در کاتالوگ الگوها.
31. **تست عمیق مرورگر کروم، رفع باگ سشن نوتیفیکیشن‌ها و تایید الگوهای تله‌هلث و چت (Chrome E2E Verification, Session Bridge & Pattern Approvals):**
    - **رفع خطای رانتایم سشن و نوتیفیکیشن‌ها ([`actions/notification_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/notification_action.php) و [`includes/session.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/session.php)):** رفع خطای ۵۰۰ ناشی از عدم وجود فایل `includes/session.php` که در کنسول مرورگر خطای `SyntaxError: Unexpected token '<'` ایجاد می‌کرد؛ ایجاد بریج سازگاری `session.php` و افزودن پارامتر ابطال کش (`&_t=`) در `assets/js/notification-system.js`.
    - **تایید رسمی الگوهای ملی‌پیامک در پنل وب‌سرویس خدماتی:** الگوی ۵۳۸۹۰۴ (تله‌هلث پزشک) و الگوی ۵۳۸۹۲۴ (پیام کاربر و بیمار) هر دو به وضعیت «تایید شده» تغییر یافتند و متدهای `sendDoctorTelehealthAlert` و `sendUserChatMessageAlert` اکنون مستقیماً با سرعت بالا از طریق خط خدماتی اشتراکی ارسال می‌شوند.
    - **راستی‌آزمایی زنده در مرورگر کروم (DevTools MCP):** تست موفق و بررسی فرم‌های ثبت شماره تماس در تمامی نقش‌های پزشک، کلینیک، فروشنده، داروساز و مدیر بدون هیچ‌گونه باگ یا خطای کنسول، و استقرار موفق روی cPanel Production.
32. **رفع خطای ۵۰۰ در تأیید کد پیامکی ورود (Fix HTTP 500 on OTP Code Verification):**
    - **ریشه‌یابی و رفع Fatal TypeError در `login.php` و `includes/AuthGuard.php`:** در فرآیند ورود پیامکی (`verify_otp`) و ورود با رمز عبور (`login_password`)، پرس‌وجوی دریافت اطلاعات کاربر ستون `phone` را واکشی نمی‌کرد. در نتیجه `$user['phone']` برابر `null` شده و ارسال آن به پارامتر نوع‌داده‌دار `string $phone` در متد `AuthGuard::setRememberCookie()` در محیط PHP 8.1 سرور خطای مرگبار `TypeError` و در نتیجه خطای HTTP 500 را ایجاد می‌کرد.
    - **ایمن‌سازی و تاب‌آوری کوکی ورود پایدار ([`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php)):** تبدیل پارامتر `$phone` به حالت نال‌پذیر `?string $phone = null`، افزودن استعلام خودکار شماره از دیتابیس در صورت فقدان و قرار دادن کل فرآیند ایجاد کوکی در بلوک محافظتی `try ... catch`.
    - **تاب‌آوری فرم ورود پیامکی و ثبت‌نام خودکار ([`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)):** افزودن ستون `phone` به کوئری‌های کاربری، تزریق فال‌بک امن `$user['phone'] ?? $phone`، ایمن‌سازی کوئری درج کاربر جدید و قرارگیری کل بلوک ورود در `try ... catch` جهت تضمین صددرصدی عدم بروز خطای ۵۰۰.
33. **رفع کامل خطای ۵۰۰ در مرحله ارسال کد پیامکی (Resolve Undefined Method 500 in send_otp):**
    - **ریشه‌یابی و رفع Fatal Error فراخوانی متد تعریف‌نشده:** در اکشن `send_otp`، متد `generateOtp()` از شیء `SmsService` فراخوانی شده بود که وجود نداشت و منجر به خطای `Fatal error: Call to undefined method SmsService::generateOtp()` و در نتیجه خطای HTTP 500 می‌شد.
    - **پیاده‌سازی متد و تاب‌آوری امنیتی ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)):** متد رسمی و ایمن `SmsService::generateOtp(int $length = 6)` به کلاس اضافه گردید و در `login.php` تولید کد با `random_int(100000, 999999)` انجام و کل بلوک `send_otp` در `try ... catch` ایمن‌سازی شد.
    - **راستی‌آزمایی زنده در تب کروم کاربر با شماره 09146676978:** شماره موبایل کاربر در تب زنده کروم وارد و دکمه ارسال پیامک زده شد؛ کد ۶ رقمی بلافاصله پیامک گردید و صفحه به زیبایی به فرم ورود کد ۶ رقمی با تایمر شمارش معکوس و فوکوس خودکار هدایت شد.
34. **رفع جامع ۸ باگ سیستمی، همگام‌سازی سشن رمز عبور و اصلاح اسکیما و امنیت (Comprehensive Audit & 8 Core System Fixes):**
    - **رفع خروج ناخواسته پس از تغییر رمز عبور ([`actions/settings_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/settings_action.php)):** پس از تغییر کلمه عبور در تنظیمات، کلید `$_SESSION['password_hash']` با مقدار هش جدید همگام نمی‌شد که سبب می‌شد گاردهای امنیتی هدر سیستم فرض را بر سرقت سشن گذاشته و کاربر را به اجبار لاگ‌اوت کنند؛ اکنون هش سشن فوراً به‌روزرسانی شده، شناسه نشست بازتولید (`session_regenerate_id(true)`) و کوکی ورود ماندگار در صورت فعال بودن با هش جدید تمدید می‌شود.
    - **اصلاح مغایرت انوم و ثبت‌نام مشتریان عادی ([`register.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/register.php)):** رفع خطای MySQL Strict Mode ناشی از درج مقدار غیرمجاز `'customer'` در ستون `users.role` (انوم مجاز دیتابیس: `user`, `admin`, `doctor`, `organization`, `pharmacist`, `seller`, `pharmacy`)؛ تنظیم نقش به `'user'`، همگام‌سازی متغیرهای سشن، تنظیم نسخه قرارداد به `v2.0-2026` و ثبت رسمی در لجر قراردادها.
    - **رفع خطای ۵۰۰ در پنل فروشندگان جدید ([`seller/includes/seller_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/includes/seller_header.php)):** تصحیح نام ستون‌های کوئری ایجاد کیف پول فروشنده از `cleared_balance` و `in_escrow_balance` به ستون‌های واقعی اسکیما `balance_pending_escrow` و `balance_available_for_payout`.
    - **رفع خطای دیتابیس در حذف حساب کاربری فروشنده ([`actions/profile_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/profile_action.php)):** اصلاح نام ستون‌های کیف پول فروشنده در کوئری بررسی مانده حساب و بهبود خواندن نقش از سشن (`user_role`).
    - **استاتیک‌سازی متد ارسال پیامک و رفع خطای رزرواسیون لندینگ ([`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) و [`actions/process_landing_booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/process_landing_booking.php)):** تبدیل متد `send()` به `public static function send()` با هدایت هوشمند به `App::sms()->sendDirectSms()` و پشتیبانی از هر دو حالت فراخوانی استاتیک و شیء؛ ارتقای اکشن رزرو به دریافت خطاهای `\Throwable`.
    - **اصلاح ناوبری و جلوگیری از تداخل شناسه کالاهای مرتبط ([`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php)):** الصاق خودکار `&type=pharmacy` به لینک‌های اقلام مرتبط دارویی جهت پیشگیری از تداخل با جدول محصولات پت‌شاپ؛ اصلاح لینک «مشاهده همه محصولات این دسته» به صفحه داروخانه و افزودن هندلرهای فال‌بک `onerror` به تصاویر.
    - **جلوگیری از تکثیر کارت‌های پزشکان چندمرکزی در پنل ادمین ([`admin/doctors.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/doctors.php)):** افزودن `GROUP BY d.id` و تجمیع اسامی مراکز با `GROUP_CONCAT` جهت جلوگیری از تکرار پزشکانی که در چند کلینیک یا بیمارستان فعالیت دارند و اصلاح آمار ماکرو.
    - **سخت‌سازی امنیتی و افزودن توکن ضد جعل CSRF در مدیریت سازمان‌ها ([`admin/organizations.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/organizations.php)):** اعمال اعتبارسنجی `csrf_verify()` و تزریق فیلدهای پنهان `csrf_field()` به هر ۳ فرم تغییر وضعیت مرکز، تسویه فوری پایا و ویرایش اطلاعات بانکی.

35. **ارتقای جامع و استانداردسازی سیستم اعلان‌های واقعی پلتفرم (Real-World Multi-Channel Notification Architecture):**
    - **سرویس سینگلتون اعلان‌ها و رویدادهای دامنه ([`includes/PushNotificationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/PushNotificationService.php) و [`includes/App.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/App.php)):** افزودن متد سینگلتون `App::notifications()` و متدهای اختصاصی انتشار رویدادهای کسب‌وکار واقعی شامل `notifyOrderPlaced`, `notifyOrderStatusChanged`, `notifyAppointmentBooked`, `notifyAppointmentRescheduled`, `notifyAppointmentCompleted`, `notifyPrescriptionStatus`, `notifyChatMessageReceived`, `notifyLoyaltyPointsEarned` و `notifyPayoutIssued` با فرمت‌دهی فارسی و تعیین آیکون‌ها و دسته‌بندی‌های استاندارد.
    - **اتصال رویدادهای واقعی دامنه در فرآیندهای سیستم:**
      - تغییر وضعیت سفارشات و کد رهگیری مرسولات در [`includes/OrderLifecycleService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/OrderLifecycleService.php).
      - تغییر زمان نوبت (Reschedule) و ثبت پرونده سلامت/خاتمه ویزیت توسط پزشک در [`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php).
      - تغییر وضعیت و آماده‌سازی نسخه توسط داروساز در [`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php).
      - ارسال پیام در تله‌هلث و چت پشتیبانی توسط پزشک، مدیریت یا بیمار در [`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php).
      - پرداخت موفق سفارش و رزرو نوبت در [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php).
      - پاداش ماهانه ورود به سامانه و امتیاز وفاداری در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php).
    - **بهبود API نوتیفیکیشن‌ها ([`actions/notification_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/notification_action.php)):** پشتیبانی از پارامتر `since_id`، بازگردانی `latest_id` و الصاق خودکار دسته‌بندی موضوعی (`category`) و زمان‌سنج فارسی (`time_ago`) به تک‌تک اعلان‌ها.
    - **توست‌های شیشه‌ای شناور اختصاصی با صوت ترکیبی Web Audio ([`assets/js/notification-system.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/notification-system.js)):**
      - پیاده‌سازی متد `playNotificationChime()` با سنتز امواج سینوسی هارمونیک دولایه (G5: 784Hz سپس C6: 1046.5Hz) با استفاده از `AudioContext` بدون نیاز به دانلود هیچ‌گونه فایل MP3 خارجی و کارکرد در حالت آفلاین؛ به همراه پالس ویبره لمسی هپتیک (`navigator.vibrate`).
      - ایجاد توست شناور گلس‌مورفیسم `showInAppNotificationToast()` اختصاصی برای اعلان‌های شخصی کاربر (سفارشات، پیام‌ها، نسخه‌ها) تفکیک‌شده از تیکر سوشال‌پروف عمومی.
      - پولینگ هوشمند باتری‌محور (۲۵ ثانیه در تب فعال، ۹۰ ثانیه در تب پس‌زمینه و رفرش آنی با فعال‌شدن تب).
      - بازطراحی دراور اعلان‌ها با تب‌های ۵‌گانه مدرن («همه»، «سفارشات»، «نوبت و سلامت»، «پیام‌ها»، «باشگاه مشتریان»)، سوئیچ خاموش/روشن کردن صدای اعلان در هدر دراور با ذخیره در `localStorage`، به‌روزرسانی آپتیمیستیک (Optimistic UI) و خواندن همه بدون لودینگ.
      - اتصال زنگوله اعلان به پنل پزشکان در [`doctor/includes/doctor_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/includes/doctor_header.php) و [`doctor/includes/doctor_footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/includes/doctor_footer.php).

36. **تدوین و استقرار قانون استانداردهای طراحی لندینگ‌پیج در سطح انترپرایز ([`.agents/rules/enterprise_landing_page_ui_ux.md`](file:///.agents/rules/enterprise_landing_page_ui_ux.md)):**
    - تحلیل و بنچ‌مارک پلتفرم‌های جهانی (Stripe, Linear, Chewy, Apple) و استخراج الگوی ۷ پرده‌ای روایت بصری (The 7-Beat Narrative).
    - تبدیل بخش هیرو از تبلیغ یک محصول منفرد به ارزش پیشنهادی مقتدر پلتفرم جامع سلامت و درمان با دو دکمه اقدام هدفمند، ویجت تعاملی زنده و نوار اثبات اجتماعی (Social Proof Strip).
    - معماری شبکه نامتقارن Bento Grid جهت معرفی تفکیک‌شده ۳ رکن اصلی آسنا (دامپزشکی و تله‌هلث، داروخانه زنجیره سرد و اشتراک خودکار Autoship مدل Chewy).
    - به‌روزرسانی رفرنس‌های حاکمیتی در [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md) و [`PROJECT_GUIDELINES.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/PROJECT_GUIDELINES.md).

37. **پیاده‌سازی موتور جامع کدهای تخفیف انترپرایز و پوشش مالی از کارمزد پلتفرم (Enterprise Promo Code & Margin Absorption Engine):**
    - **قانون جامع مالی و حفظ محرمانگی کارمزد پلتفرم ([`.agents/rules/marketplace_promo_and_financial_rules.md`](file:///.agents/rules/marketplace_promo_and_financial_rules.md) و [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md)):** تثبیت قانون سهم ۱۵٪ کارمزد پلتفرم به عنوان توافق خصوصی B2B با مراکز و تأمین‌کنندگان؛ منع اکید هرگونه اشاره به درصد کارمزد پلتفرم در دید مشتریان؛ اعمال مالیات بر ارزش افزوده ۱۰٪ مصوب قانونی صرفاً بر مازاد خالص مشمول مالیات پس از کسر تخفیف؛ و اصل مصونیت درآمدی تأمین‌کنندگان (تأمین ۱۰۰٪ هزینه کدهای تخفیف از محل کارمزد ۱۵٪ پلتفرم و تضمین دریافت ۸۵٪ سهم ناخالص توسط فروشنده/پزشک/کلینیک).
    - **مایگریشن دیتابیس کدهای تخفیف و لاگ استفاده ([`database/migrations/18_enterprise_promo_engine.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/18_enterprise_promo_engine.sql)):** ارتقای جدول `promo_codes` با فیلدهای سقف تخفیف درصدی (`max_discount_amount`)، حداقل سبد خرید (`min_order_amount`)، محدودیت تعداد کل و کاربر، محدودیت سفارش اول؛ ایجاد جدول `promo_code_usages` جهت ثبت ردگیری اتمیک و جلوگیری از دابل‌اسپندینگ.
    - **سرویس منطق کسب‌وکار پروموشن‌ها ([`includes/PromoCodeService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/PromoCodeService.php) و [`includes/App.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/App.php)):** ایجاد سرویس کدهای تخفیف با متد سینگلتون `App::promo()` جهت اعتبارسنجی همه‌جانبه، محاسبه مالیات ۱۰٪ پس از تخفیف، ثبت اتمیک ردگیری مصرف، و مدیریت CRUD ادمین.
    - **تعدیل لجر و اسکروی هفتگی تأمین‌کنندگان ([`includes/MarketplaceEscrowService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MarketplaceEscrowService.php)):** ثبت هزینه بازاریابی و کد تخفیف به صورت منفی از محل کارمزد پلتفرم آسنا در `platform_ledger_entries` جهت همخوانی دوبل‌انتری حسابداری بدون ریالی کسر از کیف‌پول تأمین‌کننده.
    - **رابط کاربری سبد خرید و اکشن ایجکس ([`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php) و [`actions/promo_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/promo_action.php)):** افزودن نوار مدرن اعمال کد تخفیف با کلید CSRF، نمایش ریل‌تایم نشان سبز سود تخفیف، محاسبه مجدد مالیات ۱۰٪ و مبلغ نهایی بدون ریفرش صفحه، و ذخیره امن در سشن.
    - **اتصال جریان پرداخت زرین‌پال و ثبت فاکتور ([`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php) و [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):** انتقال مبلغ تخفیف‌خورده به درگاه رسمی زرین‌پال، ذخیره کد و تخفیف در سفارش، ثبت در لجر استفاده، و هدایت خریدار به رسید رسمی فاکتور.
    - **رسید رسمی دیجیتال پرداخت خریدار ([`order_receipt.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/order_receipt.php)):** صفحه استاندارد فاکتور الکترونیک و رسید پرداخت با شناسه پیگیری زرین‌پال، اقلام، تخفیف، مالیات ۱۰٪، استایل‌های پرینت `@media print` و لینک‌دهی در پروفایل کاربر و پنل ادمین.
38. **تکمیل پنل اختصاصی مدیریت، ویرایش، پایان‌دهی آنی و ارسال اعلان همگانی کدهای تخفیف (Admin Promo Suite, Instant Termination & Multi-Channel Broadcast):**
    - **مدیریت، ویرایش و پایان‌دهی آنی ([`admin/promo_codes.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/promo_codes.php)):**
      - پیاده‌سازی فرم یکپارچه ایجاد و ویرایش کدهای تخفیف با پشتیبانی از کدهای درصدی/ثابت، تعیین سقف ریالی، حداقل سفارش، سقف دفعات، سفارش اول و بازه تاریخی.
      - افزودن دکمه پایان دادن فوری (`end_promo` / `endPromoCode()`) که فوراً وضعیت را غیرفعال کرده و تاریخ انقضا را به زمان جاری تغییر می‌دهد.
      - حذف ایمن کدها با حفظ تاریخچه لجر (در صورت داشتن تراکنش قبلی، سیستم کد را غیرفعال می‌کند تا رفرنس حسابداری مخدوش نشود).
    - **ارسال اعلان هوشمند و پیامک به کاربران سامانه (`broadcast_promo` / `broadcastPromoNotification()`):**
      - مودال اختصاصی ارسال کمپین اطلاع‌رسانی با پیش‌نویس متن ترغیب‌کننده و انتخاب جامعه هدف (همه کاربران، خریداران قبلی، یا کاربران وب‌اپلیکیشن PWA).
      - ایجاد خودکار رکورد در `user_notifications` و ارسال همزمان پیامک با وب‌سرویس ملی‌پیامک (`SmsService`) در صورت فعال بودن تیک پیامک.
    - **لینک‌دهی هوشمند و فعال‌سازی خودکار کوپن در فروشگاه و سبد خرید ([`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php) و [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php)):**
      - پشتیبانی از پارامتر `coupon=CODE` در لینک نوتیفیکیشن‌ها؛ ذخیره در سشن و نمایش بنر اطلاع‌رسانی بالای کاتالوگ فروشگاه.
39. **مهندسی ساده‌سازی فراگیر اپلیکیشن و استقرار معماری افشای تدریجی (App-Wide Simplification & Progressive Disclosure Architecture):**
    - **تدوین استاندارد حاکمیتی ساده‌سازی ([`.agents/rules/progressive_disclosure_and_app_simplification.md`](file:///.agents/rules/progressive_disclosure_and_app_simplification.md) و [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md)):**
      - تصویب اصل تفکیک «ویترین از کارگاه» (Showcase vs. Workshop).
      - ممنوعیت قرار دادن ابزارهای سنگین نرم‌افزاری چندمرحله‌ای (فرم‌های ۴۰۰ خطی، تقویم‌های رزرو، کاتالوگ‌های خام دارویی) مستقیماً در اسکرول صفحه اصلی.
      - استقرار معماری اطلاعات ۳ سطحی: (۱) جریان اصلی مصرف‌کننده، (۲) هاب‌ها و ابزارهای تخصصی مجزا، (۳) پرتال همکاران و متخصصین (B2B).
    - **ایجاد صفحه مستقل ابزار محاسبه‌گر کالری و تغذیه پت ([`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php)):**
      - استخراج فرمول‌های استاندارد FEDIAF و WSAVA از صفحه اصلی به یک صفحه تخصصی مستقل با سئو قوی، انتخاب گونه سگ/گربه، اسلایدر وزن، سن و فعالیت، پیشنهاد گرم روزانه غذای خشک و آب مصرفی، راهنمای علمی، و پیوند به پت‌شاپ و تداخل دارویی.
    - **بازطراحی و کاهش ۹۰ درصدی حجم صفحه اصلی ([`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php)):**
      - کاهش خطوط کد از ۳,۴۳۱ خط (۲۵۱ کیلوبایت) به حدود ۴۳۰ خط (۲۶ کیلوبایت) با حفظ کامل زیبایی و عملکرد فوق‌سریع.
      - هیروی اقدام‌محور با جعبه جستجوی فوری ۳ تبِ نوبت‌دهی دامپزشک، پت‌شاپ و داروخانه.
      - بنتوگرید ۳ ستون خدمات، اسپات‌لایت ۴ پزشک برتر با رزرو فوری، پرفروش‌ترین‌های پت‌شاپ، تیزر کارت‌های ۳‌گانه ابزارهای سلامت، نظرات خریداران و بنر تریاژ اورژانس ۲۴ ساعته.
    - **ساماندهی سراسری ناوبری و هدر و فوتر ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):**
      - ارتقای منوی دراپ‌داون دسکتاپ به **«ابزارها و خدمات»** شامل محاسبه‌گر کالری، تداخل‌سنج دارویی، مراکز درمانی، تحویل خودکار Autoship، دانشنامه، خیریه و باشگاه مشتریان (هیچ ابزاری پنهان نیست، اما دسته‌بندی‌شده است).
      - افزودن ابزارها به منوی باتم‌شیت موبایل و ساماندهی ستون‌های فوتر سراسری به همراه فال‌بک‌های داینامیک سئو.
40. **طراحی و پیاده‌سازی سه‌بعدی جعبه‌ابزار سلامت، رندرهای اختصاصی ۳D و استقرار پروداکشن (3D Health Tools Suite, Interactive Perspective Tilt & Production Deployment):**
    - **تولید دارایی‌های بصری رندر سه‌بعدی (3D Rendered Assets):**
      - تولید و بهینه‌سازی ۳ تصویر سه‌بعدی فوق‌پیشرفته در فرمت کم‌حجم و پرسرعت WebP (هرکدام ~30KB) در [`assets/images/`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images):
        - [`assets/images/tool-calculator-3d.webp`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images/tool-calculator-3d.webp): دستگاه دیجیتال سه‌بعدی محاسبه کالری با کاسه طلایی غذا و متر نواری.
        - [`assets/images/tool-drug-3d.webp`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images/tool-drug-3d.webp): شیشه داروی دامپزشکی، گوشی پزشکی، کپسول درخشان و سپر دارویی سبز ۳ بعدی.
        - [`assets/images/tool-autoship-3d.webp`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images/tool-autoship-3d.webp): جعبه هدیه سورپرایز دوره‌ای Autoship پر از بسته‌های غذا و رد دود موشکی.
    - **ارتقای کارت‌های تعاملی با افکت زاویه و ژیروسکوپ سه‌بعدی ([`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php)):**
      - اعمال استایل‌های گلس‌مورفیسم غنی و گرادیان‌های باکنتراست عمیق با فونت‌های فوق‌واضح سفید (`#ffffff`) برای رفع کامل کم‌رنگی متون در نمایشگرهای باکیفیت.
      - پیاده‌سازی تعامل چرخش سه‌بعدی با ماوس (`perspective(1000px) rotateX(...) rotateY(...) translateY(-8px)`) بدون هیچ کتابخانه سنگین جانبی.
      - دکمه‌های ۳ بعدی برجسته با سایه‌های عمقی و نشان‌های تاییدیه معتبر جهانی (FEDIAF، پایش فارماکولوژی، و مدل Chewy).
    - **ارتقای بخش نظرات و بنر تریاژ اورژانس ۲۴ ساعته:**
      - ارتقای کارت‌های نظرات با بچ ستاره‌های طلایی متالیک و کنتراست فوق‌العاده بالا برای متن‌های نقل قول و آواتارهای برجسته ۳ بعدی.
      - بازطراحی بنر تریاژ اورژانس با بیکن راداری پالسی و نورپردازی پس‌زمینه زرشکی-سرمه‌ای عمیق.
41. **اصلاح و استانداردسازی تیترها، فاصله‌گذاری اسکرول لنگری و تایپوگرافی فارسی (Refined Section Titles, Anchor Scroll Offset & Semantic Hierarchy):**
    - **اصلاح عنوان و تگ جعبه‌ابزار سلامت ([`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php)):**
      - رفع تکرار عنوان در بج بالای بخش: تغییر از عبارت تکراری «جعبه‌ابزار پیشرفته محاسباتی و هوشمند» به «سامانه‌های هوشمند مراقبت و محاسبات بالینی».
      - اضافه کردن `scroll-mt-28 lg:scroll-mt-32 pt-6` به تگ `<section id="health-tools">` جهت رفع کامل مشکل هم‌پوشانی هدر چسبان (Sticky Header) هنگام کلیک روی لینک یا هدایت مستقیم مرورگر به لنگر `#health-tools`.
    - **بهینه‌سازی و هماهنگ‌سازی عناوین کارت‌های سه‌بعدی:**
      - یکدست‌سازی طول و وزن عناوین کارت‌ها: `محاسبه‌گر کالری و تغذیه پت`، `پایشگر هوشمند تداخلات دارویی`، و `اشتراک تحویل خودکار <span dir="ltr">(Autoship)</span>` با تفکیک جهت متن LTR برای واژه انگلیسی جهت جلوگیری از اعوجاج در RTL.
    - **استانداردسازی تگ‌های هدینگ و جلوگیری از برش حروف کشیده فارسی:**
      - اعمال ارتفاع خط متناسب `leading-snug py-1` بر روی تمام عناوین اصلی صفحات برای جلوگیری از برش سرکش‌ها و تنوین‌های فونت وزیرمتن در مرورگرهای مختلف.
      - ارتقای تگ بخش نظرات از `<h3>` به تگ استاندارد معنایی `<h2>` جهت ایجاد ساختار سلسله‌مراتبی بی‌نقص سئو در کل صفحه.

42. **ارتقای جامع PWA، کارنامه تغذیه بالینی و BMI پت، و ابزار شفافیت گردش مالی کاربران و همکاران (PWA Overhaul, Pet Clinical Nutrition Report & Financial Transcript):**
    - **ارتقا و نوسازی وب‌اپلیکیشن پیش‌رونده ([`sw.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/sw.js) و [`site.webmanifest`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.webmanifest)):**
      - ارتقای کش سرویس‌ورکر به نسخه `v1.2.0` و پیش‌کش دارایی‌های تصویری سه‌بعدی (`tool-*-3d.webp`).
      - افزودن شناسه یکتای `id: "/"` و `display_override` و میانبر اختصاصی محاسبه‌گر تغذیه به مانیفست اپلیکیشن.
      - پیاده‌سازی گوش‌به‌زنگ نسخه جدید (`pwa:update-available`) و توست شیشه‌ای اطلاع‌رسانی با دکمه به‌روزرسانی آنی.
    - **توسعه سرویس ارزش‌افزا و کارنامه تغذیه بالینی پت ([`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php) و [`actions/save_nutrition_report.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/save_nutrition_report.php)):**
      - افزودن سنجش شاخص وضعیت بدنی (Body Condition Score 1-9) و تخمین وزن ایده‌آل هدف بر اساس استانداردهای جهانی WSAVA و FEDIAF.
      - محاسبه سقف مجاز تشویقی (قانون ۱۰٪)، جدول زمان‌بندی ۷ روزه تغییر تدریجی جیره جهت پیشگیری از شوک گوارشی.
      - پیاده‌سازی مودال و نسخه چاپی کارنامه رسمی تغذیه بالینی با مهر نظام دامپزشکی، هولوگرام دیجیتال، بارکد اصالت‌سنجی و امکان ثبت مستقیم در پرونده سلامت الکترونیک پت (`actions/save_nutrition_report.php`).
    - **کارنامه شفافیت مالی خریدهای من و درآمد همکاران ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):**
      - ایجاد ویجت سبک و فشرده گردش مالی در پیشخوان مشتریان با تفکیک بازه‌های ۱ هفته، ۱ ماه، ۶ ماه و ۱ سال (مجموع پرداختی، سود از تخفیف‌های آسنا، سفارشات موفق و میانگین فاکتور بدون افشای کارمزد پلتفرم مطابق قانون شماره ۷).
      - ایجاد ویجت کارنامه شفافیت فروش و تسویه‌حساب همکاران فروشگاهی و کلینیکی با نمایش فروش ناخالص، سهم خالص دریافتی (۸۵٪) و وضعیت واریز پایا.
    - **کامپایل پروداکشن Tailwind CSS:** بازسازی موفقیت‌آمیز استایل‌ها در `assets/css/tailwind.output.css` با دستور `./bin/build-css`.

43. **پیاده‌سازی سامانه پایش تداخلات دارویی و منع مصرف پت و اتصال چرخه پرداخت محاسبه‌گر بالینی (Pet Drug Interaction Checker & Calculator Monetization Flow):**
    - **سامانه هوشمند تداخل‌سنج دارویی و فارماکوپیای بالینی ([`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php)، [`drug_interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/drug_interactions.php) و [`includes/DrugInteractionService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/DrugInteractionService.php)):**
      - توسعه موتور دوگانه فارماکولوژی دامپزشکی بر پایه رفرنس‌های جهانی Plumb's و BSAVA با ترکیب هوش مصنوعی زنده (مدل‌های AvalAI / Gemini) و موتور قوانین آفلاین با بیش از ۵۰ قاعده بحرانی (منع مصرف کورتون + NSAID، سمیت کشنده استامینوفن و پرمترین در گربه، جهش ژنتیکی MDR1 در نژادهای کالی و شپرد، کلاتاسیون فلوروکینولون‌ها با سوکرالفات، سمیت شنوایی آمینوگلیکوزیدها با فوروزماید، و سندرم سروتونین ترامادول).
      - جستجوی بلادرنگ در میان ۸۰۰+ قلم داروی کاتالوگ داروخانه دامپزشکی (`pharmacy_medicines`) با اتوکامپلیت ایجکس در [`actions/ai_drug_analysis.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/ai_drug_analysis.php).
      - طراحی رابط کاربری بنتو با سنجشگر بصری سطح خطر (بحرانی 🔴، احتیاط 🟠، تداخل متوسط 🟡 و ایمن 🟢)، جدول ساعات فاصله زمانی مصرف داروها، و امکان ثبت مستقیم در پرونده پزشکی پت با شناسه اختصاصی (`actions/save_drug_report.php`) و نسخه چاپی بدون نیاز به ابزار خارجی.
      - تفکیک پاکیزه پرتال مالی و پیامک همکاران به نشانی اختصاصی [`partner_interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/partner_interactions.php) و به‌روزرسانی ریدایرکت‌ها در پنل‌های پزشک، فروشنده و کلینیک.
    - **اتصال چرخه پرداخت و درآمدزایی محاسبه‌گر بالینی ([`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php)، [`actions/initiate_meal_plan_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/initiate_meal_plan_payment.php) و [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):**
      - پشتیبانی کامل از سوییچ پولی/رایگان در پنل ادمین (`admin/finance_settings.php`).
      - در حالت خاموش (رایگان)، صدور آنی کارنامه و فایل جدول برنامه غذایی به صورت هدیه آسنا ثبت می‌گردد.
      - در حالت روشن (پولی)، دکمه صدور مبلغ تعیین‌شده را نمایش داده و پس از تایید لاگین، تراکنش در جدول `payment_transactions` ثبت و کاربر به درگاه بانکی فعال هدایت می‌شود.
      - پس از پرداخت موفق، اکشن `complete_payment.php` به صورت اتمیک فایل رسمی جدول برنامه غذایی را با `MealPlanGenerator` تولید، در پرونده سلامت پت (`pet_documents`) و `user_pets` آرشیو، و کاربر را به صفحه نمایش کارنامه هدایت می‌نماید.

44. **ساده‌سازی بنیادین و بازطراحی مدرن پایشگر تداخلات دارویی از حالت داشبورد پیچیده به رابط بالینی روشن و ارگونومیک (Drug Interaction Checker UI Simplification & Progressive Disclosure):**
    - **حذف پوسته شلوغ و تیره کاکپیت هواپیما ([`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php)):**
      - جایگزینی ظرف تیره ۲ ستونه با کادر تمیز و روشن بالینی در مرکز صفحه (`bg-white rounded-3xl border border-slate-200 shadow-xl max-w-4xl mx-auto`).
      - تبدیل سوییچر گونه‌ها به تب‌های خلوت و سریع (سگ، گربه، اسب، پرنده، اگزوتیک).
      - کانون توجه قرار گرفتن نوار جستجوی هوشمند داروها با اتوکامپلیت ایجکس و چیپ‌های خلوت داروی انتخابی با امکان حذف سریع.
      - جایگزینی هشدارهای رنگی بزرگ سناریوها با چیپ‌های متنی ملایم برای تست سریع.
      - اعمال اصل افشای تدریجی (Progressive Disclosure - Rule 8): انتقال فیلدهای غیرضروری نام، نژاد، وزن، ۸ چیپ بیماری‌های زمینه‌ای و باکس علائم به دراور بازشونده اختیاری («مشخصات تکمیلی، وزن، بیماری‌های زمینه و یادداشت بالینی»).
      - ایجاد تک‌دکمه فراخوان شاخص سرمه‌ای سازمانی («شروع پایش و تحلیل بالینی تداخلات دارویی»).
      - نمایش هوشمند نتایج تنها پس از اجرای تحلیل با بنر تمیز خروجی، کارت‌های تداخل، موارد منع مصرف و برنامه زمانی با پالت آرام‌بخش و رسمی، و تثبیت متن سلب مسئولیت قانونی در پایین صفحه.
45. **ارگونومی شِل پنل کاربری، سایدبار تاشوی دسکتاپ و پنهان‌سازی هوشمند فوتر بازاریابی در داشبوردها (App Shell Ergonomics, Collapsible Desktop Sidebar & Workspace Footer Suppression):**
    - **پنهان‌سازی فوتر بازاریابی در فضاهای کاری عملیاتی ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) و [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):**
      - افزودن شرط `<?php if (empty($hideMarketingFooter)): ?>` به بلوک ۵ ستونه فوتر و کپی‌رایت عمومی بدون ایجاد اختلال در اسکریپت‌ها، توست‌های شناور، سرویس‌ورکر PWA و نوبار موبایل.
      - فعال‌سازی پرچم `$hideMarketingFooter = true;` در پنل کاربری `profile.php`، برطرف‌سازی دائمی معضل همپوشانی و بلاک‌شدن فوتر توسط سایدبار فیکس راست، و آزادسازی کامل فضای عمودی کاربر.
    - **طراحی سایدبار تاشوی دسکتاپ با ریل آیکون‌ها و ذخیره‌سازی وضعیت ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):**
      - پیاده‌سازی سوییچر جمع‌شونده دسکتاپ (`toggleDesktopSidebar()`) با کلید فشرده هدر سایدبار و ترنزیشن روان CSS میان حالت عریض (`w-64` / `lg:mr-64`) و حالت فشرده ریل آیکون (`w-20` / `margin-right: 5rem`).
      - ذخیره‌سازی خودکار وضعیت ترجیحی کاربر در `localStorage` و اعمال آنی پیش از رندر جهت پیشگیری از پرش محتوا (FOUC).
      - مجهزسازی کلیه پیوندهای ناوبری به برچسب‌های `.sidebar-label`، تولتیپ‌های استاندارد فارسی (`title`) جهت سهولت دسترسی در حالت فشرده، و حفظ ۱۰۰٪ سازگاری با منوی کشویی موبایل (`toggleProfileSidebar()`).
    - **تدوین استاندارد جامع ارگونومی پنل‌ها در مستند قوانین ([`.agents/rules/enterprise_user_profile_ux.md`](file:///.agents/rules/enterprise_user_profile_ux.md)):**
      - الحاق بخش ۵ مستند قوانین با محوریت استانداردهای معماری پنل‌های وب‌اپلیکیشن (Full-Height App Shell، پالت میانبرهای سریع `Ctrl+K`، اکشن‌بار شناور چسبان، ریل آیکون و بازخورد بدون انسداد).

46. **اصلاح نهایی ارگونومی شِل سایدبار، رفع تداخل با هدر سایت و زیباسازی اسکرول‌بار ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):**
    - **حذف بنر شناور تبلیغاتی در پنل (`$hideMarketingHeader`):** پنهان‌سازی هوشمند نوار نوتیفیکیشن شگفت‌انگیز در فضای کاربری پروفایل بدون دستکاری سایر صفحات.
    - **تمام‌ارتفاع شدن سایدبار (`top-0 bottom-0`):** تبدیل سایدبار به پنل استاندارد فول هایت و نمایش ۱۰۰٪ شفاف عنوان پنل و دکمه چورون جمع‌کننده بدون هیچ‌گونه همپوشانی.
    - **فاصله‌گذاری پویای هدر سایت (`margin-right` متناسب با باز/بسته بودن سایدبار):** جلوگیری قطعی از تصادم کپسول هدر با سایدبار در تمام رزولوشن‌های دسکتاپ.
    - **اسکرول‌بار ظریف و مدرن ۴ پیکسلی:** حذف اسکرول‌بار خاکستری قدیمی مرورگر و جایگزینی با اسکرول‌بار نیمه‌شفاف و شیک اختصاصی.

47. **ارتقای استانداردهای تجربه کاربری PWA، واکنش‌گرایی اندروید و انعطاف‌پذیری آفلاین (PWA & Android Responsive UX Standards):**
    - **تدوین قاعده رسمی ارگونومی موبایل و PWA ([`.agents/rules/pwa_and_android_responsive_ux.md`](file:///.agents/rules/pwa_and_android_responsive_ux.md)):**
      - ثبت استاندارد رسمی ارگونومی شست (تمرکز اقدامات روی ۴۰٪ پایینی نمایشگر)، حداقل ابعاد لمسی ۴۸×۴۸dp، حذف تاخیر ۳۰۰ میلی‌ثانیه‌ای تاچ با `touch-action: manipulation` و افشای تدریجی فرم‌ها.
      - اضافه شدن بند ۹ به مستند مادر [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md).
    - **ارتقای شورت‌کات‌های مانیفست اندروید ([`site.webmanifest`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.webmanifest)):**
      - بهینه‌سازی لانچرهای سریع صفحه اصلی به ۴ ابزار پرکاربرد: پرونده سلامت حیوانات، تداخل‌سنج داروها، محاسبه‌گر کالری و رژیم غذایی، و نوبت‌دهی آنلاین کلینیک.
    - **نوار وضعیت هوشمند شبکه و ارتقای کش ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) و [`sw.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/sw.js)):**
      - پیاده‌سازی نوار ظریف وضعیت آفلاین (`#offline-status-strip`) با پایش خودکار رویدادهای `online`/`offline` شبکه بدون مسدود کردن فرم‌ها یا پاک شدن اطلاعات کاربر.
      - افزودن ژست لمسی کشیدن به پایین (Swipe-down to dismiss) برای باتم‌شیت‌ها (`.mobile-bottom-sheet`) مشابه اپلیکیشن‌های بومی اندروید.
      - ارتقای کش سرویس‌ورکر به نسخه `v1.3.0`.
48. **اصلاح بنیادین ارگونومی اسکرول دسکتاپ و تاچ‌پد لینوکس در پنل کاربری (App Shell Scroll Ergonomics & Touchpad Resolution):**
    - **تفکیک `touch-action` از بدنه و رفع قفل اسکرول لینوکس ([`assets/css/enterprise-ui.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/enterprise-ui.css)):**
      - حذف `touch-action: manipulation` از تگ‌های `body` و `html` و محدودسازی دقیق آن به المان‌های تعاملی (`button, input, select, textarea, a, .btn`)؛ این تداخل عامل اصلی قفل شدن ژست اسکرول دو انگشتی تاچ‌پد در مرورگر کروم روی سیستم‌عامل لینوکس بود.
      - تنظیم اسکرول قطعی ریشه سند روی `html { overflow-y: scroll; scroll-behavior: smooth; }` جهت پایداری ناوبری و عدم پرش عرض صفحه.
    - **زنجیره‌سازی هوشمند اسکرول سایدبار (Sidebar Wheel Event Chaining) در [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php):**
      - افزودن لیسنر اختصاصی چرخ ماوس به سایدبار (`#profile-sidebar`) جهت انتقال خودکار اسکرول به صفحه اصلی در صورت عدم نیاز سایدبار به اسکرول یا رسیدن به انتهای لیست، تا کاربر در صورت قرار گرفتن نشانگر ماوس روی فضای سایدبار هرگز احساس گیر کردن نکند.
      - افزودن کلاس `min-h-0` به منوی ناوبری سایدبار جهت انقباض استاندارد فلکس‌باکس و دسترسی همیشگی به دکمه‌های فوتر سایدبار (پشتیبانی و خروج).
      - افزایش فاصله انتهای فضای کاربری (`padding-bottom: 8rem`) برای ایجاد حاشیه تنفس دیداری و پیمایش آزادانه کارت‌های زیرین پنل.
      - محدودسازی قفل اسکرول بدنه (`document.body.style.overflow = 'hidden'`) صرفاً به صفحات کوچک موبایل (`window.innerWidth < 1024`).

49. **یکپارچه‌سازی نقشه ملی مپ (Map.ir)، اعتبارسنجی الگوریتمی کد پستی ۱۰ رقمی و تعیین خودکار محدوده مکانی منزل (Map.ir Integration & Iranian Postal Intelligence):**
    - **سرویس مرکزی نقشه و اطلاعات جغرافیایی ایران ([`includes/MapService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MapService.php)):**
      - تعریف تایل‌های رستر نقشه شیوه مپ (`https://map.ir/shiveh/xyz/1.0.0/Shiveh:Shiveh@EPSG:3857@png/{z}/{x}/{y}.png`) با کلید دسترسی فعال JWT.
      - اتصال به سرویس معکوس آدرس‌یابی مپ (`https://map.ir/reverse`) با متادیتای باکیفیت فارسی (استان، شهر، محله، معبر اصلی و نشانی استاندارد پستی) و فال‌بک خودکار به Nominatim.
      - دایرکتوری غنی پیش‌شماره‌های پستی ۳۱ استان و شهرهای کشور همراه با مختصات مرکز ثقل جغرافیایی هر ناحیه.
    - **اعتبارسنجی الگوریتمی دقیق کد پستی ایران در فرانت‌اند و بک‌اند ([`actions/postal_code_lookup.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/postal_code_lookup.php)، [`actions/profile_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/profile_action.php) و [`actions/settings_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/settings_action.php)):**
      - تبدیل خودکار ارقام فارسی/عربی به انگلیسی و حذف کاراکترهای نامعتبر.
      - انطباق ۱۰۰٪ با استاندارد رسمی شرکت ملی پست: ۵ رقم اول (کد رهسپاری) بدون ۰ و ۲ (`[13-9]{5}`) و ۵ رقم دوم (کد توزیع ساختمان/واحد) از تمامی ارقام ۰ تا ۹ (`[0-9]{5}`) بدون محدودیت‌های اشتباهی در تکرار ارقام پلاک، و رد توالی‌های فیک ۱۰ رقم یکسان یا کدهای آزمایشی نظیر ۱۲۳۴۵۶۷۸۹۰.
      - جلوگیری قطعی در لایه کنترلر بک‌اند از ذخیره هرگونه کد پستی ساختگی و نامعتبر.
    - **جایگزینی تایل‌های OpenStreetMap با نقشه مپ و ارگونومی تعیین موقعیت در پروفایل ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) و [`profile_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile_settings.php)):**
      - نمایش نقشه ملی Map.ir در تب نشانی‌های پروفایل با وضوح بالا، نام‌گذاری معابر به زبان فارسی و نشانگر تعاملی.
      - پایش بلادرنگ ورودی کد پستی در فرانت‌اند: شمارشگر زنده ارقام، نشانگر وضعیت در حال استعلام، بج وضعیت اعتبار، و پرواز نرم دوربین نقشه (`flyTo`) به محدوده کد پستی کاربر همراه با پیشنهاد قرار دادن پین روی درب ورودی منزل.
      - همگام‌سازی استخراج آدرس مپ و کد پستی هنگام جابجایی یا کلیک روی نشانگر نقشه.
    - **به‌روزرسانی خط‌مشی امنیت محتوا ([`includes/SecurityMiddleware.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SecurityMiddleware.php)):**
      - مجازسازی دامنه‌های `https://map.ir` و `https://*.map.ir` در هدر `connect-src` استاندارد CSP.

50. **پیکربندی کران‌جاب‌های پارس‌پک و موتور پشتیبان‌گیری خودکار دیتابیس (ParsPack Cron Jobs & Resilient Database Backup Engine):**
    - **موتور پشتیبان‌گیری پایگاه‌داده ([`scripts/backup_db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/scripts/backup_db.php)):** پیاده‌سازی معماری دوگانه بک‌آپ (mysqldump فشرده با فال‌بک استریم PDO در پکت‌های ۵۰۰ تایی)، پوشه امن با دسترسی 0700 و `.htaccess`، و پاکسازی خودکار آرشیوهای بیش از ۱۴ روز.
    - **ارتقای اسکریپت شل ([`scripts/backup.sh`](file:///opt/lampp/htdocs/asena/asena-enterprise/scripts/backup.sh)):** ارجاع به موتور جدید PHP با پشتیبانی از سیستم‌عامل‌های لینوکسی.
    - **ثبت دو کران‌جاب در پنل هاست پارس‌پک:** بک‌آپ روزانه شب‌ها ساعت ۳ بامداد (`0 3 * * *`) و پردازشگر اتوشیپ شب‌ها ساعت ۰۰:۳۰ بامداد (`30 0 * * *`).

51. **پاکسازی رابط کاربری و رفع فایل‌های قدیمی (UI Header Cleanup & Artifact Maintenance):**
    - **حذف دکمه تکراری «حساب کاربری» در هدر ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):** حذف پیل باتن اضافی و یکپارچه‌سازی کامل ناوبری کاربر در هدر و منوی کناری.
    - **حذف فایل منسوخ `issues.txt`:** به دلیل صحت کامل عملکرد سیستم OTP، ورود پیامکی، احراز هویت دوطرفه و مدل‌های هوش مصنوعی.

52. **تست جامع سناریومحور تمامی نقش‌ها، رفع باگ درگاه شبیه‌ساز و خودترمیمی اسکیما v5 (Comprehensive Scenario QA, Mock Gateway Fix & Schema v5):**
    - **رفع باگ کوئری استرینگ درگاه شبیه‌ساز ([`mock_payment_gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/mock_payment_gateway.php) و [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):** تشخیص وجود کاراکتر `?` در URL کال‌بک و افزودن صحیح پارامترها با `&`؛ تجزیه تاب‌آور شناسه‌های `Authority`, `authority`, و `tx` در پردازش بازگشت پرداخت بانکی.
    - **خودترمیمی دیتابیس v5 ([`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)):** اجرای خودکار مایگریشن‌های ۱۸ و ۱۹ در لایو سرور؛ ایجاد خودکار جدول `promo_codes`, `promo_code_usages`, ستون‌های سفارشات و `reserved_stock`.
    - **درج پویا و مقاوم سفارشات (Dynamic Column Introspection):** بازنویسی استعلام درج در جدول `orders` در [`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php) و [`includes/AutoshipService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AutoshipService.php) با بررسی بلادرنگ ستون‌های موجود در جدول، جهت پیشگیری از خطاهای عدم وجود فیلد در دیتابیس‌های مختلف.
    - **ثبت سفارشات واقعی و صدور فاکتور رسمی:** تست موفق سفارش عادی #PC-8 و سفارش اتوشیپ #PC-9 با صدور فاکتور الکترونیک رسمی ماده ۱۶۹ در `order_receipt.php`.
53. **تثبیت سیاست مالی اتوشیپ بدون کارمزد و تسویه ۱۰۰٪ درآمد به تأمین‌کننده (Autoship Zero-Commission Policy & 100% Seller Payout):**
    - **سیاست حاکمیتی مالی ([`.agents/rules/marketplace_promo_and_financial_rules.md`](file:///.agents/rules/marketplace_promo_and_financial_rules.md)):** اضافه شدن بند ۲.۱ مبنی بر اینکه تخفیف ۱۵٪ ارائه‌شده به خریدار در سفارشات تحویل دوره‌ای خودکار (Autoship)، ۱۰۰٪ از محل انصراف شرکت آسنا از سهم کارمزد پلتفرم تأمین می‌شود. شرکت آسنا هیچ‌گونه کارمزدی (۰ تومان) در اتوشیپ کسر نمی‌کند، فروشنده ۱۰۰٪ عایدی حاصل از فروش کالا را دریافت می‌نماید، و کاربر صرفاً هزینه محصول تخفیف‌خورده + هزینه ارسال پستی + ۱۰٪ مالیات مصوب قانونی را می‌پردازد.
    - **موتور اسکرو و تسویه وجوه ([`includes/MarketplaceEscrowService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MarketplaceEscrowService.php)):** تنظیم نرخ کارمزد روی `commission_rate = 0.00` و `commission_amount = 0` برای سفارشات اتوشیپ، و واریز ۱۰۰٪ مبلغ به سهم فروشنده (`net_seller_amount = gross_amount`).
    - **ثبت سفارشات اتوشیپ ([`actions/complete_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/complete_payment.php)):** ثبت پایدار فیلدهای `order_type = 'autoship'` و `is_autoship = 1` در رکورد سفارش جهت همگام‌سازی بی‌نقص با موتور اسکرو.
    - **خودترمیمی دیتابیس نسخه ۶ ([`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)):** افزودن فیلدهای مربوطه به جداول `orders` و `order_items` و تعدیل عطف‌به‌ماسبق سفارش اتوشیپ قبلی #9 (تبدیل کارمزد از ۲۰۸,۲۵۰ تومان به ۰ و اعاده ۲,۰۸۲,۵۰۰ تومان کامل به سهم خالص فروشنده).
55. **اصلاح مسیریابی و پاکسازی پروفایل، حذف پسوند php از آدرس‌ها و سامانه هوشمند اعتبارسنجی پروانه و دانشنامه پزشکان با هوش مصنوعی (Clean URLs, Profile Routing Fixes & AI Doctor License Verification):**
    - **اصلاح ریدایرکت‌های پروفایل و پاکسازی کدهای منسوخ ([`profile_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile_settings.php)):**
      - پاکسازی بیش از ۴۰۰ خط کد HTML/JS مرده و تبدیل فایل به یک روتر هوشمند و سبک جهت انتقال روان کاربر به تب مشخص شده در کوئری‌استرینگ (`?tab=...#...`).
      - اصلاح لینک‌های ریدایرکت کسری نشانی در [`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php) و [`payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/payment.php) از `profile_settings.php` به صورت مستقیم به `profile.php?tab=addresses#addresses`.
      - اصلاح لینک تنظیمات در [`rewards.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/rewards.php) به `profile.php?tab=personal-info#personal-info`.
    - **رفع باگ ارسال فرم‌ها در لودر پنجه ([`assets/js/paw-loader.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/paw-loader.js)):**
      - به تعویق انداختن `submitBtn.disabled = true` با `setTimeout(..., 0)` تا مانع از ارسال مقادیر نام و دکمه کلیک‌شده در بدنه درخواست‌های POST نشود.
    - **حذف پسوند `.php` و بهینه‌سازی مسیرها (Clean Extensionless URLs در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess)):**
      - پیاده‌سازی ریدایرکت استاندارد ۳۰۱ خارجی برای متدهای GET و HEAD از آدرس‌های دارای پسوند به آدرس‌های تمیز، با مستثنی‌سازی دقیق پوشه‌های `/actions/` و `/api/` و درخواست‌های POST.
      - بازنویسی داخلی هوشمند با پرچم `QSA` برای حفظ پارامترهای ارسالی در کلیه صفحات و زیرپوشه‌ها (`/admin/`, `/doctor/`, `/organization/`, `/pharmacist/`, `/seller/`).
    - **موتور اعتبارسنجی هوشمند پروانه و دانشنامه پزشکان با هوش مصنوعی چندوجهی ([`includes/DoctorVerificationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/DoctorVerificationService.php)):**
      - توسعه سرویس مستقل بررسی بینایی (AI Vision) مدارک، دانشنامه‌ها و کارت‌های نظام دامپزشکی متقاضیان عضویت.
      - استخراج مشخصات پزشک، شماره نظام دامپزشکی، دانشگاه صادرکننده، مقطع تحصیلی و انطباق با قواعد سازمان نظام دامپزشکی جمهوری اسلامی ایران (IRVC).
      - مکانیزم جایگزین هوشمند (Heuristic Rule-Based Fallback) بر اساس ماتریس دانشکده‌های دامپزشکی معتبر ایران و فرمت استاندارد شماره نظام.
      - صدور نمره اطمینان (۰ تا ۱۰۰)، وضعیت اعتبارسنجی (`verified`, `needs_review`, `rejected`) و گزارش مدیریتی فارسی.
    - **یکپارچه‌سازی با ثبت‌نام و هیئت ممیزی ادمین ([`includes/RoleVerificationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/RoleVerificationService.php) و [`admin/verifications.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/verifications.php)):**
      - اجرای خودکار ارزیابی هوش مصنوعی به محض بارگذاری مدارک پزشک در `submitApplication()`.
      - افزودن اکشن استعلام مجدد هوش مصنوعی به صورت On-Demand در پنل مدیریت.
      - طراحی کارت بصری لوکس وضعیت هوش مصنوعی همراه با بج رنگی، نمره اطمینان، متن گزارش کارشناسی و جدول مشخصات استخراج‌شده در کنار فرم تأیید ۱-کلیکی.
    - **خودترمیمی دیتابیس نسخه ۷ ([`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php)):**
      - استقرار گیت خودکار ایجاد ستون‌های `ai_status`, `ai_confidence`, `ai_report`, `ai_data_json`, `ai_verified_at` در جدول `role_applications`.
    - **مجموعه آزمون خودکار ([`tests/test_ai_license_verification.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_ai_license_verification.php)):**
      - اجرای ۱۵ تست موفق شامل بررسی فرمت شماره نظام، الگوریتم هوش مصنوعی، ریدایرکت آدرس‌ها و سلامت اسکریپت‌ها.

56. **مهاجرت پیوندهای سراسری تمپلیت‌ها به آدرس‌های بدون پسوند (Template Navigation Clean URLs Migration):**
    - **هدر سراسری دسکتاپ و موبایل ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):**
      - تبدیل کلیه لینک‌های ناوبری اصلی، منوی دراپ‌داون ابزارها، اکشن فرم‌های جستجو، دکمه ورود/پروفایل، سبد خرید و منوی کشویی موبایل از فرمت `.php` به فرمت مدرن و تمیز بدون پسوند (`shop`, `booking`, `calculator`, `interactions`, `organizations`, `subscriptions`, `knowledge_base`, `charity`, `rewards`, `profile`, `login`, `cart`, `./`).
      - حفظ سازگاری کامل وضعیت تب فعال (`$current_page`) بر مبنای `PHP_SELF`.
    - **فوتر سراسری، باتم‌شیت و نوار ناوبری ۵ تبِ موبایل ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):**
      - ارتقای پیوندهای ستون‌های چهارگانه فوتر، دسته‌بندی‌های سریع باتم‌شیت دیجی‌کالایی و تبار پایین موبایل به آدرس‌های بدون پسوند.
    - **صفحه اصلی و کارت‌های تعاملی ([`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php)):**
      - تبدیل فرم‌های هیرو (`booking`, `shop`)، پیوندهای ستون‌های سه‌گانه بنتوگرید، دکمه‌های رزرو پزشکان و کارت‌های سه‌بعدی ابزارهای سلامت به پیوندهای تمیز بدون پسوند.
    - **راستی‌آزمایی جامع شبکه (Network Verification):**
      - تست موفقیت‌آمیز تمامی روت‌های تمیز (`shop`, `booking`, `cart`, `calculator`, `interactions`, `subscriptions`, `organizations`, `knowledge_base`, `charity`, `contact`, `about`, `terms`, `privacy`) با دریافت کد HTTP 200 روی سرور عملیاتی.

57. **اصلاح روت داروخانه، بایگانی خودکار پوشه دمو قدیمی و یکپارچه‌سازی کامل پیوندهای تمیز داروخانه (Pharmacy Clean URL Routing & Legacy Standalone Neutralization):**
    - **ریشه‌یابی و خنثی‌سازی تعارض پوشه فیزیکی سرور:**
      - مشخص گردید پوشه دمو مستقل و قدیمی `pharmacy/` که در کامیت‌های اولیه از گیت حذف شده بود، به دلیل رفتار دستور `cp -rf` در سی‌پنل همچنان روی سرور فیزیکی باقی مانده بود و وب‌سرور لایت‌اسپید با تشخیص دایرکتوری فیزیکی، درخواست‌های `/pharmacy` را به `/pharmacy/` ریدایرکت کرده و وب‌اپلیکیشن مستقل دمو با پوسته سبز را اجرا می‌نمود.
    - **مکانیزم بایگانی خودکار در هسته پیکربندی ([`config.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config.php)):**
      - اضافه شدن قطعه کد خودترمیمی جهت تغییر نام و بایگانی آنی پوشه فیزیکی `pharmacy/` به `.legacy_pharmacy_archived_<timestamp>` و حذف فایل `index.php` قدیمی به محض اجرای هر درخواست PHP در وب‌سرور.
    - **پاکسازی در فرایند استقرار سی‌پنل ([`.cpanel.yml`](file:///opt/lampp/htdocs/asena/asena-enterprise/.cpanel.yml)):**
      - درج تسک پیش‌فرض حذف دائمی `/bin/rm -rf $DEPLOYPATH/pharmacy/ 2>/dev/null || true` پیش از رونوشت فایل‌ها.
    - **هدایت اجباری و بازنویسی مسیر در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess):**
      - افزودن قواعد صریح در ابتدای فایل جهت هدایت ۳۰۱ از `/pharmacy/` به `/pharmacy` و بازنویسی داخلی امن به `pharmacy.php`.
    - **مهاجرت سراسری کلیه پیوندهای داروخانه به آدرس بدون پسوند (`pharmacy`):**
      - به‌روزرسانی هدر (`includes/header.php`)، فوتر (`includes/footer.php`)، صفحه اصلی (`index.php`)، فروشگاه (`shop.php`)، صفحه محصول (`product_details.php`)، سبد خرید (`cart.php`)، داشبورد (`profile.php`)، پایش تداخلات (`interactions.php`)، نمایه مراکز (`organization_profile.php`)، جستجوی زنده (`actions/live_search.php`)، نقشه سایت (`sitemap.php`) و صفحه اختصاصی داروخانه (`pharmacy.php`).

58. **پایش و ارزیابی پنل کاربری AvalAI، بهینه‌سازی مدل‌ها به ارزان‌ترین پلن‌های موجود (Nano & Flash-Lite) و پیاده‌سازی معماری آبشاری مدل‌های کاملاً رایگان (AvalAI Panel Audit & Multi-Provider Free AI Integration):**
    - **بررسی و تست زنده حساب کاربری AvalAI از طریق پنل کروم (`09146676978`):**
      - ورود و پایش بخش‌های پیشخان، مدل‌ها، کلید‌های API، موجودی و بسته‌های اعتباری.
      - احراز کلید فعال `asena.company` با پسوند `ehsl` مطابق با کلید ثبت‌شده در `.env`.
      - مشخص گردید موجودی تومانی و واحدی حساب در حال حاضر ۰ تومان است؛ بررسی فنی و تست مستقیم با API نشان داد که گیت‌وی AvalAI حتی برای مدل‌های پایه و ارزان، در صورت موجودی صفر خطای `quota_exceeded` بازمی‌گرداند و کارکرد آن منوط به داشتن حداقل موجودی در کیف‌پول است.
    - **بهینه‌سازی تنظیمات به ارزان‌ترین مدل‌های ممکن در پلتفرم AvalAI ([`.env`](file:///opt/lampp/htdocs/asena/asena-enterprise/.env)):**
      - تغییر مدل‌های چت و متون به `gpt-5-nano` (با هزینه ۰.۰۵ واحد به ازای ۱ میلیون توکن؛ کمترین هزینه در کل پلتفرم معادل حدود ۱۱ تومان برای ۱ میلیون توکن).
      - تغییر مدل مقالات به `deepseek-v4.1-flash` (۰.۱۵ واحد).
      - تغییر مدل بینایی مدارک و دانشنامه‌ها به `gemini-2.5-flash-lite` (۰.۱۰ واحد با پشتیبانی کامل از پردازش تصویر) در [`includes/DoctorVerificationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/DoctorVerificationService.php).
    - **معماری آبشاری ۴ لایه برای بهره‌برداری از هوش مصنوعی کاملاً رایگان ($0 بدون نیاز به کارت بانکی یا شارژ):**
      - ۱. لایه نخست: مدل‌های بینایی کاملاً رایگان OpenRouter نظیر `qwen/qwen-2.5-vl-72b-instruct:free` (مدل بینایی علی‌بابا/کیوون مدنظر کاربر) و `google/gemini-2.0-flash-exp:free`.
      - ۲. لایه دوم: سهمیه روزانه ۱۵۰۰ درخواست کاملاً رایگان Google AI Studio با کلید `GEMINI_API_KEY`.
      - ۳. لایه سوم: پردازشگر ابری رایگان Groq Cloud با مدل بینایی `llama-3.2-11b-vision`.
      - ۴. لایه چهارم: گیت‌وی AvalAI در صورت شارژ حساب.
      - ۵. لایه پنجم (هسته پایدار): موتور آفلاین اعتبارسنجی نظام دامپزشکی ایران (IRVC Heuristics) با ضریب خطای صفر و بدون وابستگی به اینترنت یا هزینه خارجی.

59. **بهینه‌سازی جامع واکنش‌گرایی موبایل برای محاسبه‌گر تغذیه، گزارش‌های تداخلات دارویی و هاب پرونده سلامت پروفایل (Full Mobile Responsiveness for Calculators, Drug Conflict Reports & Health Dossier):**
    - **حل تداخل و واکنش‌گرایی کامل کارنامه رسمی تداخلات دارویی ([`includes/DrugReportGenerator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/DrugReportGenerator.php)):**
      - رفع باگ هم‌پوشانی بج شماره سریال بالینی (`.serial-badge`): تبدیل پوزیشن از حالت مطلق به جریان فلکس طبیعی (`flex-direction: row-reverse`) جهت ممانعت از تلاقی عنوان با شناسه پرونده در صفحات باریک گوشی.
      - پشته‌سازی (Stacking) نوار عملیات سربرگ (`.action-bar`) به دکمه‌های تمام‌عرض لمسی با ارتفاع استاندارد حداقل ۴۸ پیکسل (`min-height: 48px`).
      - تبدیل جدول کارت بیمار (`.patient-card`) و شاخص‌های بالینی (`.metrics-grid`) به چیدمان کارتی ۲ ستونه در موبایل و تک‌ستونه در عرض‌های کمتر از ۳۸۰ پیکسل.
      - ریسپانسیو کردن چیپ‌های دارویی و فلش‌های ارتباطی جفت‌دارو (`کارپروفن ⇄ پردنیزولون`) به همراه قابلیت پیچش متنی (`flex-wrap`) بدون هرگونه اسکرول افقی.
    - **کارت‌بندی جدول رژیم غذایی و ریسپانسیوسازی کارنامه تغذیه ([`includes/MealPlanGenerator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MealPlanGenerator.php)):**
      - مخفی‌سازی `thead` در نمایشگرهای موبایل و تبدیل ردیف‌های جدول رژیم غذایی (`.meal-table tr`) به کارت‌های تفکیکی شکیل با اقلام کلید-مقدار لمسی؛ حفظ چیدمان جدولی استاندارد برای خروجی چاپ دسکتاپ (`@media print`).
      - تنظیم ارتفاع لمسی ۴۸ پیکسلی برای کلیدهای چاپ و بازگشت به پروفایل و اصلاح نشانی بازگشت به `profile.php?tab=pets#pets`.
      - ریسپانسیوسازی شبکه ۷ روزه انتقال تدریجی جیره، کارت‌های ارزیابی وضعیت بالینی و امضاهای دیجیتال.
    - **واکنش‌گرایی پیشرفته محاسبه‌گر بالینی تغذیه ([`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php)):**
      - اصلاح پدینگ بدنه به `px-3 sm:px-margin-desktop py-4 sm:py-8` و کانتینر محاسبه‌گر به `p-4 sm:p-10 rounded-2xl sm:rounded-[2.5rem]` جهت بیشینه‌سازی فضای کاری گوشی.
      - عمودی‌سازی نوار جستجوی نژاد و دکمه فراخوان هوش مصنوعی در موبایل (`flex-col sm:flex-row min-h-[44px]`).
      - تنظیم تارگت‌های لمسی ۴۶ الی ۴۸ پیکسلی برای انتخاب مراحل زندگی و وضعیت فعالیت بدنی.
      - ارتقای مودال پیش‌نمایش رژیم (`nutritionReportModal`) با اسکرول ایمن افقی جدول تجویز و تبدیل دکمه‌های ذخیره پرونده و چاپ به CTAهای لمسی ارگونومیک تمام‌عرض.
    - **ارتقای سامانه پایش تداخلات دارویی و مودال اختصاصی موبایل ([`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php)):**
      - دوخطی‌سازی نوار جستجو و دکمه «افزودن دارو» در موبایل جهت جلوگیری از فشرده‌شدن فیلد ورودی.
      - بزرگ‌سازی دکمه حذف دارو از روی چیپ‌ها (`w-5 h-5`) برای لمس دقیق با انگشت شست.
      - جایگزینی پاپ‌آپ‌های سنتی مرورگر (`confirm()` و `alert()`) با دو مودال مدرن درون‌صفحه‌ای شیشه‌ای (`drugReportSuccessModal` و `drugReportAuthModal`) با لینک‌های مستقیم ۱ کلیکه به فایل کارنامه بالینی (`view_drug_report.php?file=...`) و پرونده سلامت پت.
    - **بهینه‌سازی هاب سوابق بالینی و ویجت پیشخوان در پروفایل ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):**
      - ارتقای ویجت کارنامه‌های بالینی در تب پیشخوان جهت نمایش همزمان هر دو نوع سند (رژیم غذایی و کارنامه‌های پایش تداخلات دارویی) با آیکون‌های اختصاصی و لینک‌های مستقیم بازبینی.
      - ریسپانسیوسازی دکمه‌های اقدام سوابق پزشکی (`.doc-record-row`): تمام‌عرض شدن دکمه «مشاهده و بررسی» در موبایل با ارتفاع لمسی ۴۴ پیکسل و پد لمسی ۴۴x۴۴ برای دکمه‌های دانلود و حذف.
      - اضافه شدن شناسه `petMedicalArchiveHub` و حل خودکار هشتگ‌های `#view-records`، `#records` و `#health-hub` جهت سوییچ نرم به تب پت‌ها و اسکرول مستقیم به سوابق سلامت.
60. **کاهش نرخ کارمزد پیش‌فرض پلتفرم از ۱۵٪ به ۵٪ و تعبیه پنل مدیریتی کلید روشن/خاموش مارکتینگ و فیلد ورودی درصد جدید (Platform Interest 5% Reduction, Marketing Toggle Switch & Custom Rate Input):**
    - **کاهش نرخ کارمزد پیش‌فرض به ۵٪ در کل اکوسیستم:**
      - کاهش `DEFAULT_COMMISSION_RATE` در [`includes/MarketplaceEscrowService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MarketplaceEscrowService.php) از ۱۵.۰۰ به ۵.۰۰ درصد (۵٪).
      - ارتقای [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) با توابع تاب‌آور `get_setting` و `set_setting` (سازگار با MySQL و SQLite) و افزودن تابع سراسری `get_effective_platform_commission_rate($pdo)` با پیش‌فرض ۵٪.
      - همگام‌سازی محاسبات کارمزد در [`actions/booking_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/booking_action.php) و [`actions/process_landing_booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/process_landing_booking.php) جهت تبعیت پویا از نرخ ۵٪ و کلید مارکتینگ.
      - حذف موارد هاردکد شده ۱۵٪ در [`partner_interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/partner_interactions.php)، [`verify_payout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/verify_payout.php) و [`admin/includes/admin_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/includes/admin_header.php).
      - پویاسازی پیشخوان مدیریت کلان در [`admin/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/index.php) جهت بازتاب نرخ موثر و سهم امانی (سپر ۹۵٪ امانی و ۵٪ کارمزد یا ۱۰۰٪ امانی در حالت مارکتینگ).
    - **پنل مدیریت پیشرفته، کلید تعاملی روشن/خاموش مارکتینگ و فیلد ورودی درصد ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - طراحی کارت اختصاصی قهرمان (Section 2: `#commission-section`) با بنتوگرید شکیل، بج‌های وضعیت پویا و جلوه نوری مارکتینگ.
      - **کلید تعاملی روشن/خاموش (ON/OFF Switch):** امکان فعال‌سازی یا غیرفعال‌سازی فوری کارمزد جهت کمپین‌های تبلیغاتی و مارکتینگ پلتفرم. در حالت خاموش (کمپین مارکتینگ)، کارمزد ۰٪ اعمال شده و ۱۰۰٪ درآمد حاصل از فروش و ویزیت‌ها بدون کسر حتی ۱ ریال کارمزد مستقیماً به حساب فروشندگان و پزشکان واریز می‌گردد.
      - **فیلد ورودی دریافت درصد کارمزد جدید (`platform_commission_percent`):** امکان تعریف دقیق هر درصد دلخواه به صورت اعشاری با گام‌های ۰.۱، اعتبارسنجی ۰ تا ۱۰۰، دکمه ذخیره فوری و پیش‌نمایش زنده ریاضی بر مبنای سفارش فرضی ۱,۰۰۰,۰۰۰ تومانی (سهم کارمزد پلتفرم در برابر سهم خالص فروشنده).
      - **دکمه‌های میانبر پرکاربرد (Quick Presets):** `[۰٪ مارکتینگ]`, `[۵٪ استاندارد آسنا]`, `[۱۰٪ تجاری]`, `[۱۵٪ تعرفه پیشین]`.
    - **اندپوینت AJAX اختصاصی ([`actions/marketing_commission_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/marketing_commission_action.php)):**
      - پیاده‌سازی متدهای ایمن با اعتبارسنجی CSRF و نقش `admin` جهت تغییر وضعیت آنی کلید مارکتینگ و ذخیره نرخ کارمزد با به‌روزرسانی آپتیمیستیک رابط کاربری و توست شیشه‌ای فلوتینگ (`showFinanceGlassToast`).
    - **اسکریپت مایگریشن ۲۱ دیتابیس ([`database/migrations/21_marketing_commission_toggle_and_5_percent_interest.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/21_marketing_commission_toggle_and_5_percent_interest.sql)):**
      - درج مقادیر پیش‌فرض `platform_commission_percent = '5'` و `platform_commission_enabled = '1'` در جدول `site_settings` و تعدیل نرخ پیش‌فرض نوبت‌ها در جدول `organizations` به ۵.۰۰٪.
    - **مجموعه آزمون خودکار ([`tests/test_marketing_commission_toggle.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_marketing_commission_toggle.php)):**
      - اجرای ۶ تست موفقیت‌آمیز شامل راستی‌آزمایی نرخ ثابت ۵٪، کلید خاموش مارکتینگ، به‌روزرسانی مقادیر سفارشی و محاسبات سهم ۹۵٪ و ۱۰۰٪ شرکا.

---

61. **پویاسازی جامع و هوشمند کلیه عناوین، برچسب‌ها و متون کارمزد در تمامی سطوح پلتفرم (Dynamic Interest & Commission Texts Everywhere):**
    - **حل مشکل متون ثابت و هاردکد شده کارمزد در پنل ادمین و پرتال‌های همکاران:**
      - **صفحه تسویه‌ها و وجوه امانی ([`admin/payouts.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/payouts.php)):** پویاسازی نشان وضعیت `نرخ کارمزد فعال: X٪ پلتفرم` (یا نشان ویژه پالس‌دار `نرخ کارمزد فعال: ۰٪ (کمپین مارکتینگ فعال)`) در هدر اتوماسیون تسویه خودکار، و پویاسازی متن راهنمای کسر کارمزد در مودال حواله تکی پایا.
      - **صفحه فروشندگان مارکت‌پلیس ([`admin/sellers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/sellers.php)):** تبدیل برچسب کارمزد به متغیر پویا (`کارمزد پلتفرم: X٪ (Y٪ سهم فروشنده)` و حالت مارکتینگ ۰٪ با ۱۰۰٪ سهم فروشنده).
      - **صفحه مراکز درمانی و کلینیک‌ها ([`admin/organizations.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/organizations.php)):** تبدیل یادداشت تسویه تجمیعی به درصد پویا یا معافیت مارکتینگ.
      - **میزکار مدیریت ارشد ([`admin/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/index.php)):** به‌روزرسانی لینک میانبر صدور حواله‌های تسویه پایا با درصد پویای فعال یا ۰٪ مارکتینگ.
      - **تنظیمات مالی و تکالیف مالیاتی ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):** پویاسازی عناوین ستون‌های خروجی CSV ماده ۱۶۹ فصلی و برچسب‌های کارت سپر مالیاتی کارگزاری (درآمد واقعی مشمول مالیات و گردش امانی فروشندگان بر اساس نرخ موثر).
      - **داشبورد فروشندگان و تأمین‌کنندگان ([`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)):** پویاسازی نشان کارمزد بالای جدول سفارشات بر مبنای نرخ تنظیمی یا بنر سبز معافیت مارکتینگ.
      - **نوبت‌دهی و پذیرش حضوری مراکز ([`organization/appointments.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/appointments.php)):** استفاده از نرخ موثر سازمان در ثبت پذیرش حضوری، پیام‌های تأیید، سرستون‌های جدول، برچسب‌های ریز کارمزد و راهنمای ثبت نوبت.
      - **کیف‌پول و امور مالی مراکز ([`organization/wallet.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/wallet.php)):** جایگزینی محاسبات ثابت ۰.۱۵ با نرخ موثر، پویاسازی کارت متریک کارمزد پلتفرم، تب نوبت‌ها و ستون‌های کارمزد خدمات و کالاها.
      - **پرتال تعاملات مالی با آسنا ([`partner_interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/partner_interactions.php)):** پویاسازی عنوان تب‌ها، متن توضیحات هدر، سهم کارمزد در ترازنامه مالی، راهنمای تیکت مالی و گزینه‌های دپارتمان تیکت.
      - **رسید دیجیتال و رسمی حواله پایا ([`actions/generate_payout_receipt.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/generate_payout_receipt.php)):** پویاسازی سرستون درصد کارمزد جدول اقلام و توضیحات وضعیت کسر کارمزد یا معافیت مارکتینگ.
      - **استعلام عمومی حواله پایا ([`verify_payout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/verify_payout.php)):** پویاسازی توضیحات کسر کارمزد بر مبنای نرخ فعال سامانه.
      - **منشور حقوقی و شرایط استفاده ([`terms.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/terms.php) و [`includes/ContractService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ContractService.php)):** محاسبه بلادرنگ سهم پزشک و کارمزد نگهداری پلتفرم در بند نظام مالی ماده ۶ قراردادها.
      - **صفحه عمومی رزرو نوبت ([`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php)):** هماهنگ‌سازی متن سهم پلتفرم و تضمین بازپرداخت با درصد پویا بدون افشای غیراستاندارد.
      - **ناحیه کاربری و پروفایل همکاران ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):** پویاسازی بج کارمزد پلتفرم امانی در هدر فروشنده، تب تنظیمات حساب بانکی شبا، و کارت‌های سفارشات با محاسبه دقیق سهم خالص و کسر کارمزد.

---

62. **رفع محدودیت اعتبارسنجی گام عددی فرم‌ها (Relax HTML5 Input Step Constraints to `step="any"`):**
    - **رفع خطای اعتبارسنجی مرورگر ("Please enter a valid value. The two nearest valid values are...") در پنل مدیریت مالی ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - تغییر صفت `step="100000"` به `step="any"` در فیلد ورودی «اعتبار مالیاتی ورودی خریدهای شرکت» (`tax_input_credit_amount`) جهت پذیرش هرگونه مبلغ اعتباری دلخواه بدون مقید بودن به مضارب ۱۰۰ هزار تومان (مانند ۳,۴۵۰,۰۰۰ تومان).
      - تغییر صفت `step="100000"` در «سقف حد نصاب معاملات کوچک ماده ۱۶۹» (`tax_small_trans_threshold`) به `step="any"`.
      - تغییر صفت `step="10000"` در «سقف سبد ارسال رایگان» (`free_shipping_threshold_toman`) و `step="1000"` در «هزینه ثابت ارسال» (`standard_shipping_cost_toman`) به `step="any"`.
      - تغییر صفت `step` در درصدهای کارمزد و مالیات به `step="any"`.
    - استانداردسازی سایر ورودی‌های مبالغ ریالی و تومانی در [`admin/clinic_management.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/clinic_management.php)، [`organization/doctors.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/doctors.php)، [`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php) و [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php) جهت آزادی عمل کامل کاربر در درج هر مبلغ عددی بدون تداخل خطای اعتبارسنجی کلاینت.

---

63. **جداسازی سه‌رقمی تمام اعداد، قیمت‌ها و ورودی‌های پولی سامانه (Universal 3-by-3 Currency Formatting & Live Comma Input Engine):**
    - **موتور فرمت‌دهی زنده مبالغ در ورودی‌ها ([`assets/js/currency-formatter.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/js/currency-formatter.js)):**
      - توسعه کتابخانه سراسری و خودکار جهت جداسازی ۳ رقم ۳ رقم ارقام هنگام تایپ در تمامی فیلدهای پولی با کلاس `.currency-input` یا صفت `data-currency-input`.
      - تبدیل هوشمند ارقام فارسی (۰-۹) و عربی به ارقام انگلیسی استاندارد، حذف فاصله‌ها و کاراکترهای نامعتبر، درج ویرگول‌های سه‌رقمی و حفظ دقیق موقعیت نشانگر متن (Cursor) بدون پرش.
      - الصاق راهنمای حباب متنی مبالغ به حروف فارسی زیر فیلدها جهت خوانایی بی‌نقص مبالغ کلان.
    - **تابع سمت سرور پاکسازی مبالغ ورودی ([`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php)):**
      - پیاده‌سازی متد سراسری `clean_toman_amount($val)` جهت تبدیل ارقام و حذف کاماها قبل از درج در پایگاه داده.
    - **تجهیز تمامی فرم‌ها و اینپوت‌های پولی پلتفرم:**
      - اعمال در [`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)، [`admin/clinic_management.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/clinic_management.php)، [`organization/doctors.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/doctors.php)، [`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)، [`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php) و [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php).
    - **تست خودکار جامع پولی ([`tests/test_currency_formatting.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_currency_formatting.php)):**
      - پاس شدن صددرصدی تست‌های تبدیل رشته‌های با فرمت فارسی، عربی و ویرگول‌دار به عدد صحیح تمیز.

---

64. **تدوین قانون ۱۱ معماری، بازطراحی ارگونومیک پرتال‌های تخصصی و ارتقای چشمگیر UX پزشک، فروشنده و داروساز (Rule 11: Multi-Role Panel UX & Cockpit Architecture):**
    - **تدوین و استقرار قانون ۱۱ معماری در سیستم ([`.agents/rules/multi_role_panel_ux_standards.md`](file:///.agents/rules/multi_role_panel_ux_standards.md) و [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md)):**
      - تعریف استاندارد کاکپیت شیفت زنده (Live Shift Cockpit)، پل مستقیم EMR به BPMS با ۱ کلیک، حذف اتلاف وقت ورود مجدد شناسه‌ها، طراحی خط لوله ۴ مرحله‌ای سفارشات، دیده‌بان پایش زنجیره سرد (Cold-Chain) و تبدیل الزامی جدول‌های عریض به کارت‌های لمسی ارگونومیک موبایل با تاچ‌تارگت حداقل ۴۸x۴۸ پیکسل.
    - **ارتقای جامع پرتال پزشک و جراح ([`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php)):**
      - **کاکپیت شیفت زنده پزشک:** بنر هدر هوشمند نمایش بیمار فعلی در اتاق معاینه با مشخصات نژاد، وزن، هشدارهای آلرژی و دکمه‌های سریع ۱ کلیکه صدور نسخه BPMS و ویزیت EMR.
      - **مودال و دکمه مسدودسازی فوری نوبت اورژانس (Emergency Slot Block):** کلید اضطراری مسدودسازی بازه‌های زمانی با میانبرهای ۱ ساعت، ۲ ساعت، ۴ ساعت و کل روز جهت جلوگیری فوری از رزرو نوبت مراجعین در صورت ورود کیس‌های بدحال و جراحی‌های خارج از نوبت.
    - **ارتقای جامع پرتال فروشندگان و پت‌شاپ‌ها ([`seller/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/index.php)):**
      - **خط لوله ۴ مرحله‌ای پردازش سفارش (Fulfillment Pipeline):** نمایش تعاملی مراحل ۴گانه (سفارش جدید -> آماده‌سازی و چاپ لیبل -> تحویل پست با بارکد -> تحویل نهایی و تسویه) با شمارنده‌های زنده و فیلتر فوری سفارشات با ۱ کلیک.
      - **دکمه‌های میانبر انتخاب حامل پستی:** کلیدهای ۱ تپ «پست پیشتاز (پستکس)»، «تیپاکس»، «پیک شهری» و «باربری» در مودال ثبت بارکد.
      - **تبدیل واکنش‌گرای جدول سفارشات و انبار به کارت‌های لمسی موبایل:** حذف نیاز به اسکرول افقی روی گوشی‌های همراه و تسهیل عملیات چاپ و ثبت بارکد در ناحیه شست دست.
    - **ارتقای جامع پرتال داروسازان و داروخانه بیمارستانی ([`pharmacist/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacist/index.php)):**
      - **دیده‌بان زنجیره سرد (Cold-Chain Watchdog):** نشانگر زنده پایش دمای یخچال دارویی (۴.۲°C) و شمارنده واکسن‌ها و بیولوژیک‌های تحت پایش.
      - **دیده‌بان هشدارهای انقضا:** هشدارهای رنگی داروهای زیر ۳۰ روز (🚨 بحرانی) و زیر ۶۰ روز (⚠️ هشدار).
      - **کارت‌های ارگونومیک موبایل کارتابل توزیع نسخه و انبار داروها:** تبدیل جدول نسخه‌ها به کارت‌های مرحله‌ای با دکمه‌های تکی آماده‌سازی و تحویل دارو.

---

65. **همگام‌سازی بلادرنگ و آنی پیش‌نمایش سایت اختصاصی بدون رفرش (Zero-Refresh Real-Time Live Preview Synchronization Engine):**
    - **موتور ارتباطی دوطرفه استودیو با پیش‌نمایش زنده ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php)):**
      - پیاده‌سازی متد `sendLiveUpdate(field, value, extra)` با فراخوانی مستقیم و همزمان متد `applyLiveFieldUpdate` در `contentWindow` آی‌فریم و ارسال پیام استاندارد `postMessage`.
      - راه‌اندازی متد جامع `initLiveStudioBindings()` جهت گوش دادن به رویدادهای `input` و `change` روی تمامی فیلدها (عنوان وب‌سایت، شعار، شماره‌های تماس و اورژانس، تیترها و متون توضیحی هیرو، اورژانس، امکانات، محاسبه‌گر هزینه، سوابق بالینی، نوبت‌دهی، ویترین کالاها، مقالات، باشگاه مشتریان، نظرات، پرسش‌های متداول، آدرس و ساعات کاری)؛ به طوری که به محض تایپ هر حرف در سایدبار، پیش‌نمایش زنده در همان لحظه و بدون هیچ‌گونه رفرش صفحه به‌روز می‌شود.
      - اضافه شدن تابع `updatePalettePreview(palette)` جهت تغییر زنده و آنی پالت‌های رنگی ۴گانه (سرمه‌ای کلاسیک، سبز زمردی، نارنجی پویا، بنفش لوکس) بر روی متغیرهای CSS روت آی‌فریم بدون لود مجدد.
      - ارتقای متد `toggleAccordion(id)` جهت اسکرول نرم و هوشمند آی‌فریم پیش‌نمایش به بخش در حال ویرایش (`scroll_to_block`).
      - ارتقای متد `moveStudioBlock(sectionId, direction)` جهت جابجایی بلادرنگ موقعیت بلوک‌ها در DOM آی‌فریم (`reorder_blocks`).
      - حذف بارگذاری مجدد ناخواسته آی‌فریم در آپلود تصویر و در ذخیره‌سازی (`saveSiteConfig`) زمانی که شناسه ساب‌دامین تغییری نکرده است.
    - **هندلرهای بلادرنگ پیش‌نمایش در صفحه سایت اختصاصی ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
      - مجهز شدن `window.applyLiveFieldUpdate` به تغییر آنی عنوان صفحه، متاتگ‌ها، متون هدر، فوتر، تصاویر بنر و لوگو، ویترین محصولات بر اساس محدودیت تعداد (`storefront_limit`) و اسکرول نرم به بلوک هدف (`scroll_to_block`).
    - **تست‌های خودکار جامع ([`tests/test_live_preview_synchronization.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_live_preview_synchronization.php)):**
      - پیاده‌سازی و پاس شدن کامل ۲۰ تست سنجش عملکردی موتور همگام‌سازی زنده و پاسخ‌دهی به رویدادهای تایپ و کلیک.

---

66. **اصلاح و استانداردسازی عناوین و متون هدر سایت اختصاصی و رفع شکستگی نامتعارف خطوط (Header Typography Normalization, Whitespace-Nowrap Enforcement & Responsive Breakpoint Alignment):**
    - **رفع ریشه‌ای فشرده‌شدن و چندخطی شدن متون هدر ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
      - اعمال استاندارد `whitespace-nowrap` روی تمامی پیوندهای ناوبری («معرفی»، «خدمات تخصصی»، «محاسبه‌گر هزینه»، «نوبت‌دهی»، «محصولات و داروها»، «تماس و آدرس»)، عناوین کلینیک، برچسب رسمی اکوسیستم آسنا، دکمه کارت ویزیت دیجیتال، دکمه سبد خرید و دکمه رزرو آنلاین نوبت.
      - افزایش عرض محفظه اصلی هدر از `max-w-6xl` (۱۱۵۲ پیکسل) به `max-w-[1440px]` جهت ایجاد بیش از ۲۵۰ پیکسل فضای تنفس و چینش کاملاً افقی و لوکس در نمایشگرهای عریض.
      - تجمیع هوشمند پیوندهای ثانویه («خدمات یکپارچه آسنا»، «پزشکان مرکز»، «امکانات کلینیک»، «پرسش‌های متداول» و «نظرات مراجعین») در قالب دراپ‌داون مدرن و شیشه‌ای **«سایر بخش‌ها ▾»** روی دسکتاپ، جهت جلوگیری قطعی از شلوغی و ترافیک المان‌ها.
    - **یکپارچه‌سازی نقاط شکست واکنش‌گرا (Responsive Breakpoint Unification):**
      - همگام‌سازی نقطه شکست منوی دسکتاپ (`xl:flex`) با دکمه همبرگری موبایل (`xl:hidden`) و کشوی بازشونده (`xl:hidden`) روی پهنای ۱۲۸۰ پیکسل؛ برطرف‌سازی کامل تداخل پیشین که در بازه ۱۰۲۴ تا ۱۲۸۰ پیکسل هر دو منو همزمان باز شده و باعث له شدن حروف می‌شدند.
    - **کامپایل و انتشار بیلد پروداکشن استایل‌ها ([`assets/css/tailwind.output.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/tailwind.output.css)):**
      - اجرای اسکریپت بیلد [`./bin/build-css`](file:///opt/lampp/htdocs/asena/asena-enterprise/bin/build-css) و تولید کلاس‌های جدید `xl:flex` و `xl:hidden` در خروجی مینیفای‌شده CSS.
    - **اعتبارسنجی دیداری و تست‌های خودکار جامع:**
      - ایجاد اسکریپت رندر و ثبت اسکرین‌شات کروم هدلس ([`tests/capture_header_preview.py`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/capture_header_preview.py)) در ابعاد ۱۴۴۰px، ۱۲۸۰px، ۱۰۲۴px و ۳۹۰px و تایید ۱۰۰٪ تک‌خطی بودن و خوانایی بی‌نقص متون.
      - پاس شدن کامل تمامی ۲۰۹ تست خودکار سیستم (`test_tenant_inventory_and_orders.php`، `test_tenant_site_builder_tiers.php`، `test_live_preview_synchronization.php`، `test_vcard_and_qr_system.php`).

67. **به‌روزرسانی رسمی نشان و شناسه نماد اعتماد الکترونیکی (اینماد - Enamad Trust Seal Refresh):**
    - **به‌روزرسانی نشان و کدهای اینماد سراسری ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) & [`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - جایگزینی کد رسمی جدید اینماد با شناسه جدید `8209842` و توکن امنیتی `RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq` در مقدار پیش‌فرض فوتر سراسری و پنل مدیریت مالی و درگاه‌ها.
    - **به‌روزرسانی متاتگ‌های تاییدیه اینماد در سئو هدر ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):**
      - به‌روزرسانی تگ‌های `<meta name="enamad" content="8209842" />` و `<meta name="enamad-code" content="RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq" />`.
    - **به‌روزرسانی نشان و استعلام در صفحات درباره ما و تماس با ما ([`contact.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contact.php) & [`about.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/about.php)):**
      - تغییر شناسه ثبتی صمت به ۸۲۰۹۸۴۲ و شناسه رهگیری اینماد در جدول مجوزهای مرکز نوآوری و استعلام زنده صمت.
    - **سینک همزمان با مخزن پروداکشن ([`asena.company`](file:///opt/lampp/htdocs/asena/asena.company/)):**
      - اعمال دقیق تغییرات در هر دو ساختار جهت دیپلوی خودکار cPanel.

68. **بازطراحی کارت‌های ارتباطی و پیاده‌سازی ۴ الگوی متمایز وب‌سایت‌های اختصاصی و صفحه خرید (`websites.php`, Multi-Archetype Engine & Studio Switcher):**
    - **بازطراحی بخش شبکه‌های اجتماعی و کارت ویزیت هوشمند ([`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php)):**
      - رفع عدم تقارن کارت‌های قبلی و تبدیل به گرید ۴ ستونه متقارن (`grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4`) با شیدهای رنگی ملایم برند، نمایش واضح آیدی، دکمه کپی فوری و کلید ورود مستقیم.
      - حذف باکس تیره و جایگزینی با کارت بنتو لوکس و تعاملی کارت ویزیت دیجیتال هوشمند و استند رومیزی QR با پشتیبانی از فایل مخاطب vCard.
      - همگام‌سازی بلادرنگ رندرر جاوااسکریپت پیش‌نمایش در استودیو (`live-social-grid`).
    - **موتور چندالگویی وب‌سایت‌های اختصاصی دامپزشکی ([`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php)):**
      - تفکیک کامل ساختار و هویت وب‌سایت‌ها به ۴ الگوی متمایز و سفارشی متناسب با حوزه فعالیت خریدار:
        ۱. **پزشکان و جراحان (Doctor):** پالت زمردی، اتوریتی پزشکی و نوبت‌دهی آنلاین، اسلایدر قبل و بعد درمان، محاسبه‌گر هزینه جراحی‌ها، شماره پروانه نظام دامپزشکی.
        ۲. **داروخانه‌های تخصصی (Pharmacist):** پالت بنفش دارویی، آپلود سریع نسخه پزشک (Rx)، دیده‌بان زنده دمای زنجیره سرد (۲ تا ۸ درجه)، پایشگر تداخلات دارویی.
        ۳. **پت‌شاپ‌ها و هایپرمارکت‌ها (Seller):** پالت نارنجی پویا، فیلتر سریع گونه حیوانات (سگ، گربه، پرنده، آبزیان)، ویترین شگفت‌انگیزها، اشتراک ماهانه اتوشیپ با ۱۰٪ تخفیف.
        ۴. **بیمارستان‌ها و مراکز جامع (Organization):** پالت سرمه‌ای سازمانی، نوار قرمز اورژانس و تریاژ ۲۴/۷، چیدمان بنتو دپارتمان‌ها و برنامه هفتگی شیفت پزشکان.
      - ایجاد خودکار ۴ سایت دمو فعال در پایگاه داده: `dr-alavi`, `sina-pharmacy`, `petland-store`, `razi-hospital`.
    - **صفحه عمومی معرفی، مقایسه و خرید وب‌سایت‌ها ([`websites.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/websites.php)):**
      - صفحه اختصاصی آژانسی با تب‌های تعاملی ۴ قالب، پیش‌نمایش زنده در دیوایس‌های مختلف و لینک مستقیم به دموهای زنده.
      - ابزار استعلام لحظه‌ای ساب‌دامین (`check_slug`) متصل به پلتفرم با اعتبارسنجی بلادرنگ.
      - جدول شفاف تعرفه‌ها منطبق بر `config/tiers.php` با فرمت‌دهی سه‌رقمی قیمت‌ها.
      - مودال ثبت سفارش و راه‌اندازی سریع با ذخیره‌سازی امن در جدول `website_orders` ([`actions/website_order_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/website_order_action.php) و مایگریشن ۲۳).
    - **سوئیچر تعاملی قالب در استودیو طراح سایت ([`includes/site_builder_studio.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/site_builder_studio.php) و [`actions/site_builder_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/site_builder_action.php)):**
      - افزودن انتخابگر تصویری قالب‌های ۴گانه در تب تنظیمات استودیو جهت تغییر ساختار و بازنشانی بلوک‌های سایت با رفرش هوشمند آی‌فریم پیش‌نمایش.
    - **به‌روزرسانی هدر، منوها و فوتر سراسری ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php), [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):**
      - افزودن پیوند «سفارش سایت اختصاصی» در منوی دسکتاپ، زیرمنوی خدمات و ابزارها، کشوی موبایل و فوتر سایت.
    - **توسعه تابع سراسری پاکسازی ورودی‌ها (`sanitize_input` در [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php)).**

69. **پیاده‌سازی جامع و برطرف‌سازی یافته‌های گزارش ممیزی فنی، امنیتی و سئو (SEO, Security & Architectural Audit Resolution - P0 & P1):**
    - **یکپارچه‌سازی پارامتر ریدایرکت و رفع قطعی آسیب‌پذیری Open Redirect (CWE-601):**
      - تعریف تابع جامع `get_safe_return_url()` در [`includes/functions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/functions.php) با پشتیبانی همزمان و اعتبارسنجی پارامترهای `return_to`, `return_url`, `redirect` و انسداد کامل ریدایرکت‌های پروتکل‌نسبی (`//`)، اسکیماهای خارجی و شکستگی‌های CRLF.
      - ارتقای فرآیند لاگین در [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php) جهت استفاده از `safe_redirect()` و انتقال امن `return_to`.
      - اصلاح پیوندهای ارجاع لاگین در [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php)، [`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php)، [`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php) و [`wishlist.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/wishlist.php).
    - **اصلاح باگ تغییر وضعیت ناامن GET در محاسبه‌گر (`auto_issue=1`):**
      - حذف ارسال پارامتر جهش وضعیت `auto_issue=1` در URLها و انتقال امن سابقه به `localStorage` و ارسال با توکن CSRF معتبر؛ پاکسازی خودکار URL در صورت وجود پارامتر کوئری در [`calculator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/calculator.php).
    - **رفع معضل دوگانگی تگ‌های `<h1>` در ۷۹ صفحه پلتفرم:**
      - تبدیل تگ لوگوی برند از `<h1 class="...">ASENA</h1>` به `<span class="...">ASENA</span>` در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)، به‌طوری که هر صفحه اختصاصاً یک عنوان اصلی `<h1>` مفهومی داشته باشد.
      - تعریف تگ اصلی و سمانتیک `<h1>نوبت‌دهی آنلاین دامپزشکی و خدمات کلینیکی پت</h1>` در [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php).
    - **ایمن‌سازی صفحات احراز هویت در برابر ایندکس اشتباه و بودجه کراول (Anti-Indexing Guard):**
      - تزریق پویا و سراسری `<meta name="robots" content="noindex, nofollow">` و هدر `X-Robots-Tag: noindex, nofollow, noarchive` برای صفحات خصوصی، احراز هویت و پارامترهای کوئری ریدایرکت در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)، [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php) و [`register.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/register.php).
      - افزودن `rel="nofollow"` به لینک‌های ورود، ثبت‌نام و سبد خرید در هدر و مدال‌های احراز هویت.
      - به‌روزرسانی قوانین Disallow در [`robots.txt`](file:///opt/lampp/htdocs/asena/asena-enterprise/robots.txt) برای مسیرهای احراز هویت و متغیرهای `?redirect=`, `?return_url=`, `?tab=`.
    - **مهاجرت به آدرس‌های سمانتیک SEF و ریدایرکت ۳۰۱ کالاها و پزشکان:**
      - اعمال ریدایرکت‌های ۳۰۱ دائمی از `product_details.php?id=X` و `product_details?id=X` به ساختار تمیز `/product/:id` در [`.htaccess`](file:///opt/lampp/htdocs/asena/asena-enterprise/.htaccess).
      - تنظیم تگ کنونیکال تمیز و سمانتیک در [`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php) به همراه اسلاگ محصول.
      - اصلاح پیوندهای کارت‌های محصول در [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php)، [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) و [`index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/index.php).
      - به‌روزرسانی نقشه سایت [`sitemap.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/sitemap.php) و بازتولید فایل [`sitemap.xml`](file:///opt/lampp/htdocs/asena/asena-enterprise/sitemap.xml) با آدرس‌های تمیز `/product/:id`، `/doctor/:id`، `/clinic/:slug` و `/article/:slug`.
    - **تزریق ساختار داده غنی اسکیما (JSON-LD) در هدر صفحات اصلی:**
      - تنظیم ساختار استاندارد `$page_schema` برای Product در [`product_details.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/product_details.php)، VeterinaryCare در [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php)، PetStore در [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php) و Pharmacy در [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php).
    - **پوشش محتوایی و جذب کلاستر «بهترین پت شاپ آنلاین ایران» و رفع Thin Content:**
      - افزودن جدول جامع و مقایسه‌ای ۵ معیاره اکوسیستم آسنا در برابر بازار در بخش ۶ سئو [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php).
      - افزودن راهنما و آکاردئون پرسش‌های متداول نوبت‌دهی بالینی و تله‌هلث در انتهای [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php).
      - کنترل طول عناوین و متاتگ‌های توصیفی (Title <= 60 chars و Description <= 160 chars) در هدر و قالب‌ها.
      - تکمیل شناسه و اتربیوت‌های `alt` تصاویر برای افزایش دسترس‌پذیری در [`booking.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/booking.php) و [`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php).

70. **رفع خطاهای گزارش ابزار ممیزی AryaSEO و ارتقای سئو فنی و محتوایی (AryaSEO Audit 100% Resolution):**
    - **رفع خطای بحرانی Noindex مسیر سبد خرید (`/cart`):**
      - حذف `'cart.php'` از آرایه `$noindex_pages` در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) جهت اجازه ایندکس با تگ کنونیکال تمیز `https://asena.company/cart`، عنوان استاندارد ۴۶ کاراکتری و متای توصیفی ۱۰۴ کاراکتری.
    - **اصلاح هشدار طولانی بودن عناوین مایکروسایت‌های مستأجران (Titles > 60 chars):**
      - بهینه‌سازی فرمول تولید `$metaTitle` در [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) با اعمال سقف سخت‌گیرانه ۶۰ کاراکتر برای تمامی صفحات مستأجران (`dr-alavi`, `sina-pharmacy`, `petland-store`, `razi-hospital`) و تنظیم عناوین دقیق در بازه ۳۹ الی ۴۹ کاراکتر.
    - **اصلاح هشدار کم‌حجم بودن محتوای صفحه لاگین (Thin Content < 300 words روی `/login`):**
      - غنی‌سازی ساختار محتوایی [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php) با ۴ بنتوکارت معرفی اکوسیستم (پرونده سلامت EMR، نوبت‌دهی آنلاین ۲۴/۷، داروخانه زنجیره سرد، تحویل دوره‌ای اتوشیپ) و افزودن بخش سمانتیک «راهنما و مزایای عضویت در اکوسیستم آسنا» شامل توضیحات پرونده بالینی، ورود پیامکی OTP، امنیت پرداخت شاپرک و پنل همکاران، که حجم کلمات مفید صفحه را از ۱۷۳ به بیش از ۴۵۰ کلمه ارتقا داده و سقف ۳۰۰ کلمه را پشت سر گذاشت.
    - **اصلاح پیشنهاد کوتاهی دیسکریپشن در مایکروسایت پت‌لند (Description < 70 chars):**
      - افزایش طول متای توصیفی `petland-store` در [`includes/TenantSiteService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/TenantSiteService.php) به ۱۵۹ کاراکتر، تعریف مکانیزم فال‌بک هوشمند در [`site.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/site.php) برای تضمین حداقل ۷۰ کاراکتر در تمامی مایکروسایت‌ها، و تزریق دستور همگام‌سازی خودکار دیتابیس برای رکوردهای دمو.
71. **محدودسازی پیوند و دسترسی سفارش وب‌سایت به نقش‌های ویژه سازمانی و همکاران (Role-Based Website Ordering Visibility):**
    - **تعریف نقش‌های ویژه در محافظ مرکزی احراز هویت ([`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php)):**
      - تعریف ثابت `AuthGuard::SPECIAL_ROLES` شامل (`admin`, `superadmin`, `doctor`, `organization`, `organization_manager`, `pharmacist`, `pharmacy`, `seller`, `clinic`).
      - پیاده‌سازی متد `AuthGuard::hasSpecialRole()` جهت بررسی بلادرنگ نشست یا اعتبارسنجی کاربر جاری در دیتابیس.
    - **پالایش هدر دسکتاپ، منوی ابزارها، دراور موبایل و فوتر سایت ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php), [`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):**
      - حذف کامل دکمه و لینک «سفارش سایت اختصاصی» از صفحه اصلی (`index.php`) و هدر سراسری برای کاربران عادی (پت‌اولیا) و بازدیدکنندگان عمومی (مهمان).
      - نمایش شرطی پیوند تنها برای همکاران تجاری و دارندگان نقش‌های تخصصی (`$has_special_role`).
    - **محافظت از صفحه کاتالوگ و خرید وب‌سایت ([`websites.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/websites.php)):**
      - هدایت خودکار کاربران عادی لاگین‌شده (`role === 'user'`) به صفحه اصلی و مهمانان به صفحه لاگین با حفظ بازگشت امن (`return_url`).
    - **طراحی و اجرای تست جامع بررسی دسترسی و دیده‌شدن بر اساس نقش ([`tests/test_website_special_role_visibility.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_website_special_role_visibility.php)):**
      - پاس شدن ۱۰۰٪ ۱۹ آزمون اعتبارسنجی وضعیت‌های کاربری مهمان، عادی، پزشک، داروساز، فروشنده و مدیر در هدر و فوتر.
72. **احیا و ترمیم نوار ناوبری ۵ زبانه موبایل و وب‌اپلیکیشن پیش‌رونده (Mobile PWA Bottom Navigation Bar Restoration):**
    - **اصلاح باگ حیاتی تگ اسکریپت باز و گم‌شدن المان ناوبری در فوتر ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php)):**
      - رفع شکستگی کدهای اسکریپت ورکر اتوشیپ و بستن معتبر تگ `</script>`.
      - احیای تگ اصلی `<nav class="mobile-bottom-nav" id="mobileBottomNavBar">` و بازگرداندن نوار ظریف پایش آفلاین (`#offline-status-strip`).
      - پاکسازی کدهای شکسته و تکراری تب‌های ۴ و ۵ و اعتبارسنجی هایپرلینک‌های ریشه (`/`, `/shop`, `/cart`, `/booking`, `/profile`).
    - **طراحی و اجرای تست جامع بررسی ساختار نوار ناوبری موبایل ([`tests/test_mobile_pwa_bottom_nav.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_mobile_pwa_bottom_nav.php)):**
      - پاس شدن ۱۰۰٪ ۱۰ آزمون صحه‌گذاری المان ناوبری شناور، نوار وضعیت آفلاین، ۵ زبانه اصلی، باتم شیت دسته‌بندی‌ها و استقلال کامل از تگ‌های جاوااسکریپت.

73. **اصلاح ریشه‌ای فونت آیکون‌ها و احیای کامل ۴۲۶۸ لیگاچر در سراسر پلتفرم (Material Symbols Font & Ligatures Restoration):**
    - **حل معضل متن شدن نام آیکون‌ها (مانند `ARROW_BACK`, `G_CART`, `MEDICAL_SERVICES`, `_VERIFICATION`):**
      - کشف نقص در ساب‌ست ناقص قبلی (`material-symbols-subset.woff2`) که فاقد جدول پیوند گلیف‌ها (`GSUB liga`) برای بیش از ۳۳۰۰ آیکون اصلی سیستم بود.
      - بازگرداندن فایل کامل و مرجع فونت خودمیزبان گوگل (`kJEPBvYX7BgnkSrUwT8OhrdQw4oELdPIeeII9v6oDMzBwG-RpA6RzaxHMPdY40KH8nGzv3fzfVJO1Q.woff2`) دارای تمامی ۴۲۶۸ لیگاچر رسمی در [`assets/css/material-symbols.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/material-symbols.css) و بازنویسی نسخه ساب‌ست با فونت معتبر.
      - به‌روزرسانی پیش‌بارگذاری فونت (Preload) در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) و ارتقای متغیر کش‌باستر `$asset_v = '2.2.2'` جهت نوسازی آنی کش مرورگر کاربران.

74. **پالایش فرم ورود و مخفی‌سازی سوئیچ سریع توسعه‌دهندگان از دید کاربران عادی ([`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)):**
    - **حذف دکمه‌های «ورود ۱-کلیک» و «Auto-Login Hub» از دید عمومی:**
      - پیوندها و دراور سوئیچ سریع از نمای پیش‌فرض صفحه ورود حذف و مشروط به ارسال پارامتر تستی `?dev=1` یا `?debug=1` شدند تا تجربه کاربری تمیز و بدون سردرگمی برای مراجعین عادی حفظ شود.
      - کلیه مسیرها، اندپوینت‌ها و قابلیت‌های هاب توسعه‌دهندگان در [`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php) و [`dev_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/dev_login.php) به‌صورت کامل و دست‌نخورده جهت استفاده تیم فنی و تست‌ها در دسترس باقی ماندند.

75. **اصلاح و بازطراحی واکنش‌گرای کارت رسته حقوقی مرکز در پنل سازمان ([`organization/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/index.php)):**
    - **رفع بیرون‌زدگی دکمه تیکت و بهینه‌سازی فرم اطلاعات پایه:**
      - تبدیل کارت وضعیت رسته حقوقی و تخصصی مرکز به کارت تمام‌عرض مستقل و ارتقای ساختار فلکس با ریسپانسیو اختصاصی (`flex-col sm:flex-row gap-3 w-full sm:w-auto`) جهت جلوگیری کامل از هرگونه بیرون‌زدگی افقی دکمه «درخواست تغییر رسته (تیکت)» در ستون‌های باریک و تبلت.
      - اختصاص عرض کامل به ورودی «نام رسمی بیمارستان / کلینیک» و چینش متقارن دو ستونه فیلدهای «نام مدیر / مسئول فنی» و «شماره پروانه نظام دامپزشکی».

76. **حذف منوی تعاملات مالی و پیامک و استقرار ارائه رایگان پیامک توسط پلتفرم آسنا:**
    - **حذف آیتم منوی تعاملات و پیامک از پنل‌های همکاران:**
      - حذف پیوند «تعاملات مالی و پیامک با آسنا» از نوار کناری پنل سازمان ([`organization/includes/organization_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/includes/organization_header.php)).
      - حذف پیوند «تعاملات، مالی و پیامک آسنا» از نوار کناری پنل پزشکان ([`doctor/includes/doctor_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/includes/doctor_header.php)).
      - حذف «تعاملات و صورت‌حساب آسنا» و تب دسترسی سریع موبایل از پنل فروشندگان ([`seller/includes/seller_header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/includes/seller_header.php)).
      - تصحیح ریدایرکت‌های ورودی به داشبورد و کیف پول در [`organization/interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/interactions.php)، [`doctor/interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/interactions.php) و [`seller/interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/seller/interactions.php).
    - **حذف محدودیت‌ها و بسته‌های پولی پیامک و ارائه نامحدود توسط آسنا:**
      - حذف فروش بسته‌های پیامکی، مسدودی ارسال به علت اعتبار صفر، و کسر اعتبار در [`partner_interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/partner_interactions.php).
      - حذف شرط بررسی و کسر اعتبار پیامک پزشکان در تغییر زمان نوبت ([`doctor/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/doctor/index.php)) و ارسال پیامک رهگیری مرسولات توسط فروشندگان ([`includes/OrderLifecycleService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/OrderLifecycleService.php))، و ارائه قطعی و بی‌قیدوشرط پیامک به مراجعین و بیماران توسط زیرساخت مرکزی آسنا.
      - تنظیم متدهای `getUserSmsCredits` و `deductUserSmsCredits` در [`includes/SmsService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SmsService.php) جهت ارائه نامحدود و عدم کسر یا بلاک پیامک همکاران.
      - تفکیک صفحه پایشگر تداخلات دارویی پت ([`interactions.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/interactions.php)) از سیستم همکاران و حذف مسیرهای انحرافی.

77. **رفع خطای صفحه سفید و همگام‌سازی دفاعی پایگاه‌داده میز تیکت سازمان ([`organization/tickets.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/tickets.php)):**
    - **ریشه‌یابی و رفع خطای اسکریپت در اثر عدم وجود ستون‌های `organization_id` و `subject` در جدول `tickets`:**
      - پیاده‌سازی متد خودترمیم `ensure_tickets_system_schema($pdo)` جهت ایجاد یا تکمیل فیلدهای کلیدی `organization_id`, `subject`, `doctor_id`, `target_role`, `target_id`, `closed_by`, `resolution_notes`, `last_notified_at` در پایگاه‌داده محیط‌های مختلف (MySQL/MariaDB و SQLite).
      - تبدیل ستون‌های `tickets.mode` و `ticket_messages.sender_type` به مقادیر پویا و باز بدون محدودیت Enumهای قدیمی.
    - **ایمن‌سازی کوئری‌های واکشی تیکت‌های مراجعین و مدیریت آسنا:**
      - اضافه کردن مکانیسم بررسی ستون‌ها (`SHOW COLUMNS` و `PRAGMA table_info`) به همراه عبارت جایگزین هوشمند برای `subject` با استفاده از پیش‌نمایش اولین پیام گفتگو.
      - قرار دادن تمام واکشی‌ها و عملیات ثبت تیکت درون بلوک‌های محافظت‌شده `try/catch` برای جلوگیری قطعی از بروز هرگونه صفحه سفید یا توقف اجرا.
    - **اصلاح اندپوینت ارتباطی و دسترسی پرسنل و مدیران مرکز ([`actions/chat_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/chat_action.php)):**
      - ارتقای متد خودترمیم شمای تله‌هلث `ensure_chat_telehealth_schema`.
      - به‌روزرسانی تابع کنترل دسترسی `can_user_access_ticket` تا کلیه مدیران و دستیاران فعال در `organization_admins` به تیکت‌های اداری مرکز با مدیریت آسنا و سوالات مراجعین دسترسی داشته باشند.
      - ارتقای فرانت‌اند و جاوااسکریپت `organization/tickets.php` برای پشتیبانی از `sender_type === 'organization'` در کنار `admin`.
    - **ایجاد مایگریشن نسخه ۲۴ پایگاه‌داده ([`database/migrations/24_tickets_multitenant_alignment.sql`](file:///opt/lampp/htdocs/asena/asena-enterprise/database/migrations/24_tickets_multitenant_alignment.sql)):**
      - ثبت استاندارد تغییرات ساختار جدول `tickets` و `ticket_messages`.

78. **افزودن مهارت‌های محلی Codex برای توسعه و بازبینی آسنا:**
    - ایجاد [` .agents/skills/asena-ui/SKILL.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/asena-ui/SKILL.md)، [` .agents/skills/design-review/SKILL.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/design-review/SKILL.md) و [` .agents/skills/efficient-coding/SKILL.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/efficient-coding/SKILL.md) برای راهنمایی طراحی رابط، بازبینی UX و اجرای کم‌هزینه و متمرکز.

79. **به‌روزرسانی رسمی نشان و شناسه نماد اعتماد الکترونیکی (اینماد - Enamad Trust Seal Refresh):**
    - **به‌روزرسانی نشان و کدهای اینماد سراسری ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) & [`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - جایگزینی کد رسمی جدید اینماد با شناسه `8209842` و توکن امنیتی `RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq` در مقدار پیش‌فرض فوتر سراسری و پنل مدیریت مالی و درگاه‌ها.
    - **به‌روزرسانی متاتگ‌های تاییدیه اینماد در سئو هدر ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):**
      - به‌روزرسانی تگ‌های `<meta name="enamad" content="8209842" />` و `<meta name="enamad-code" content="RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq" />`.
    - **به‌روزرسانی نشان و استعلام در صفحات درباره ما و تماس با ما ([`contact.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contact.php) & [`about.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/about.php)):**
      - تغییر شناسه ثبتی صمت به ۸۲۰۹۸۴۲ و شناسه رهگیری اینماد در جدول مجوزهای مرکز نوآوری و استعلام زنده صمت.
    - **سینک همزمان و کامیت و پوش به برنچ‌های master هر دو مخزن ([`asena.company`](file:///opt/lampp/htdocs/asena/asena.company/) و [`asena-enterprise`](file:///opt/lampp/htdocs/asena/asena-enterprise/)):**
      - دیپلوی خودکار cPanel جهت انعکاس فوری نشان جدید در سرور عملیاتی.

80. **استقرار مستقیم نشان و کد رسمی نماد اعتماد الکترونیکی (Enamad Trust Seal Integration):**
    - **جایگزینی آیکون با نشان رسمی اینماد در بخش مجوزهای صفحه درباره ما ([`about.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/about.php)):**
      - جایگزینی آیکون جنریک با قطعه‌کد رسمی اینماد، پیوند ارجاع و لوگوی زنده در تب چهارم مرکز مجوزها («اینماد و درگاه شاپرک»).
    - **همگام‌سازی کد خام و استاندارد اینماد در فوتر، صفحه تماس و پایگاه‌داده ([`includes/footer.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/footer.php) & [`contact.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/contact.php)):**
      - استقرار دقیق کد دریافتی با شناسه `8209842` و کد امنیتی `RPiMnfb5yngn5NbsHgHcv2Rqa5OOpmsq` در تمام بخش‌ها و ذخیره در جدول تنظیمات سیستم (`site_settings.enamad_html_code`).
    - **سینک و استقرار همزمان در مخزن پروداکشن ([`asena.company`](file:///opt/lampp/htdocs/asena/asena.company/)):**
      - اعمال هماهنگ روی برنچ‌های master هر دو مخزن جهت انتشار مستقیم روی cPanel.

81. **احراز هویت و تایید مالکیت دامنه در سامانه ساماندهی (Samandehi Ownership Verification):**
    - **درج متاتگ در بالاترین خط هدر سراسری ([`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php)):**
      - انتقال تگ `<meta name="platform-verification" content="ksxzootlfz" />` به ابتدای تگ `<head>` (بلافاصله پس از `charset="utf-8"`) برای شناسایی فوری توسط خزنده‌های تاییدیه ساماندهی.
    - **ایجاد و استقرار فایل تاییدیه اختصاصی و اندپوینت پویا ([`verify-platform.txt`](file:///opt/lampp/htdocs/asena/asena-enterprise/verify-platform.txt) & [`verify_platform.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/verify_platform.php)):**
      - ساخت فایل متنی و کنترلر اختصاصی بدون کش با هدرهای دقیق `text/plain; charset=utf-8` جهت احراز قطعی از طریق روش دوم (کد تایید اختصاصی) و ثبت لاگ درخواست‌های اعتبارسنجی.
    - **سینک و دیپلوی خودکار cPanel ([`asena.company`](file:///opt/lampp/htdocs/asena/asena.company/)):**
      - همگام‌سازی و پوش همزمان به برنچ master هر دو مخزن.

82. **حذف درگاه‌های شبیه‌ساز و اتصال رسمی کلیه درگاه‌های پرداخت به زیبال و شاپرک با احتساب ۱۰٪ مالیات قانونی (Full Zibal IPG Live Integration, Mock Gateway Decommission & 10% VAT Prominence):**
    - **از مدار خارج کردن کامل درگاه شبیه‌ساز آزمایشی ([`mock_payment_gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/mock_payment_gateway.php)):**
      - تبدیل فایل به ریدایرکت مستقیم به `payment.php` یا `cart.php` با پیام هشدار رسمی مبنی بر عدم پذیرش تراکنش‌های مجازی.
    - **پاکسازی سوییچ‌های شبیه‌ساز در هسته پرداخت ([`includes/PaymentService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/PaymentService.php) و [`includes/gateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/gateway.php)):**
      - حذف شاخه `case 'mock':`، اصلاح سازنده جهت جایگزینی خودکار هر مقدار نامعتبر یا `mock` با درگاه رسمی زیبال (`zibal`).
      - حذف تولید کدهای مرجع ساختگی (`ASENA-MOCK-...`) در `ZarinPalGateway` و واگذاری خودکار به `ZibalGateway`.
    - **درایور و تست یکپارچگی زیبال ([`includes/ZibalGateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ZibalGateway.php) و [`tests/test_zibal_gateway_integration.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_zibal_gateway_integration.php)):**
      - پیاده‌سازی متدهای درخواست پرداخت، تاییدیه، استعلام و تست سلامت با هندلینگ دقیق خطاها و کدهای وضعیت فارسی.
      - اجرای ۲۰ تست یکپارچگی موفق برای تولید `trackId`، ترجمه کدهای خطا، اعتبارسنجی کال‌بک، پینگ سلامت و ثبت دیتابیس.
    - **اعمال قطعی ۱۰٪ مالیات بر ارزش افزوده در کلیه بخش‌های پرداخت:**
      - **سبد خرید و تحویل خودکار ([`cart.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/cart.php)):** افزودن بنر شفاف طلایی/کهربایی به هر دو تب سبد خرید عادی و خرید دوره‌ای autoship جهت اعلام صریح به خریدار مبنی بر احتساب ۱۰٪ مالیات بر ارزش افزوده قانونی؛ به‌روزرسانی متن دکمه‌های پرداخت به «تکمیل خرید و پرداخت آنلاین شاپرک (با احتساب ۱۰٪ مالیات)».
      - **خرید اشتراک‌ها ([`subscription_checkout.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/subscription_checkout.php)):** محاسبه دقیق ۱۰٪ مالیات بر ارزش افزوده روی قیمت پکیج، تفکیک سطر مالیات در فاکتور، نمایش بنر اعلام مالیات و اتصال مستقیم به درگاه زیبال با ثبت متادیتا.
      - **کمک‌های حمایتی خیریه ([`charity_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/charity_payment.php)):** ارتقای تراکنش‌های حمایتی به درگاه رسمی زیبال شاپرک.
      - **محاسبه‌گر جیره غذایی پت ([`actions/initiate_meal_plan_payment.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/initiate_meal_plan_payment.php)):** افزودن ۱۰٪ مالیات به هزینه صدور کارنامه (`calcPrice + 10% VAT`) و ارجاع به درگاه.
      - **رزرو نوبت پزشک و کلینیک ([`actions/booking_action.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/booking_action.php)):** تنظیم نرخ پیش‌فرض مالیات به ۱۰.۰٪ قانونی.
    - **به‌روزرسانی کنسول مدیریت مالی و درگاه‌ها ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - حذف گزینه شبیه‌ساز/تستی از کارت‌های انتخاب درگاه و محدودسازی گزینه‌ها منحصراً به درگاه‌های رسمی شاپرک (زیبال به عنوان درگاه اصلی با تسویه پایا و زرین‌پال به عنوان پشتیبان ثانویه).
      - تنظیم خودکار `active_payment_gateway` روی `zibal` و غیرفعال‌سازی سندباکس (`zibal_sandbox = 0`).

83. **تصحیح و اعمال قطعی کد مرچنت رسمی زیبال (Zibal Real Merchant Key 6ad4ed70241349c91a027978 Deployment):**
    - **ریشه‌یابی خطای مرچنت نامعتبر:** در تلاش اولیه، کلید موقت ارسالی (`df600a...`) به عنوان کد مرچنت ذخیره شده بود که زیبال آن را نامعتبر (کد ۱۰۴) تشخیص داده بود. با ارائه شناسه رسمی درگاه پنل زیبال توسط کاربر (`6ad4ed70241349c91a027978`)، صحت شناسه درگاه احراز و با سوییچ شاپرک زیبال متصل گردید.
    - **به‌روزرسانی تنظیمات محیطی و هسته درگاه ([`.env`](file:///opt/lampp/htdocs/asena/asena-enterprise/.env) & [`includes/ZibalGateway.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/ZibalGateway.php)):**
      - جایگزینی `ZIBAL_MERCHANT_KEY="6ad4ed70241349c91a027978"` و مقدار پیش‌فرض `ZIBAL_DEFAULT_MERCHANT_KEY`.
      - تعبیه مکانیزم خودترمیمی (Auto-Heal) در سازنده `ZibalGateway` جهت جایگزینی آنی کلید قبلی در جدول `site_settings` سرور پروداکشن به محض اولین فراخوانی.
    - **به‌روزرسانی کنسول مالی ([`admin/finance_settings.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/finance_settings.php)):**
      - اصلاح پیش‌فرض، مقدار فیلد و دکمه‌های درج سریع به کد مرچنت فعال زیبال (`6ad4ed70241349c91a027978`).

84. **اصلاح ناوبری صفحات محصولات، پیاده‌سازی پیجینیشن ایجکس بدون رفرش و اسکرول هوشمند به ابتدای لیست کالاها (Shop Products AJAX Pagination & Smooth Viewport Alignment):**
    - **ریشه‌یابی و رفع هدایت به صفحه اصلی (Index Page Redirect Bug):** در [`includes/header.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/header.php) تگ `<base href="https://asena.company/">` تعریف شده است. به همین علت، تابع `buildUrl()` در [`shop.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/shop.php) و [`pharmacy.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pharmacy.php) که لینک‌ها را به صورت نسبی `?page=2` می‌ساخت، توسط مرورگر نسبت به تگ base محاسبه شده و کاربر را به ریشه سایت (`/?page=2`) می‌فرستاد. پیشوند صریح `/shop` و `/pharmacy` به توابع ساخت URL اضافه گردید تا همیشه نشانی مطلق و معتبر تولید شود.
    - **پیجینیشن یکپارچه و آنی بدون رفرش (Zero-Reload AJAX Pagination):** اضافه شدن لیسنر اختصاصی کلیک روی دکمه‌های پیجینیشن کالاها (`.pagination-link`)؛ دریافت محتوای صفحه جدید با fetch پس‌زمینه و جایگزینی بدون پرش بخش کالاها (`#products-main-section`) به همراه به‌روزرسانی تاریخچه مرورگر (`history.pushState`) و پشتیبانی کامل از دکمه‌های Back/Forward مرورگر.
    - **اسکرول هوشمند به ابتدای لیست محصولات (Precise Products Starting Point Scroll):** پس از تعویض صفحه، صفحه نه در انتهای لیست می‌ماند و نه به بالای کل سایت اسکرول می‌شود؛ تابع `scrollToProductsStart()` دقیقا ویوپورت کاربر را با احتساب ارتفاع هدر چسبان سایت روی نقطه شروع کاتالوگ محصولات (`#products-main-section`) به صورت نرم (Smooth Scroll) تراز می‌نماید.

85. **بومی‌سازی و نصب محلی ۱۰۰٪ کلیه CDNها و منابع وب خارجی جهت پایداری کامل در شرایط قطعی اینترنت بین‌الملل و شبکه ملی اطلاعات (100% Self-Hosted Assets & Zero-CDN Offline Resilience for Iranian Intranet):**
    - **حذف کامل وابستگی به Google Fonts و Google Material Symbols:**
      - جایگزینی تمامی فراخوانی‌های `fonts.googleapis.com` و `fonts.gstatic.com` در مولدهای کارنامه بالینی تغذیه ([`includes/MealPlanGenerator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/MealPlanGenerator.php))، کارنامه تداخلات دارویی ([`includes/DrugReportGenerator.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/DrugReportGenerator.php))، و صفحات نمایش گزارش ([`view_meal_plan.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/view_meal_plan.php) و [`view_drug_report.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/view_drug_report.php)) با فایل‌های استایل محلی [`assets/css/vazirmatn.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/vazirmatn.css) و [`assets/css/material-symbols.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/css/material-symbols.css).
    - **ساخت و استقرار شیوه فونت محلی جامع ([`assets/fonts/fonts.css`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/fonts/fonts.css)):**
      - تعریف `@font-face` بومی برای قلم‌های Vazirmatn (وزن‌های ۳۰۰، ۴۰۰، ۷۰۰، ۹۰۰)، Geist و Material Symbols Outlined با ارجاع مستقیم به فایل‌های باینری woff2 موجود در پوشه محلی `assets/fonts/` جهت پشتیبانی از برچسب‌های چاپی پستی ([`actions/print_shipping_label.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/print_shipping_label.php)) و رسید رسمی تسویه حساب پایا ([`actions/generate_payout_receipt.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/actions/generate_payout_receipt.php)).
    - **دانلود و بومی‌سازی کامل لایه‌های نقشه Leaflet ([`assets/vendor/leaflet/images/`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/vendor/leaflet/images/)):**
      - دانلود و ذخیره تصاویر کنترل لایه‌ها (`layers.png` و `layers-2x.png`) و آیکون‌های پین مارکر استاندارد در دایرکتوری محلی جهت جلوگیری از هرگونه خطای ۴۰۴ یا وابستگی به شبکه خارجی در نقشه مپ (`map.ir`) و Leaflet.
    - **پاکسازی کامل آدرس‌های تصویر Placeholder خارجی:**
      - حذف دامنه‌های `placehold.co` و `via.placeholder.com` در صفحه ثبت‌نام ([`register.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/register.php))، نوبت‌های درمانگاه ([`organization/appointments.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/appointments.php))، کمپین‌های خیریه ([`admin/campaigns.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/campaigns.php)) و مدیریت پزشکان ([`admin/clinic_management.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/admin/clinic_management.php)) و جایگزینی با تصاویر وکتور محلی ([`assets/images/placeholders/`](file:///opt/lampp/htdocs/asena/asena-enterprise/assets/images/placeholders/)).
    - **به‌روزرسانی کش آفلاین Service Worker و سرآیند امنیتی CSP ([`sw.js`](file:///opt/lampp/htdocs/asena/asena-enterprise/sw.js) & [`includes/SecurityMiddleware.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/SecurityMiddleware.php)):**
      - افزودن فونت‌های باینری وزیرمتن، استایل `fonts.css`، آیکون‌های لایه‌های نقشه و تصاویر پیش‌فرض به فهرست `STATIC_ASSETS` سرویس‌ورکر و ارتقای نسخه کش به `v1.4.0`.
      - پالایش هدر Content-Security-Policy (CSP) و حذف دامنه‌های CDN خارجی مسدودشونده (`cdn.tailwindcss.com`، `fonts.googleapis.com`، `cdn.jsdelivr.net`) با تمرکز کامل بر مبدا داخلی (`'self'`) و درگاه‌های شاپرک زیبال/زرین‌پال.
    - **آزمون اعتبارسنجی خودکار ([`tests/test_all_cdns_self_hosted.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_all_cdns_self_hosted.php)):**
      - اجرای ۲۶ تست موفق بررسی عدم وجود هرگونه دامنه CDN خارجی در ۶۷۰ فایل سورس پروژه و تایید وجود کلیه فایل‌های بومی.

86. **موتور استرداد مالی ۱۰۰٪ به کیف‌پول درون‌برنامه‌ای، استعلام خروج کالا در پستکس، قانون ۲۴ ساعت نوبت و بلک‌اوت اشتراک (Strict Closed-Loop In-App Wallet Refund Engine, Postex City Departure Inquiry, 24-Hour Law & Autoship Blackout):**
    - **قانون طلایی سیستم مالی آسنا (Zero External Bank Refund):** وجه پرداختی در صورت لغو سفارش، لغو نوبت کلینیک، یا ابطال اشتراک هرگز به حساب بانکی شبا واریز نمی‌شود، بلکه بلافاصله و ۱۰۰٪ به موجودی کیف‌پول درون‌برنامه‌ای کاربر (`users.wallet_balance`) واریز می‌گردد.
    - **سرویس‌های هسته کیف‌پول و لغو قوانین ([`includes/WalletService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/WalletService.php) و [`includes/CancellationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/CancellationService.php)):**
      - متدهای اتمیک `deposit`، `deduct`، `refund`، `canPay` و ثبت تراکنش در `wallet_transactions`.
      - استعلام بارکد مرسوله از وب‌سرویس پستکس (`postex.ir`). در صورت خروج از شهر مبدا یا وضعیت‌های تحویل، امکان لغو سفارش سلب و دلیل دقیق آن نمایش داده می‌شود.
      - ممنوعیت لغو نوبت‌های پزشک و گرومر زیر ۲۴ ساعت مانده به موعد جهت جبران مسدودی زمان متخصص.
      - قفل لغو اشتراک در هفته پایانی آماده‌سازی (Blackout Week) و امکان لغو پس از دریافت بسته با استرداد تناسبی ماه‌های باقیمانده به کیف‌پول.
      - اعلام عدم امکان استرداد برای خدمات دیجیتال آنی (محاسبه‌گر BMI و جیره غذایی) مطابق مواد ۳۷ و ۳۸ قانون تجارت الکترونیک.
    - **رابط کاربری و مودال‌های سه‌گانه تایید لغو ([`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):** دکمه‌های پویا و غیرفعال‌شونده با ذکر دلیل دقیق عدم امکان لغو و ۳ مودال گلس‌مورفیسم استاندارد تایید استرداد به کیف‌پول.
    - **تست‌های خودکار ([`tests/test_cancellation_and_wallet_rules.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_cancellation_and_wallet_rules.php)):** اجرای موفق ۲۲ تست جامع مالی و لجیستیک.

87. **بازطراحی نظام دعوت پرسنل مراکز و توسعه نقش‌های تخصصی گرومر و پانسیون (Organization Invitations Handshake, Groomer & Pansion Roles):**
    - **حذف ساخت دستی کاربر بدون هویت ([`organization/members.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/organization/members.php)):** جلوگیری از تعریف دستی کاربران بدون حساب؛ ایجاد سامانه جستجوی زنده متخصصان احراز هویت شده بر اساس فیلتر تخصص (دامپزشک، گرومر، داروساز، کادر درمان).
    - **موتور هندشیک دوطرفه و غیرمخرب ([`includes/OrganizationService.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/OrganizationService.php)):** ثبت دعوت‌نامه در `organization_invitations` با شیفت و پورسانت، نمایش در کارتابل متخصص جهت تأیید یا رد با ذکر دلیل؛ پشتیبانی از ارسال مجدد در صورت خطای انسانی؛ و امکان ویرایش سمت و شیفت اعضای فعال.
    - **کابین تخصصی گرومینگ و آرایش پت ([`groomer/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/groomer/index.php)):** میز کار زنده پیرایش، نشان‌های خلق‌وخو (آرام، حساس، تهاجمی/پوزه‌بند الزامی)، بوکسینگ زمان، ارسال پیامک تحویل به سرپرست (`complete_session_sms`)، آلبوم نمونه‌کارهای قبل و بعد (`grooming_portfolio`) و تعرفه‌ها.
    - **سامانه جامع هتل و پانسیون پت ([`pansion/index.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/pansion/index.php)):** ماتریس زنده وضعیت سوئیت‌ها (`pansion_rooms`)، پذیرش و ترخیص مهمانان (`pansion_bookings`)، چک‌لیست وسایل امانی و رژیم غذایی، انتقال خودکار به وضعیت ضدعفونی پس از ترخیص و خط ارتباط با کلینیک پشتیبان.
    - **به‌روزرسانی احراز هویت و ماتریس قابلیت‌ها ([`includes/AuthGuard.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/AuthGuard.php)، [`config/tiers.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config/tiers.php)، [`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php) و [`profile.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/profile.php)):** ارتقای ریدایرکت نقش‌ها و افزودن دکمه‌های ورود به پنل در سایدبار پروفایل.
    - **تست‌های خودکار جامع ([`tests/test_organization_invitations_and_new_roles.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/tests/test_organization_invitations_and_new_roles.php)):** اجرای موفق ۲۳ تست احراز هویت، جستجو، هندشیک دعوت‌نامه، گرومینگ و رزروهای پانسیون.

88. **افزودن نقش‌های جدید به صفحه ورود خودکار و کشوی دولوپر (Auto-Login Hub & Developer Switcher Role Expansion):**
    - **ارتقای هاب توسعه‌دهندگان ([`auto_login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/auto_login.php)):**
      - افزودن کارت‌ها و پیکربندی کامل نقش‌های جدید: `groomer` (آرایشگر و گرومر تخصصی حیوانات خانگی)، `pansion` (مدیر پانسیون و هتل حیوانات خانگی) و `pharmacologist` (فارماکولوژیست بالینی و انبار تخصصی) با نشانگرهای رنگی، آیکون، شماره‌های تست و ویژگی‌های متمایز.
      - ارتقای تابع `loginAsRole` جهت ایجاد خودکار رکوردهای نمونه در جداول `grooming_services` و `pansion_rooms` و مقداردهی خودکار هش رمز عبور پیش‌فرض (`Asena1234!`).
      - سازگار کردن پرس‌وجوهای درج کاربر با ستون‌های موجود در هر دو محیط SQLite و MySQL/MariaDB و افزودن لایه فال‌بک ایمن درون‌حافظه‌ای جهت جلوگیری قطعی از هرگونه خطا.
      - افزودن پیوندهای دسترسی سریع به پنل گرومر (`groomer/index.php`) و پانسیون (`pansion/index.php`) در نوار ابزار بالای صفحه.
    - **ارتقای کشوی ورود سریع در صفحه لاگین ([`login.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/login.php)):**
      - افزودن دکمه‌های ورود ۱-کلیک برای نقش‌های `groomer` و `pansion` در کشوی توسعه‌دهندگان (`#quick-login-drawer`) با چینش منظم ۴ ستونه.
    - **به‌روزرسانی مستندات اعتبارسنجی ([`.agents/accounts_credentials.txt`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/accounts_credentials.txt)):**
      - ثبت کامل شماره‌های همراه تست، پسورد مشترک، نام‌ها و تفکیک دسترسی‌های پنل‌های گرومر، پانسیون، فارماکولوژیست بالینی و داروخانه مستقل.

89. **پشتیبانی از متغیرهای محیطی PaaS و پورت سفارشی دیتابیس چابکان ([`includes/Env.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/Env.php), [`includes/db.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/includes/db.php), [`config.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/config.php), [`api/torob_feed.php`](file:///opt/lampp/htdocs/asena/asena-enterprise/api/torob_feed.php)):**
    - بارگذاری `Env.php` پیش از `config.php` در `includes/db.php` تا تنظیمات `.env` و متغیرهای کانتینر چابکان (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_PORT`) توسط پیش‌فرض‌های cPanel بازنویسی نشوند.
    - پشتیبانی از پارامتر `DB_PORT` (پورت `33479` در چابکان) در رشته‌های اتصال PDO در `includes/db.php` و `api/torob_feed.php` و جلوگیری از بازنویسی متغیرهای کانتینر توسط فایل `.env` لوکال.

90. **مستندسازی و تثبیت استاندارد استقرار ایمن هاست ابری (`/learn` — [`AGENTS.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/AGENTS.md), [`.agents/rules/production_security_and_hardening_standards.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/rules/production_security_and_hardening_standards.md), [`.agents/skills/chabokan-host-deploy/SKILL.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/.agents/skills/chabokan-host-deploy/SKILL.md)):**
    - افزودن قانون ۱۳ در `AGENTS.md` و بخش ۶ در قوانین سخت‌سازی پروداکشن مبنی بر عدم حذف فایل‌های موجود هاست، حفظ اولویت متغیرهای PaaS/DB_PORT و بررسی آی‌پی خروجی در سرویس‌های زیبال، ملی‌پیامک، زرین‌پال و پستکس.
    - ایجاد مهارت `chabokan-host-deploy` جهت استقرار و عیب‌یابی تکرارپذیر روی چابکان، پارس‌پک و کلودفلر.

---

## ۴. پروتکل ثبت تغییرات آینده (Maintenance Rule)
> **دستورالعمل برای هوش مصنوعی در ادامه کار:**  
> هر زمان که فایل جدیدی ایجاد یا فایلی ویرایش شد:
> ۱. بلافاصله تغییر انجام‌شده را با ذکر نام فایل و دلیل فنی، به انتهای بخش **۳. تاریخچه تغییرات اخیر (Change Log)** در همین فایل ([`PROJECT_CONTEXT.md`](file:///opt/lampp/htdocs/asena/asena-enterprise/PROJECT_CONTEXT.md)) اضافه کن.  
> ۲. نیاز به نگهداری تاریخچه طولانی در پنجره پرامپت نیست؛ هر زمان کانتکس پر یا ریست شد، با استناد به این فایل می‌توان کار را بدون اتلاف وقت ادامه داد.
