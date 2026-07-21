# راهنمای انتشار روی گیت‌هاب (قدم به قدم)

این فایل فقط برای خودت است تا ریپو را اولین بار Public کنی.  
بعد از انتشار می‌توانی آن را حذف کنی یا نگه داری.

---

## اطلاعاتی که از قبل آماده شده

| مورد | مقدار |
|------|--------|
| پروفایل | https://github.com/mhghazi82 |
| نام ریپو | `digits-cache-compat` |
| آدرس نهایی | https://github.com/mhghazi82/digits-cache-compat |
| برند | WebiLoper |
| سایت | https://webiloper.ir |
| تلگرام | https://t.me/webiloper |

---

## قدم ۱ — ساخت حساب/ورود گیت‌هاب

1. برو به https://github.com و وارد حساب `mhghazi82` شو  
2. اگر Git روی ویندوز نداری، از Laragon یا https://git-scm.com نصب کن  

---

## قدم ۲ — ساخت ریپوی خالی در سایت گیت‌هاب

1. برو به: https://github.com/new  
2. این‌ها را پر کن:

- **Repository name:** `digits-cache-compat`  
- **Description (About):**  
  `Restores WordPress page caching when Digits breaks it with DONOTCACHEPAGE. Digits + LiteSpeed / WP Rocket / W3TC fix. | رفع مشکل کش دیجیتس`
- **Public** را انتخاب کن  
- **Add a README** را تیک نزن  
- **Add .gitignore** را تیک نزن  
- **Choose a license** را تیک نزن  

  (چون همه این فایل‌ها همین‌جا داخل افزونه هستند)

3. روی **Create repository** بزن  

---

## قدم ۳ — Topics (برای سرچ بهتر)

در صفحه ریپو، کنار About روی ⚙️ بزن و این Topics را اضافه کن:

```text
wordpress
wordpress-plugin
digits
litespeed-cache
wp-rocket
w3-total-cache
donotcachepage
performance
cache
persian
farsi
webiloper
```

Website را هم بگذار: `https://webiloper.ir`

---

## قدم ۴ — فرستادن کد از کامپیوتر به گیت‌هاب

پوشه افزونه اینجاست:

```text
c:\laragon\www\dv\wp-content\plugins\digits-cache-compat
```

PowerShell یا CMD را باز کن و این دستورات را یکی‌یکی اجرا کن:

```powershell
cd c:\laragon\www\dv\wp-content\plugins\digits-cache-compat

git init
git add .
git commit -m "Initial release: Digits Cache Compat 1.2.0 by WebiLoper"
git branch -M main
git remote add origin https://github.com/mhghazi82/digits-cache-compat.git
git push -u origin main
```

اگر یوزرنیم/پسورد خواست:

- به‌جای پسورد باید **Personal Access Token** بسازی:  
  GitHub → Settings → Developer settings → Personal access tokens  
- یا از GitHub Desktop استفاده کن (آسان‌تر برای مبتدی)

---

## قدم ۵ — ساخت Release (پیشنهادی برای دانلود ZIP)

1. در صفحه ریپو برو به **Releases → Create a new release**  
2. Tag: `v1.2.0`  
3. Title: `Digits Cache Compat 1.2.0`  
4. توضیح کوتاه انگلیسی + فارسی بگذار  
5. Publish release  

کاربران از بخش Assets می‌توانند ZIP بگیرند.

---

## قدم ۶ — تست سریع بعد از پابلیش

- صفحه ریپو را باز کن و README دو زبانه را ببین  
- لینک را برای دوست/خودت بفرست  
- ZIP را دانلود و روی یک سایت تست نصب کن  

---

## قدم ۷ — دیده شدن در گوگل (فارسی و انگلیسی)

گیت‌هاب کمک می‌کند، ولی برای گوگل این‌ها قوی‌ترند:

1. **یک مطلب در webiloper.ir** بنویس با عنوان‌هایی مثل:  
   - «رفع مشکل کش لایت‌اسپید با افزونه دیجیتس»  
   - «Digits DONOTCACHEPAGE LiteSpeed Cache Fix»  
   و به ریپوی گیت‌هاب لینک بده  
2. در انجمن‌ها / گروه‌های وردپرس لینک بده  
3. چند روز صبر کن تا گوگل ایندکس کند (Search Console اگر دامنه داری)

---

## متن آماده About ریپو (کپی کن)

```text
Restores WordPress page caching when Digits breaks it with DONOTCACHEPAGE. Works with LiteSpeed Cache, WP Rocket, W3TC & more. | سازگاری کش دیجیتس
```

---

## متن آماده اولین Release

```text
## Digits Cache Compat 1.2.0

Restore page caching when Digits disables it site-wide via DONOTCACHEPAGE.

### Highlights
- Digits source guard (root-cause fix)
- Bridges for LiteSpeed Cache, WP Rocket, FlyingPress, W3TC, Hummingbird, Cache Enabler
- Safe exclusions for login / Digits forms / WooCommerce
- English + Persian admin UI

### نصب فارسی
1. ZIP را دانلود کنید
2. در وردپرس نصب و فعال کنید
3. تنظیمات ← سازگاری کش دیجیتس
4. کش صفحه را یک‌بار Purge کنید

By WebiLoper — https://webiloper.ir — Telegram @webiloper
```

---

## اگر خطا دیدی

### `remote origin already exists`
```powershell
git remote remove origin
git remote add origin https://github.com/mhghazi82/digits-cache-compat.git
```

### `failed to push` / لاگین
با GitHub Desktop راحت‌تر است:  
https://desktop.github.com

### ریپو Private مانده
Settings ریپو → Danger Zone نیست؛ از بالای صفحه **Change visibility → Public**
