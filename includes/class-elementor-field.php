<?php

namespace QuerCoder\YandexSmartCaptcha;

use ElementorPro\Modules\Forms\Fields\Field_Base;

defined( 'ABSPATH' ) || exit;

final class Elementor_Field extends Field_Base {

	public function __construct() {
		parent::__construct();

		add_action( 'elementor/preview/init', array( $this, 'register_editor_preview' ) );
	}

	public function get_type(): string {
		return 'qc_yandex_smartcaptcha';
	}

	public function get_name(): string {
		return 'Yandex SmartCaptcha';
	}

	public function render( $item, $item_index, $form ): void {
		// widget_markup() escapes all values and returns the complete field markup.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo widget_markup( 'form_fields[' . $item['custom_id'] . ']' );
	}

	public function validation( $field, $record, $ajax_handler ): void {
		$error = verify_token( $field['raw_value'] ?? null );

		if ( $error ) {
			$ajax_handler->add_error( $field['id'], esc_html( $error->get_error_message() ) );
		}
	}

	public function process_field( $field, $record, $ajax_handler ): void {
		$record->remove_field( $field['id'] );
	}

	public function register_editor_preview(): void {
		add_action( 'wp_footer', array( $this, 'print_editor_preview' ), 30 );
	}

	public function print_editor_preview(): void {
		$hook = wp_json_encode( 'elementor_pro/forms/content_template/field/' . $this->get_type() );
		$label = wp_json_encode( $this->get_name() );

		wp_print_inline_script_tag(
			"jQuery(function () {
				if (window.elementor && elementor.hooks) {
					elementor.hooks.addFilter({$hook}, function () {
						return '<span>' + {$label} + '</span>';
					});
				}
			});"
		);
	}
}
