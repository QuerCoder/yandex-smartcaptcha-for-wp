<?php
/**
 * Fluent Forms field integration.
 *
 * @package QuerCoder\YandexSmartCaptcha
 */

namespace QuerCoder\YandexSmartCaptcha;

use FluentForm\App\Services\FormBuilder\BaseFieldManager;

defined( 'ABSPATH' ) || exit;

final class Fluent_Forms_Field extends BaseFieldManager {
	public function __construct() {
		parent::__construct( FIELD_TYPE, 'Yandex SmartCaptcha', array( 'captcha', 'yandex' ) );

		add_filter( 'fluentform/validate_input_item_' . FIELD_TYPE, array( $this, 'validate' ), 10, 3 );
		add_filter( 'fluentform/insert_response_data', array( $this, 'remove_tokens' ), 10, 3 );
	}

	public function getComponent(): array {
		return array(
			'index'          => 30,
			'element'        => FIELD_TYPE,
			'attributes'     => array(
				'name'  => FIELD_TYPE,
				'type'  => 'text',
				'value' => '',
			),
			'settings'       => array(
				'label'             => $this->title,
				'admin_field_label' => '',
				'validation_rules'  => array(),
			),
			'editor_options' => array(
				'title'    => $this->title,
				'icon_class' => 'ff-edit-recaptha',
				'template' => 'inputText',
			),
		);
	}

	public function getGeneralEditorElements(): array {
		return array();
	}

	public function getAdvancedEditorElements(): array {
		return array();
	}

	public function pushConditionalSupport( $items ): array {
		return $items;
	}

	public function render( $element, $form ): void {
		echo '<div class="ff-el-group"><div class="ff-el-input--content">';
		// widget_markup() escapes all values and returns the complete field markup.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo widget_markup( $element['attributes']['name'], $this->makeElementId( $element, $form ) );
		echo '</div></div>';
	}

	public function validate( $error, $field, $form_data ) {
		if ( $error ) {
			return $error;
		}

		$verification = verify_token( $form_data[ $field['name'] ] ?? null );

		return $verification ? $verification->get_error_message() : $error;
	}

	public function remove_tokens( $form_data, $form_id, $fields ): array {
		foreach ( $fields as $name => $field ) {
			if ( FIELD_TYPE === ( $field['raw']['element'] ?? $field['element'] ?? '' ) ) {
				unset( $form_data[ $name ] );
			}
		}

		return $form_data;
	}
}
