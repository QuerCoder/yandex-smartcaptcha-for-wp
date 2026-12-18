<?php
/**
 * WPForms field integration.
 *
 * @package QuerCoder\YandexSmartCaptcha
 */

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

final class WPForms_Field extends \WPForms_Field {
	public function init(): void {
		$this->name  = 'Yandex SmartCaptcha';
		$this->type  = FIELD_TYPE;
		$this->icon  = 'fa fa-shield';
		$this->order = 200;

		add_filter( "wpforms_pro_admin_entries_edit_is_field_displayable_{$this->type}", '__return_false', 20 );
	}

	public function field_options( $field ): void {
		$this->field_option( 'basic-options', $field, array( 'markup' => 'open' ) );
		$this->field_option( 'label', $field );
		$this->field_option( 'basic-options', $field, array( 'markup' => 'close' ) );
	}

	public function field_preview( $field ): void {
		$this->field_preview_option( 'label', $field );
		echo '<div>' . esc_html( $this->name ) . '</div>';
	}

	public function field_display( $field, $deprecated, $form_data ): void {
		// widget_markup() escapes all values and returns the complete field markup.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo widget_markup( sprintf( 'wpforms[fields][%d]', $field['id'] ), sprintf( 'wpforms-%d-field_%d', $form_data['id'], $field['id'] ) );
	}

	public function validate( $field_id, $field_submit, $form_data ): void {
		$error = verify_token( $field_submit );

		if ( $error ) {
			wpforms()->obj( 'process' )->errors[ $form_data['id'] ][ $field_id ] = esc_html( $error->get_error_message() );
		}
	}

	public function format( $field_id, $field_submit, $form_data ): void {
		// CAPTCHA tokens are used only during validation.
	}
}
