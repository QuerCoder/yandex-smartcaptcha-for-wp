<?php

namespace QuerCoder\YandexSmartCaptcha;

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', static function () {
	add_options_page(
		'Yandex SmartCaptcha',
		'Yandex SmartCaptcha',
		'manage_options',
		SLUG,
		__NAMESPACE__ . '\render_settings'
	);
} );

add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), static function ( array $links ): array {
	if ( current_user_can( 'manage_options' ) ) {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'options-general.php?page=' . SLUG ) ) . '">' .
			esc_html__( 'Settings', 'quercoder-captcha-for-yandex-smartcaptcha' ) . '</a>'
		);
	}

	return $links;
} );

add_action( 'admin_init', static function () {
	register_setting(
		SLUG,
		OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => __NAMESPACE__ . '\sanitize_keys',
			'show_in_rest'      => false,
		)
	);

	add_settings_section( 'qc_ysc_keys', '', '__return_empty_string', SLUG );
	add_settings_field(
		'qc-ysc-client',
		__( 'Client key', 'quercoder-captcha-for-yandex-smartcaptcha' ),
		__NAMESPACE__ . '\render_client_key',
		SLUG,
		'qc_ysc_keys',
		array( 'label_for' => 'qc-ysc-client' )
	);
	add_settings_field(
		'qc-ysc-server',
		__( 'Server key', 'quercoder-captcha-for-yandex-smartcaptcha' ),
		__NAMESPACE__ . '\render_server_key',
		SLUG,
		'qc_ysc_keys',
		array( 'label_for' => 'qc-ysc-server' )
	);
} );

function sanitize_keys( $value ): array {
	$client = sanitize_text_field( $value['client'] ?? '' );
	$server = sanitize_text_field( $value['server'] ?? '' );

	if ( '' === $client ) {
		return array( 'client' => '', 'server' => '' );
	}

	$saved = get_keys();
	if ( '' === $server ) {
		if ( $client !== $saved['client'] || '' === $saved['server'] ) {
			add_settings_error(
				OPTION,
				'server_key_required',
				__( 'Enter the matching server key when setting or changing the client key.', 'quercoder-captcha-for-yandex-smartcaptcha' )
			);

			return $saved;
		}

		$server = $saved['server'];
	}

	return array( 'client' => $client, 'server' => $server );
}

function render_client_key(): void {
	$keys = get_keys();
	?>
	<input type="text" class="regular-text" id="qc-ysc-client" name="<?php echo esc_attr( OPTION ); ?>[client]" value="<?php echo esc_attr( $keys['client'] ); ?>" autocapitalize="off" spellcheck="false" aria-describedby="qc-ysc-client-description" />
	<p class="description" id="qc-ysc-client-description"><?php esc_html_e( 'Clear the client key and save to remove both keys.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?></p>
	<?php
}

function render_server_key(): void {
	$keys = get_keys();
	?>
	<input type="password" class="regular-text" id="qc-ysc-server" name="<?php echo esc_attr( OPTION ); ?>[server]" autocomplete="new-password" spellcheck="false" aria-describedby="qc-ysc-server-description" />
	<p class="description" id="qc-ysc-server-description">
		<?php if ( '' !== $keys['server'] ) : ?>
			<?php esc_html_e( 'A server key is saved. Leave this field empty to keep it.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?>
		<?php else : ?>
			<?php esc_html_e( 'Enter the server key from Yandex Cloud.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?>
		<?php endif; ?>
	</p>
	<?php
}

function render_settings(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Yandex SmartCaptcha</h1>
		<p>
			<a href="https://yandex.cloud/en/docs/smartcaptcha/quickstart"><?php esc_html_e( 'Create a CAPTCHA and get your keys in Yandex Cloud', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?></a>
		</p>
		<form method="post" action="options.php">
			<?php
			settings_fields( SLUG );
			do_settings_sections( SLUG );
			submit_button();
			?>
		</form>
		<h2><?php esc_html_e( 'Protect a form', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?></h2>
		<ul class="ul-disc">
			<li><?php esc_html_e( 'Contact Form 7', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?> — <?php esc_html_e( 'Add this form-tag before the submit button.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?> <code>[yandex_smartcaptcha smartcaptcha]</code></li>
			<li><?php esc_html_e( 'Elementor Pro', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?> — <?php esc_html_e( 'In the Form widget, add a field of type Yandex SmartCaptcha. Put it on the last step of a multi-step form.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?></li>
			<li>WPForms, Fluent Forms, Ninja Forms — <?php esc_html_e( 'Add the Yandex SmartCaptcha field in the form builder and save the form.', 'quercoder-captcha-for-yandex-smartcaptcha' ); ?></li>
		</ul>
	</div>
	<?php
}
