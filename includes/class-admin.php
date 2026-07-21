<?php
/**
 * Admin settings screen.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Settings page under Settings → Digits Cache Compat.
 */
final class Admin {

	const PAGE_SLUG = 'digits-cache-compat';

	/**
	 * Register admin hooks.
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_notices', array( $this, 'notices' ) );
	}

	/**
	 * Settings submenu.
	 */
	public function menu() {
		add_options_page(
			__( 'Digits Cache Compat', 'digits-cache-compat' ),
			__( 'Digits Cache Compat', 'digits-cache-compat' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Register option.
	 */
	public function register_settings() {
		register_setting(
			'dcc_settings_group',
			Settings::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
			)
		);
	}

	/**
	 * @param string $hook Current admin page hook.
	 */
	public function assets( $hook ) {
		if ( 'settings_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'dcc-admin',
			DCC_URL . 'assets/css/admin.css',
			array(),
			DCC_VERSION
		);
	}

	/**
	 * Contextual notices.
	 */
	public function notices() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( self::PAGE_SLUG !== $page ) {
			return;
		}

		if ( ! Detector::is_digits_active() ) {
			echo '<div class="notice notice-warning dcc-notice"><p>';
			echo esc_html__( 'Digits does not appear to be active. This plugin only helps when Digits is installed and defining DONOTCACHEPAGE.', 'digits-cache-compat' );
			echo '</p></div>';
		}

		if ( empty( Detector::detected_caches() ) ) {
			echo '<div class="notice notice-info dcc-notice"><p>';
			echo esc_html__( 'No page cache plugin was detected yet. You can still enable bridges now; they will work as soon as you install LiteSpeed Cache, WP Rocket, W3 Total Cache, or another supported plugin.', 'digits-cache-compat' );
			echo '</p></div>';
		}
	}

	/**
	 * Render a help callout.
	 *
	 * @param string $title Help title.
	 * @param string $text  Help body.
	 * @param string $tone  info|tip|warn.
	 */
	private function help( $title, $text, $tone = 'info' ) {
		printf(
			'<div class="dcc-help dcc-help--%1$s"><div class="dcc-help__icon" aria-hidden="true"></div><div class="dcc-help__body"><strong class="dcc-help__title">%2$s</strong><p>%3$s</p></div></div>',
			esc_attr( $tone ),
			esc_html( $title ),
			esc_html( $text )
		);
	}

	/**
	 * Render a toggle row.
	 *
	 * @param string $key     Setting key.
	 * @param string $label   Label.
	 * @param string $help    Short help under the label.
	 * @param array  $settings Settings array.
	 * @param string $code    Optional code hint.
	 */
	private function toggle( $key, $label, $help, $settings, $code = '' ) {
		$id = 'dcc-toggle-' . $key;
		?>
		<label class="dcc-toggle" for="<?php echo esc_attr( $id ); ?>">
			<span class="dcc-toggle__control">
				<input
					id="<?php echo esc_attr( $id ); ?>"
					type="checkbox"
					name="<?php echo esc_attr( Settings::OPTION_KEY ); ?>[<?php echo esc_attr( $key ); ?>]"
					value="1"
					<?php checked( (int) $settings[ $key ], 1 ); ?>
				/>
				<span class="dcc-toggle__switch" aria-hidden="true"></span>
			</span>
			<span class="dcc-toggle__text">
				<span class="dcc-toggle__label">
					<?php echo esc_html( $label ); ?>
					<?php if ( $code ) : ?>
						<code><?php echo esc_html( $code ); ?></code>
					<?php endif; ?>
				</span>
				<?php if ( $help ) : ?>
					<span class="dcc-toggle__help"><?php echo esc_html( $help ); ?></span>
				<?php endif; ?>
			</span>
		</label>
		<?php
	}

	/**
	 * Render settings UI.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = Settings::get_all();
		$caches   = Detector::detected_caches_detailed();
		$rtl      = is_rtl();
		?>
		<div class="wrap dcc-wrap <?php echo $rtl ? 'dcc-is-rtl' : 'dcc-is-ltr'; ?>">
			<header class="dcc-hero">
				<div class="dcc-hero__content">
					<p class="dcc-hero__eyebrow"><?php echo esc_html__( 'Performance compatibility', 'digits-cache-compat' ); ?></p>
					<h1><?php echo esc_html__( 'Digits Cache Compat', 'digits-cache-compat' ); ?></h1>
					<p class="dcc-hero__lead">
						<?php echo esc_html__( 'Restores page caching when Digits disables it site-wide with DONOTCACHEPAGE — while keeping login, Digits forms, and checkout safely uncached.', 'digits-cache-compat' ); ?>
					</p>
				</div>
				<div class="dcc-hero__meta">
					<span class="dcc-pill"><?php echo esc_html( sprintf( /* translators: %s: plugin version */ __( 'Version %s', 'digits-cache-compat' ), DCC_VERSION ) ); ?></span>
					<span class="dcc-pill dcc-pill--soft"><?php echo esc_html__( 'EN / FA ready', 'digits-cache-compat' ); ?></span>
				</div>
			</header>

			<div class="dcc-status-grid">
				<section class="dcc-card">
					<div class="dcc-card__head">
						<h2><?php echo esc_html__( 'Live status', 'digits-cache-compat' ); ?></h2>
						<p><?php echo esc_html__( 'Quick health check for Digits and this compatibility layer.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'What am I looking at?', 'digits-cache-compat' ),
						__( 'If Digits is detected and the plugin is enabled, public pages can be cached again. Source guard should stay On unless you are debugging Digits itself.', 'digits-cache-compat' ),
						'tip'
					);
					?>
					<ul class="dcc-status-list">
						<li>
							<span class="dcc-label"><?php echo esc_html__( 'Compatibility', 'digits-cache-compat' ); ?></span>
							<span class="dcc-badge <?php echo Settings::is_on( 'enabled' ) ? 'is-ok' : 'is-off'; ?>">
								<?php echo Settings::is_on( 'enabled' ) ? esc_html__( 'Enabled', 'digits-cache-compat' ) : esc_html__( 'Disabled', 'digits-cache-compat' ); ?>
							</span>
						</li>
						<li>
							<span class="dcc-label"><?php echo esc_html__( 'Digits plugin', 'digits-cache-compat' ); ?></span>
							<span class="dcc-badge <?php echo Detector::is_digits_active() ? 'is-ok' : 'is-warn'; ?>">
								<?php echo Detector::is_digits_active() ? esc_html__( 'Detected', 'digits-cache-compat' ) : esc_html__( 'Not detected', 'digits-cache-compat' ); ?>
							</span>
						</li>
						<li>
							<span class="dcc-label"><?php echo esc_html__( 'Source guard', 'digits-cache-compat' ); ?></span>
							<span class="dcc-badge <?php echo Settings::is_on( 'digits_source_guard' ) ? 'is-ok' : 'is-off'; ?>">
								<?php echo Settings::is_on( 'digits_source_guard' ) ? esc_html__( 'On', 'digits-cache-compat' ) : esc_html__( 'Off', 'digits-cache-compat' ); ?>
							</span>
						</li>
					</ul>
				</section>

				<section class="dcc-card">
					<div class="dcc-card__head">
						<h2><?php echo esc_html__( 'Detected cache plugins', 'digits-cache-compat' ); ?></h2>
						<p><?php echo esc_html__( 'We auto-detect popular page caches and show how well each one is supported.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'Full bridge vs source guard', 'digits-cache-compat' ),
						__( 'Full bridge means we use that plugin’s official API. “Helped by source guard” means Digits’ site-wide poison is still removed, even if that cache has no override filter.', 'digits-cache-compat' ),
						'info'
					);
					?>
					<?php if ( empty( $caches ) ) : ?>
						<p class="dcc-empty"><?php echo esc_html__( 'None detected yet. Install a page cache plugin to see it listed here.', 'digits-cache-compat' ); ?></p>
					<?php else : ?>
						<ul class="dcc-status-list">
							<?php foreach ( $caches as $cache ) : ?>
								<li>
									<span class="dcc-label"><?php echo esc_html( $cache['label'] ); ?></span>
									<span class="dcc-badge <?php echo 'full' === $cache['support'] ? 'is-ok' : 'is-warn'; ?>">
										<?php
										echo 'full' === $cache['support']
											? esc_html__( 'Full bridge', 'digits-cache-compat' )
											: esc_html__( 'Helped by source guard', 'digits-cache-compat' );
										?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</section>
			</div>

			<form method="post" action="options.php" class="dcc-form">
				<?php settings_fields( 'dcc_settings_group' ); ?>

				<section class="dcc-panel">
					<div class="dcc-panel__head">
						<div>
							<span class="dcc-step">1</span>
							<h2><?php echo esc_html__( 'Core compatibility', 'digits-cache-compat' ); ?></h2>
						</div>
						<p><?php echo esc_html__( 'Master switches. Keep both enabled for almost every Digits + cache setup.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'How this works', 'digits-cache-compat' ),
						__( 'Digits defines DONOTCACHEPAGE too aggressively. When compatibility is enabled, safe public pages can be cached again. Login, logout, Digits forms, and checkout stay uncached.', 'digits-cache-compat' ),
						'tip'
					);
					?>
					<div class="dcc-panel__body">
						<?php
						$this->toggle(
							'enabled',
							__( 'Enable compatibility', 'digits-cache-compat' ),
							__( 'Turn the whole fix on or off. When disabled, Digits and your cache plugin behave as if this plugin is not installed.', 'digits-cache-compat' ),
							$settings
						);
						$this->toggle(
							'digits_source_guard',
							__( 'Digits source guard', 'digits-cache-compat' ),
							__( 'Recommended. Stops Digits from defining DONOTCACHEPAGE on every page load (wp_loaded) and every logout link. This is the root-cause fix and helps all cache plugins.', 'digits-cache-compat' ),
							$settings
						);
						?>
					</div>
				</section>

				<section class="dcc-panel">
					<div class="dcc-panel__head">
						<div>
							<span class="dcc-step">2</span>
							<h2><?php echo esc_html__( 'Cache plugin bridges', 'digits-cache-compat' ); ?></h2>
						</div>
						<p><?php echo esc_html__( 'Official integrations for cache plugins that expose an override API.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'When do I need bridges?', 'digits-cache-compat' ),
						__( 'Source guard fixes Digits’ early site-wide poison. Bridges also cover late Digits defines (for example footer login modals). Enable the bridge for the cache plugin you actually use. Leaving others on is harmless.', 'digits-cache-compat' ),
						'info'
					);
					?>
					<div class="dcc-panel__body dcc-panel__body--grid">
						<?php
						$this->toggle(
							'bridge_litespeed',
							__( 'LiteSpeed Cache', 'digits-cache-compat' ),
							__( 'Ignores Digits’ DONOTCACHEPAGE on safe pages via LiteSpeed’s official filter.', 'digits-cache-compat' ),
							$settings,
							'litespeed_const_DONOTCACHEPAGE'
						);
						$this->toggle(
							'bridge_wp_rocket',
							__( 'WP Rocket', 'digits-cache-compat' ),
							__( 'Allows WP Rocket to cache safe pages even when Digits set DONOTCACHEPAGE.', 'digits-cache-compat' ),
							$settings,
							'rocket_override_donotcachepage'
						);
						$this->toggle(
							'bridge_flyingpress',
							__( 'FlyingPress', 'digits-cache-compat' ),
							__( 'Restores FlyingPress cacheability when Digits poisoned the request and the page is safe.', 'digits-cache-compat' ),
							$settings,
							'flying_press_is_cacheable'
						);
						$this->toggle(
							'bridge_w3tc',
							__( 'W3 Total Cache', 'digits-cache-compat' ),
							__( 'Forces W3TC to allow caching on safe pages after Digits set DONOTCACHEPAGE.', 'digits-cache-compat' ),
							$settings,
							'w3tc_can_cache'
						);
						$this->toggle(
							'bridge_hummingbird',
							__( 'Hummingbird', 'digits-cache-compat' ),
							__( 'Tells Hummingbird it may cache the request when Digits’ constant should be ignored.', 'digits-cache-compat' ),
							$settings,
							'wphb_should_cache_request_pre'
						);
						$this->toggle(
							'bridge_cache_enabler',
							__( 'Cache Enabler', 'digits-cache-compat' ),
							__( 'Prevents Cache Enabler from bypassing cache solely because Digits set DONOTCACHEPAGE.', 'digits-cache-compat' ),
							$settings,
							'cache_enabler_bypass_cache'
						);
						?>
					</div>
				</section>

				<section class="dcc-panel">
					<div class="dcc-panel__head">
						<div>
							<span class="dcc-step">3</span>
							<h2><?php echo esc_html__( 'Safety exclusions', 'digits-cache-compat' ); ?></h2>
						</div>
						<p><?php echo esc_html__( 'Pages that must never be force-cached by this plugin.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'Why exclusions matter', 'digits-cache-compat' ),
						__( 'Login forms, account areas, and checkout contain personal or nonce-based content. If these were cached, users could see broken forms or someone else’s session data. Keep these protections enabled unless you know exactly why you need to turn one off.', 'digits-cache-compat' ),
						'warn'
					);
					?>
					<div class="dcc-panel__body">
						<?php
						$this->toggle(
							'protect_digits_pages',
							__( 'Protect Digits form & account pages', 'digits-cache-compat' ),
							__( 'Keeps Digits login/form/account pages uncached, including pages that embed Digits form shortcodes.', 'digits-cache-compat' ),
							$settings
						);
						$this->toggle(
							'protect_woocommerce',
							__( 'Protect WooCommerce cart, checkout & my-account', 'digits-cache-compat' ),
							__( 'Never override Digits’ no-cache behavior on WooCommerce cart, checkout, account, or endpoints.', 'digits-cache-compat' ),
							$settings
						);
						$this->toggle(
							'protect_wp_login',
							__( 'Protect wp-login.php', 'digits-cache-compat' ),
							__( 'Leaves the native WordPress login screen uncached.', 'digits-cache-compat' ),
							$settings
						);
						?>

						<div class="dcc-field">
							<label class="dcc-field__label" for="dcc-exclude-paths">
								<?php echo esc_html__( 'Custom exclude paths', 'digits-cache-compat' ); ?>
							</label>
							<?php
							$this->help(
								__( 'How to write exclude paths', 'digits-cache-compat' ),
								__( 'Enter one URL fragment per line, for example my-account or /membership/. If the current request URI contains that fragment, this plugin will NOT restore caching for that page.', 'digits-cache-compat' ),
								'tip'
							);
							?>
							<textarea
								id="dcc-exclude-paths"
								name="<?php echo esc_attr( Settings::OPTION_KEY ); ?>[custom_exclude_paths]"
								rows="6"
								class="dcc-textarea"
								placeholder="<?php echo esc_attr( "my-account\ncart\ncheckout\naccount-security" ); ?>"
							><?php echo esc_textarea( (string) $settings['custom_exclude_paths'] ); ?></textarea>
							<p class="dcc-field__hint">
								<?php echo esc_html__( 'Always excluded automatically: Digits ?login= / ?logout= / ?lnounce= query parameters.', 'digits-cache-compat' ); ?>
							</p>
						</div>
					</div>
				</section>

				<section class="dcc-panel">
					<div class="dcc-panel__head">
						<div>
							<span class="dcc-step">4</span>
							<h2><?php echo esc_html__( 'Developer tools', 'digits-cache-compat' ); ?></h2>
						</div>
						<p><?php echo esc_html__( 'Optional diagnostics for staging and troubleshooting. Keep off on production unless needed.', 'digits-cache-compat' ); ?></p>
					</div>
					<?php
					$this->help(
						__( 'How to verify the fix', 'digits-cache-compat' ),
						__( 'Purge your page cache, open a public page while logged out, and check for a cache HIT/MISS header. Digits login URLs and checkout should still bypass cache. Admin bar debug shows the decision reason for the current page.', 'digits-cache-compat' ),
						'tip'
					);
					?>
					<div class="dcc-panel__body">
						<?php
						$this->toggle(
							'debug_admin_bar',
							__( 'Show decision in the admin bar', 'digits-cache-compat' ),
							__( 'Adds a front-end admin bar item for administrators showing whether caching can be restored on the current page and why.', 'digits-cache-compat' ),
							$settings
						);
						$this->toggle(
							'debug_log',
							__( 'Write decisions to debug.log', 'digits-cache-compat' ),
							__( 'Logs allow/deny decisions when WP_DEBUG is enabled. Useful on staging; avoid leaving this on busy production sites.', 'digits-cache-compat' ),
							$settings
						);
						?>
					</div>
				</section>

				<div class="dcc-actions">
					<?php submit_button( __( 'Save settings', 'digits-cache-compat' ), 'primary dcc-submit', 'submit', false ); ?>
					<p class="dcc-actions__note">
						<?php echo esc_html__( 'After saving, purge your page cache once so new rules take effect immediately.', 'digits-cache-compat' ); ?>
					</p>
				</div>
			</form>

			<section class="dcc-panel dcc-panel--muted">
				<div class="dcc-panel__head">
					<div>
						<span class="dcc-step dcc-step--muted">API</span>
						<h2><?php echo esc_html__( 'Developer filters', 'digits-cache-compat' ); ?></h2>
					</div>
					<p><?php echo esc_html__( 'Optional hooks for theme or custom plugin developers.', 'digits-cache-compat' ); ?></p>
				</div>
				<?php
				$this->help(
					__( 'Who needs this?', 'digits-cache-compat' ),
					__( 'Only developers. Use these filters if a custom membership URL or special page must stay uncached, or if you want to register an extra cache bridge.', 'digits-cache-compat' ),
					'info'
				);
				?>
				<pre class="dcc-code" dir="ltr">add_filter( 'digits_cache_compat_should_allow_cache', function( $allow, $reason ) {
    // Return false to keep Digits' DONOTCACHEPAGE in effect.
    return $allow;
}, 10, 2 );

add_filter( 'digits_cache_compat_force_nocache', '__return_true' );</pre>
			</section>
		</div>
		<?php
	}
}
