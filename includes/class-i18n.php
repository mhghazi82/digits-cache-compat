<?php
/**
 * Runtime translations for locales without a compiled .mo file.
 *
 * Ships complete Persian (fa_IR / fa) strings so the plugin is bilingual
 * out of the box for English and Persian WordPress sites.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Loads fa translations via gettext filters when needed.
 */
final class I18n {

	/**
	 * @var array<string,string>|null
	 */
	private static $fa_map = null;

	/**
	 * Whether Persian translations should be applied.
	 *
	 * @var bool|null
	 */
	private static $use_fa = null;

	/**
	 * Register translation filters.
	 */
	public static function register() {
		add_filter( 'gettext', array( __CLASS__, 'gettext' ), 10, 3 );
		add_filter( 'gettext_with_context', array( __CLASS__, 'gettext_with_context' ), 10, 4 );
		add_filter( 'ngettext', array( __CLASS__, 'ngettext' ), 10, 5 );
	}

	/**
	 * @return bool
	 */
	private static function use_fa() {
		if ( null !== self::$use_fa ) {
			return self::$use_fa;
		}

		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		self::$use_fa = ( 0 === strpos( strtolower( (string) $locale ), 'fa' ) );

		return self::$use_fa;
	}

	/**
	 * @param string $translation Translated text.
	 * @param string $text        Original text.
	 * @param string $domain      Text domain.
	 * @return string
	 */
	public static function gettext( $translation, $text, $domain ) {
		if ( 'digits-cache-compat' !== $domain || ! self::use_fa() ) {
			return $translation;
		}

		$map = self::fa_map();
		if ( isset( $map[ $text ] ) ) {
			return $map[ $text ];
		}

		return $translation;
	}

	/**
	 * @param string $translation Translated text.
	 * @param string $text        Original text.
	 * @param string $context     Context.
	 * @param string $domain      Text domain.
	 * @return string
	 */
	public static function gettext_with_context( $translation, $text, $context, $domain ) {
		unset( $context );
		return self::gettext( $translation, $text, $domain );
	}

	/**
	 * @param string $translation Translated text.
	 * @param string $single      Singular.
	 * @param string $plural      Plural.
	 * @param int    $number      Number.
	 * @param string $domain      Domain.
	 * @return string
	 */
	public static function ngettext( $translation, $single, $plural, $number, $domain ) {
		unset( $plural, $number );
		return self::gettext( $translation, $single, $domain );
	}

