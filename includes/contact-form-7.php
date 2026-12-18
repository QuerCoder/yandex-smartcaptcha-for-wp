<?php

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

const CF7_TAG = 'yandex_smartcaptcha';
const CF7_TOKENS = '_qc_ysc_token';

add_action( 'wpcf7_init', static function () {
	wpcf7_add_form_tag(
		CF7_TAG,
		__NAMESPACE__ . '\render_cf7_field',
		array(
			'name-attr'     => true,
			'display-block' => true,
			'do-not-store'  => true,
			'not-for-mail'  => true,
		)
	);
} );

function render_cf7_field( \WPCF7_FormTag $tag ): string {
	if ( '' === $tag->name ) {
		return '';
	}

	return sprintf(
		'<div class="wpcf7-form-control-wrap" data-name="%1$s">%2$s%3$s</div>',
		esc_attr( $tag->name ),
		widget_markup( CF7_TOKENS . '[' . $tag->name . ']' ),
		wpcf7_get_validation_error( $tag->name )
	);
}

add_filter( 'wpcf7_validate', static function ( $result, $tags ) {
	if ( ! $result->is_valid() ) {
		return $result;
	}

	foreach ( $tags as $tag ) {
		if ( CF7_TAG !== $tag->type ) {
			continue;
		}

		// CF7 handles request authorization. verify_token() validates the opaque token.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$value = wp_unslash( $_POST[ CF7_TOKENS ][ $tag->name ] ?? '' );
		$error = verify_token( $value );

		if ( $error ) {
			$result->invalidate( $tag, $error );
		}
	}

	return $result;
}, 20, 2 );

add_filter( 'wpcf7_posted_data', static function ( array $data ): array {
	if ( isset( $data['smart-token'] ) && wpcf7_scan_form_tags( array( 'type' => CF7_TAG ) ) ) {
		unset( $data['smart-token'] );
	}

	return $data;
} );
