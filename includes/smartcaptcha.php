<?php

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

function get_keys(): array {
	return (array) get_option( OPTION, array() ) + array(
		'client' => '',
		'server' => '',
	);
}

function is_configured(): bool {
	$keys = get_keys();

	return '' !== $keys['client'] && '' !== $keys['server'];
}

function unavailable_message(): string {
	return __( 'SmartCaptcha is temporarily unavailable. Please try again later.', 'spam-protection-with-yandex-smartcaptcha' );
}

function required_message(): string {
	return __( 'Please complete the SmartCaptcha check.', 'spam-protection-with-yandex-smartcaptcha' );
}

function verify_token( $token ): ?\WP_Error {
	if ( ! is_configured() ) {
		return new \WP_Error( 'not_configured', unavailable_message() );
	}

	// Validate the shape of the opaque token without modifying its bytes.
	if ( ! is_string( $token ) || ! preg_match( '/\A[\x21-\x7E]{1,8192}\z/', $token ) ) {
		return new \WP_Error( 'missing_token', required_message() );
	}

	$keys = get_keys();
	$response = wp_remote_post(
		'https://smartcaptcha.cloud.yandex.ru/validate',
		array(
			'timeout'             => 5,
			'redirection'         => 0,
			'limit_response_size' => 4096,
			'body'                => array(
				'secret' => $keys['server'],
				'token'  => $token,
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new \WP_Error( 'service_error', unavailable_message() );
	}

	$result = json_decode( wp_remote_retrieve_body( $response ), true );
	$status = $result['status'] ?? '';

	if ( 'failed' === $status ) {
		return new \WP_Error( 'rejected_token', __( 'SmartCaptcha could not verify your response. Please complete the check again.', 'spam-protection-with-yandex-smartcaptcha' ) );
	}

	$host = $result['host'] ?? '';
	if ( 'ok' !== $status || ! is_string( $host ) || '' === $host ) {
		return new \WP_Error( 'invalid_response', unavailable_message() );
	}

	$url = wp_parse_url( home_url() );
	$site_host = $url['host'] ?? '';
	if ( function_exists( 'idn_to_ascii' ) && preg_match( '/[^\x00-\x7F]/', $site_host ) ) {
		$site_host = idn_to_ascii( $site_host ) ?: $site_host;
	}

	$default_ports = array( 'https' => 443, 'http' => 80 );
	$default_port = $default_ports[ $url['scheme'] ?? '' ] ?? null;
	if ( isset( $url['port'] ) && $default_port !== $url['port'] ) {
		$site_host .= ':' . $url['port'];
	}

	if ( 0 !== strcasecmp( $host, $site_host ) ) {
		return new \WP_Error( 'invalid_host', unavailable_message() );
	}

	return null;
}

function enqueue_widget_assets(): void {
	wp_enqueue_script( SLUG, plugins_url( 'assets/widget.js', PLUGIN_FILE ), array(), VERSION, true );
	wp_enqueue_style( SLUG, plugins_url( 'assets/widget.css', PLUGIN_FILE ), array(), VERSION );
}

function widget_markup( string $input_name, string $input_id = '', string $input_class = '' ): string {
	if ( ! is_configured() ) {
		return '<p role="status">' . esc_html( unavailable_message() ) . '</p>';
	}

	enqueue_widget_assets();

	$keys = get_keys();
	$locale = strtolower( strtok( determine_locale(), '_-' ) );
	$languages = array( 'ru', 'en', 'be', 'kk', 'tt', 'uk', 'uz', 'tr' );
	$language = in_array( $locale, $languages, true ) ? $locale : 'en';

	return sprintf(
		'<div class="ysc-form-captcha" data-sitekey="%1$s" data-language="%2$s" data-required="%3$s" data-unavailable="%4$s">
			<div class="ysc-form-captcha-widget"></div>
			<input class="ysc-form-captcha-token %6$s" type="hidden" name="%5$s" value="" %7$s/>
			<div class="ysc-form-captcha-status" role="status"></div>
			<noscript>%8$s</noscript>
		</div>',
		esc_attr( $keys['client'] ),
		esc_attr( $language ),
		esc_attr( required_message() ),
		esc_attr( unavailable_message() ),
		esc_attr( $input_name ),
		esc_attr( $input_class ),
		'' !== $input_id ? 'id="' . esc_attr( $input_id ) . '" ' : '',
		esc_html__( 'Enable JavaScript to complete SmartCaptcha.', 'spam-protection-with-yandex-smartcaptcha' )
	);
}
