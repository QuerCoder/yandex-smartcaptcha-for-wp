<?php
/**
 * Plugin Name: QuerCoder CAPTCHA for Yandex SmartCaptcha
 * Plugin URI: https://github.com/QuerCoder/yandex-smartcaptcha-for-wp
 * Description: Adds Yandex SmartCaptcha to Contact Form 7, Elementor Pro, WPForms, Fluent Forms, and Ninja Forms.
 * Version: 1.1.0
 * Requires at least: 6.8
 * Requires PHP: 7.4
 * Author: QuerCoder
 * Author URI: https://github.com/QuerCoder
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: quercoder-captcha-for-yandex-smartcaptcha
 * Domain Path: /languages
 *
 * @package QuerCoder\YandexSmartCaptcha
 * @author QuerCoder <vladfank@gmail.com>
 */

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

const LEGACY_PLUGIN = 'yandex-smartcaptcha-for-wp/yandex-smartcaptcha-for-wp.php';
if ( in_array( LEGACY_PLUGIN, (array) get_option( 'active_plugins' ), true ) || isset( get_site_option( 'active_sitewide_plugins', array() )[ LEGACY_PLUGIN ] ) ) {
	add_action( 'admin_notices', static function () {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Deactivate Yandex SmartCaptcha for WP 1.0.0 to use QuerCoder CAPTCHA for Yandex SmartCaptcha.', 'quercoder-captcha-for-yandex-smartcaptcha' ) . '</p></div>';
		}
	} );
	return;
}

const VERSION = '1.1.0';
const SLUG = 'quercoder-captcha-for-yandex-smartcaptcha';
const OPTION = 'qc_yandex_smartcaptcha_keys';
const PLUGIN_FILE = __FILE__;
const FIELD_TYPE = 'qc_smartcaptcha';

require_once __DIR__ . '/includes/smartcaptcha.php';
require_once __DIR__ . '/includes/contact-form-7.php';

add_action( 'init', static function () {
	// phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Supports bundled translations in the GitHub release.
	load_plugin_textdomain( SLUG, false, dirname( plugin_basename( PLUGIN_FILE ) ) . '/languages' );
} );

add_action( 'elementor_pro/forms/fields/register', static function ( $registrar ) {
	require_once __DIR__ . '/includes/class-elementor-field.php';

	$registrar->register( new Elementor_Field() );
} );

add_action( 'elementor/frontend/after_enqueue_scripts', static function () {
	// A popup may add its first protected form after the page has loaded.
	if ( defined( 'ELEMENTOR_PRO_VERSION' ) && is_configured() ) {
		enqueue_widget_assets();
	}
} );

add_action( 'wpforms_loaded', static function () {
	require_once __DIR__ . '/includes/class-wpforms-field.php';

	new WPForms_Field();
} );

add_action( 'fluentform/loaded', static function () {
	require_once __DIR__ . '/includes/class-fluent-forms-field.php';

	new Fluent_Forms_Field();
} );

add_filter( 'ninja_forms_register_fields', static function ( $fields ) {
	require_once __DIR__ . '/includes/class-ninja-forms-field.php';

	$fields[ FIELD_TYPE ] = new Ninja_Forms_Field();

	return $fields;
} );

if ( is_admin() ) {
	require_once __DIR__ . '/includes/settings.php';
}
