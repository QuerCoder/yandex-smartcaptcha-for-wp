<?php
/**
 * Plugin Name: Spam Protection with Yandex SmartCaptcha
 * Plugin URI: https://github.com/QuerCoder/yandex-smartcaptcha-for-wp
 * Description: Protect WordPress forms with Yandex SmartCaptcha.
 * Version: 1.0.0
 * Requires at least: 6.8
 * Requires PHP: 7.4
 * Author: QuerCoder
 * Author URI: https://github.com/QuerCoder
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: spam-protection-with-yandex-smartcaptcha
 * Domain Path: /languages
 *
 * @package QuerCoder\YandexSmartCaptcha
 * @author QuerCoder <vladfank@gmail.com>
 */

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

const PREVIOUS_PACKAGES = array(
	'yandex-smartcaptcha-for-wp/yandex-smartcaptcha-for-wp.php',
	'quercoder-captcha-for-yandex-smartcaptcha/quercoder-captcha-for-yandex-smartcaptcha.php',
);

if ( array_intersect(
	PREVIOUS_PACKAGES,
	array_merge(
		(array) get_option( 'active_plugins' ),
		array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) )
	)
) ) {
	add_action( 'admin_notices', static function () {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Deactivate the previous installation of this plugin to use Spam Protection with Yandex SmartCaptcha.', 'spam-protection-with-yandex-smartcaptcha' ) . '</p></div>';
		}
	} );
	return;
}

const VERSION = '1.0.0';
const SLUG = 'spam-protection-with-yandex-smartcaptcha';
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