	/**
	 * Persian string map.
	 *
	 * @return array<string,string>
	 */
	private static function fa_map() {
		if ( null !== self::$fa_map ) {
			return self::$fa_map;
		}

		self::$fa_map = array(
			'Digits Cache Compat' => 'سازگاری کش دیجیتس',
			'Performance compatibility' => 'سازگاری عملکرد و کش',
			'Restores page caching when Digits disables it site-wide with DONOTCACHEPAGE — while keeping login, Digits forms, and checkout safely uncached.' => 'وقتی دیجیتس با DONOTCACHEPAGE کش کل سایت را از کار می‌اندازد، کش صفحات را برمی‌گرداند — در حالی که لاگین، فرم‌های دیجیتس و تسویه‌حساب بدون کش می‌مانند.',
			/* translators: %s: plugin version */
			'Version %s' => 'نسخه %s',
			'EN / FA ready' => 'آمادهٔ انگلیسی / فارسی',
			'Live status' => 'وضعیت لحظه‌ای',
			'Quick health check for Digits and this compatibility layer.' => 'بررسی سریع وضعیت دیجیتس و لایهٔ سازگاری.',
			'What am I looking at?' => 'این بخش چیست؟',
			'If Digits is detected and the plugin is enabled, public pages can be cached again. Source guard should stay On unless you are debugging Digits itself.' => 'اگر دیجیتس شناسایی شده و افزونه فعال باشد، صفحات عمومی دوباره قابل کش شدن هستند. مگر برای دیباگ خود دیجیتس، محافظ منبع را روشن نگه دارید.',
			'Compatibility' => 'سازگاری',
			'Enabled' => 'فعال',
			'Disabled' => 'غیرفعال',
			'Digits plugin' => 'افزونه دیجیتس',
			'Detected' => 'شناسایی شد',
			'Not detected' => 'شناسایی نشد',
			'Source guard' => 'محافظ منبع',
			'On' => 'روشن',
			'Off' => 'خاموش',
			'Detected cache plugins' => 'افزونه‌های کش شناسایی‌شده',
			'We auto-detect popular page caches and show how well each one is supported.' => 'کش‌های محبوب صفحه را خودکار تشخیص می‌دهیم و سطح پشتیبانی هر کدام را نشان می‌دهیم.',
			'Full bridge vs source guard' => 'بریج کامل در برابر محافظ منبع',
			'Full bridge means we use that plugin’s official API. “Helped by source guard” means Digits’ site-wide poison is still removed, even if that cache has no override filter.' => 'بریج کامل یعنی از API رسمی همان افزونه استفاده می‌کنیم. «کمک‌گرفته از محافظ منبع» یعنی اثر مخرب سراسری دیجیتس همچنان حذف می‌شود؛ حتی اگر آن کش فیلتر override نداشته باشد.',
			'None detected yet. Install a page cache plugin to see it listed here.' => 'هنوز چیزی شناسایی نشده. یک افزونه کش صفحه نصب کنید تا اینجا نمایش داده شود.',
			'Full bridge' => 'بریج کامل',
			'Helped by source guard' => 'کمک‌گرفته از محافظ منبع',
			'Core compatibility' => 'سازگاری اصلی',
			'Master switches. Keep both enabled for almost every Digits + cache setup.' => 'کلیدهای اصلی. برای تقریباً همهٔ سایت‌های دیجیتس + کش، هر دو را روشن نگه دارید.',
			'How this works' => 'نحوهٔ کار',
			'Digits defines DONOTCACHEPAGE too aggressively. When compatibility is enabled, safe public pages can be cached again. Login, logout, Digits forms, and checkout stay uncached.' => 'دیجیتس بیش از حد DONOTCACHEPAGE را تعریف می‌کند. با فعال بودن سازگاری، صفحات عمومی امن دوباره کش می‌شوند. لاگین، خروج، فرم‌های دیجیتس و تسویه‌حساب بدون کش می‌مانند.',
			'Enable compatibility' => 'فعال‌سازی سازگاری',
			'Turn the whole fix on or off. When disabled, Digits and your cache plugin behave as if this plugin is not installed.' => 'کل اصلاح را روشن یا خاموش می‌کند. در حالت خاموش، دیجیتس و افزونه کش طوری رفتار می‌کنند که انگار این افزونه نصب نیست.',
			'Digits source guard' => 'محافظ منبع دیجیتس',
			'Recommended. Stops Digits from defining DONOTCACHEPAGE on every page load (wp_loaded) and every logout link. This is the root-cause fix and helps all cache plugins.' => 'پیشنهادی. جلوی تعریف DONOTCACHEPAGE توسط دیجیتس در هر بارگذاری صفحه (wp_loaded) و هر لینک خروج را می‌گیرد. این اصلاح ریشه‌ای است و به همهٔ افزونه‌های کش کمک می‌کند.',
			'Cache plugin bridges' => 'بریج افزونه‌های کش',
			'Official integrations for cache plugins that expose an override API.' => 'اتصال رسمی به افزونه‌های کشی که API برای نادیده گرفتن DONOTCACHEPAGE دارند.',
			'When do I need bridges?' => 'بریج‌ها کی لازم‌اند؟',
			'Source guard fixes Digits’ early site-wide poison. Bridges also cover late Digits defines (for example footer login modals). Enable the bridge for the cache plugin you actually use. Leaving others on is harmless.' => 'محافظ منبع سمّ سراسری اولیهٔ دیجیتس را درست می‌کند. بریج‌ها تعریف‌های دیرهنگام دیجیتس (مثل مودال لاگین فوتر) را هم پوشش می‌دهند. بریج همان کشی را که واقعاً استفاده می‌کنید روشن کنید؛ روشن ماندن بقیه معمولاً بی‌ضرر است.',
			'LiteSpeed Cache' => 'لایت‌اسپید کش',
			'Ignores Digits’ DONOTCACHEPAGE on safe pages via LiteSpeed’s official filter.' => 'از طریق فیلتر رسمی لایت‌اسپید، DONOTCACHEPAGE دیجیتس را در صفحات امن نادیده می‌گیرد.',
			'WP Rocket' => 'WP Rocket',
			'Allows WP Rocket to cache safe pages even when Digits set DONOTCACHEPAGE.' => 'اجازه می‌دهد WP Rocket صفحات امن را حتی با وجود DONOTCACHEPAGE دیجیتس کش کند.',
			'FlyingPress' => 'FlyingPress',
			'Restores FlyingPress cacheability when Digits poisoned the request and the page is safe.' => 'وقتی دیجیتس درخواست را مسموم کرده و صفحه امن است، قابلیت کش FlyingPress را برمی‌گرداند.',
			'W3 Total Cache' => 'W3 Total Cache',
			'Forces W3TC to allow caching on safe pages after Digits set DONOTCACHEPAGE.' => 'بعد از تعریف DONOTCACHEPAGE توسط دیجیتس، به W3TC اجازهٔ کش صفحات امن را می‌دهد.',
			'Hummingbird' => 'Hummingbird',
			'Tells Hummingbird it may cache the request when Digits’ constant should be ignored.' => 'به Hummingbird می‌گوید وقتی ثابت دیجیتس باید نادیده گرفته شود، می‌تواند درخواست را کش کند.',
			'Cache Enabler' => 'Cache Enabler',
			'Prevents Cache Enabler from bypassing cache solely because Digits set DONOTCACHEPAGE.' => 'نمی‌گذارد Cache Enabler فقط به‌خاطر DONOTCACHEPAGE دیجیتس، کش را دور بزند.',
			'Safety exclusions' => 'استثناهای ایمنی',
			'Pages that must never be force-cached by this plugin.' => 'صفحاتی که این افزونه هرگز نباید اجباراً کش کند.',
			'Why exclusions matter' => 'چرا استثناها مهم‌اند؟',
			'Login forms, account areas, and checkout contain personal or nonce-based content. If these were cached, users could see broken forms or someone else’s session data. Keep these protections enabled unless you know exactly why you need to turn one off.' => 'فرم‌های ورود، بخش حساب کاربری و تسویه‌حساب محتوای شخصی یا مبتنی بر nonce دارند. اگر کش شوند، ممکن است فرم خراب شود یا دادهٔ نشست شخص دیگری دیده شود. این محافظت‌ها را روشن نگه دارید مگر دقیقاً بدانید چرا باید یکی را خاموش کنید.',
			'Protect Digits form & account pages' => 'محافظت از صفحات فرم و حساب دیجیتس',
			'Keeps Digits login/form/account pages uncached, including pages that embed Digits form shortcodes.' => 'صفحات ورود/فرم/حساب دیجیتس را بدون کش نگه می‌دارد؛ از جمله صفحاتی که شورتکد فرم دیجیتس دارند.',
			'Protect WooCommerce cart, checkout & my-account' => 'محافظت از سبد، تسویه و حساب ووکامرس',
			'Never override Digits’ no-cache behavior on WooCommerce cart, checkout, account, or endpoints.' => 'رفتار بدون‌کش دیجیتس را در سبد، تسویه، حساب یا endpointهای ووکامرس هرگز نادیده نمی‌گیرد.',
			'Protect wp-login.php' => 'محافظت از wp-login.php',
			'Leaves the native WordPress login screen uncached.' => 'صفحهٔ ورود پیش‌فرض وردپرس را بدون کش می‌گذارد.',
			'Custom exclude paths' => 'مسیرهای استثنای سفارشی',
			'How to write exclude paths' => 'چطور مسیر استثنا بنویسید',
			'Enter one URL fragment per line, for example my-account or /membership/. If the current request URI contains that fragment, this plugin will NOT restore caching for that page.' => 'در هر خط یک قطعه از URL بنویسید؛ مثلاً my-account یا /membership/. اگر آدرس درخواست فعلی آن قطعه را داشته باشد، این افزونه کش آن صفحه را برنمی‌گرداند.',
			'Always excluded automatically: Digits ?login= / ?logout= / ?lnounce= query parameters.' => 'همیشه به‌صورت خودکار استثنا می‌شوند: پارامترهای ?login= / ?logout= / ?lnounce= دیجیتس.',
			'Developer tools' => 'ابزارهای توسعه‌دهنده',
			'Optional diagnostics for staging and troubleshooting. Keep off on production unless needed.' => 'ابزارهای اختیاری برای استیجینگ و عیب‌یابی. در پروداکشن مگر نیاز باشد خاموش بماند.',
			'How to verify the fix' => 'چطور درست کار کردن را تست کنیم؟',
			'Purge your page cache, open a public page while logged out, and check for a cache HIT/MISS header. Digits login URLs and checkout should still bypass cache. Admin bar debug shows the decision reason for the current page.' => 'کش صفحه را پاک کنید، یک صفحهٔ عمومی را در حالت خارج از حساب باز کنید و هدر HIT/MISS کش را ببینید. URLهای لاگین دیجیتس و تسویه باید همچنان بدون کش بمانند. دیباگ ادمین‌بار دلیل تصمیم برای صفحهٔ فعلی را نشان می‌دهد.',
			'Show decision in the admin bar' => 'نمایش تصمیم در ادمین‌بار',
			'Adds a front-end admin bar item for administrators showing whether caching can be restored on the current page and why.' => 'برای مدیران، آیتمی در ادمین‌بار فرانت‌اند اضافه می‌کند که نشان می‌دهد آیا کش در صفحهٔ فعلی قابل بازگردانی است و چرا.',
			'Write decisions to debug.log' => 'ثبت تصمیم‌ها در debug.log',
			'Logs allow/deny decisions when WP_DEBUG is enabled. Useful on staging; avoid leaving this on busy production sites.' => 'وقتی WP_DEBUG فعال است، تصمیم‌های allow/deny را لاگ می‌کند. برای استیجینگ مفید است؛ در سایت‌های پروداکشن شلوغ روشن نگذارید.',
			'Save settings' => 'ذخیره تنظیمات',
			'After saving, purge your page cache once so new rules take effect immediately.' => 'بعد از ذخیره، یک‌بار کش صفحه را پاک کنید تا قوانین جدید فوراً اعمال شوند.',
			'Developer filters' => 'فیلترهای توسعه‌دهنده',
			'Optional hooks for theme or custom plugin developers.' => 'هوک‌های اختیاری برای توسعه‌دهندگان قالب یا افزونهٔ سفارشی.',
			'Who needs this?' => 'چه کسانی به این بخش نیاز دارند؟',
			'Only developers. Use these filters if a custom membership URL or special page must stay uncached, or if you want to register an extra cache bridge.' => 'فقط توسعه‌دهندگان. اگر یک URL عضویت سفارشی یا صفحهٔ خاص باید بدون کش بماند، یا می‌خواهید بریج کش اضافه ثبت کنید، از این فیلترها استفاده کنید.',
			'Settings' => 'تنظیمات',
			'Digits does not appear to be active. This plugin only helps when Digits is installed and defining DONOTCACHEPAGE.' => 'به نظر می‌رسد دیجیتس فعال نیست. این افزونه فقط وقتی مفید است که دیجیتس نصب باشد و DONOTCACHEPAGE را تعریف کند.',
			'No page cache plugin was detected yet. You can still enable bridges now; they will work as soon as you install LiteSpeed Cache, WP Rocket, W3 Total Cache, or another supported plugin.' => 'هنوز افزونه کش صفحه‌ای شناسایی نشده. می‌توانید بریج‌ها را از الان روشن کنید؛ به‌محض نصب LiteSpeed Cache، WP Rocket، W3 Total Cache یا افزونهٔ پشتیبانی‌شدهٔ دیگر، کار می‌کنند.',
			'DCC: cache OK' => 'DCC: کش مجاز',
			'DCC: keep no-cache' => 'DCC: بدون کش بماند',
			/* translators: 1: reason label, 2: yes/no for DONOTCACHEPAGE */
			'Reason: %1$s | DONOTCACHEPAGE set: %2$s' => 'دلیل: %1$s | DONOTCACHEPAGE فعال است: %2$s',
			'yes' => 'بله',
			'no' => 'خیر',
			'Plugin is disabled in settings' => 'افزونه در تنظیمات غیرفعال است',
			'WordPress admin area' => 'بخش مدیریت وردپرس',
			'AJAX request' => 'درخواست AJAX',
			'REST API request' => 'درخواست REST API',
			'Cron or WP-CLI request' => 'درخواست Cron یا WP-CLI',
			'Non-GET/HEAD request' => 'درخواست غیر GET/HEAD',
			'Digits login query parameter' => 'پارامتر کوئری لاگین دیجیتس',
			'Digits logout query parameter' => 'پارامتر کوئری خروج دیجیتس',
			'Digits logout nonce parameter' => 'پارامتر nonce خروج دیجیتس',
			'wp-login.php' => 'wp-login.php',
			'Digits login/account form page' => 'صفحه فرم ورود/حساب دیجیتس',
			'WooCommerce cart/checkout/account' => 'سبد/تسویه/حساب ووکامرس',
			'Matched a custom exclude path' => 'با یک مسیر استثنای سفارشی مطابقت دارد',
			'Blocked by digits_cache_compat_force_nocache filter' => 'توسط فیلتر digits_cache_compat_force_nocache مسدود شده',
			'Safe public page — Digits DONOTCACHEPAGE can be ignored' => 'صفحه عمومی امن — DONOTCACHEPAGE دیجیتس قابل نادیده گرفتن است',
			'Sensitive Digits query parameter' => 'پارامتر کوئری حساس دیجیتس',
		);

		return self::$fa_map;
	}
}
