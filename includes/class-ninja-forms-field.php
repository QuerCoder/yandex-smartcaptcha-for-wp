<?php
/**
 * Ninja Forms field integration.
 *
 * @package QuerCoder\YandexSmartCaptcha
 */

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

final class Ninja_Forms_Field extends \NF_Abstracts_Field {
	protected $_name = FIELD_TYPE;
	protected $_type = FIELD_TYPE;
	protected $_section = 'misc';
	protected $_icon = 'shield';
	protected $_templates = 'yandex-smartcaptcha';
	protected $_test_value = '';
	protected $_settings = array( 'label', 'classes' );

	public function __construct() {
		parent::__construct();

		$this->_nicename = 'Yandex SmartCaptcha';

		add_filter( 'nf_sub_hidden_field_types', array( $this, 'hide_field_type' ) );
		add_filter( 'ninja_forms_field_template_file_paths', array( $this, 'add_template_path' ) );
	}

	public function localize_settings( $settings, $form ): array {
		// Ninja Forms adds the instance-specific input ID when it renders the template.
		$settings['ysc_form_captcha_markup'] = widget_markup( 'nf-field-[field-id]', 'nf-field-[field-id]' );

		if ( is_configured() ) {
			wp_enqueue_script(
				'ysc-form-captcha-ninja-forms',
				plugins_url( 'assets/ninja-forms.js', PLUGIN_FILE ),
				array( SLUG, 'nf-front-end' ),
				VERSION,
				true
			);
		}

		return $settings;
	}

	public function validate( $field, $data ) {
		$error = verify_token( $data['fields'][ $field['id'] ]['qc_ysc_token'] ?? null );

		return $error ? array(
			'slug'    => 'ysc-form-captcha-verification',
			'message' => esc_html( $error->get_error_message() ),
		) : false;
	}

	public function process( $field, $data ): array {
		unset( $data['fields'][ $field['id'] ]['qc_ysc_token'] );

		return $data;
	}

	public function hide_field_type( $types ): array {
		$types[] = FIELD_TYPE;

		return $types;
	}

	public function add_template_path( $paths ): array {
		$paths[] = plugin_dir_path( PLUGIN_FILE ) . 'assets/';

		return $paths;
	}
}
