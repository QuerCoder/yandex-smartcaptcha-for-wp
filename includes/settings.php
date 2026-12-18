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
			esc_html__( 'Settings', 'spam-protection-with-yandex-smartcaptcha' ) . '</a>'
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

	add_settings_section( 'ysc-form-captcha-keys', '', '__return_empty_string', SLUG );
	add_settings_field(
		'ysc-form-captcha-client',
		__( 'Client key', 'spam-protection-with-yandex-smartcaptcha' ),
		__NAMESPACE__ . '\render_client_key',
		SLUG,
		'ysc-form-captcha-keys',
		array( 'label_for' => 'ysc-form-captcha-client' )
	);
	add_settings_field(
		'ysc-form-captcha-server',
		__( 'Server key', 'spam-protection-with-yandex-smartcaptcha' ),
		__NAMESPACE__ . '\render_server_key',
		SLUG,
		'ysc-form-captcha-keys',
		array( 'label_for' => 'ysc-form-captcha-server' )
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
				__( 'Enter the matching server key when setting or changing the client key.', 'spam-protection-with-yandex-smartcaptcha' )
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
	<input type="text" class="regular-text" id="ysc-form-captcha-client" name="<?php echo esc_attr( OPTION ); ?>[client]" value="<?php echo esc_attr( $keys['client'] ); ?>" autocapitalize="off" spellcheck="false" aria-describedby="ysc-form-captcha-client-description" />
	<p class="description" id="ysc-form-captcha-client-description"><?php esc_html_e( 'Clear the client key and save to remove both keys.', 'spam-protection-with-yandex-smartcaptcha' ); ?></p>
	<?php
}

function render_server_key(): void {
	$keys = get_keys();
	?>
	<input type="password" class="regular-text" id="ysc-form-captcha-server" name="<?php echo esc_attr( OPTION ); ?>[server]" autocomplete="new-password" spellcheck="false" aria-describedby="ysc-form-captcha-server-description" />
	<p class="description" id="ysc-form-captcha-server-description">
		<?php if ( '' !== $keys['server'] ) : ?>
			<?php esc_html_e( 'A server key is saved. Leave this field empty to keep it.', 'spam-protection-with-yandex-smartcaptcha' ); ?>
		<?php else : ?>
			<?php esc_html_e( 'Enter the server key from Yandex Cloud.', 'spam-protection-with-yandex-smartcaptcha' ); ?>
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
			<a href="https://yandex.cloud/en/docs/smartcaptcha/quickstart"><?php esc_html_e( 'Create a CAPTCHA and get your keys in Yandex Cloud', 'spam-protection-with-yandex-smartcaptcha' ); ?></a>
		</p>
		<form method="post" action="options.php">
			<?php
			settings_fields( SLUG );
			do_settings_sections( SLUG );
			submit_button();
			?>
		</form>
		<h2><?php esc_html_e( 'Protect a form', 'spam-protection-with-yandex-smartcaptcha' ); ?></h2>
		<ul class="ul-disc">
			<li><?php esc_html_e( 'Contact Form 7', 'spam-protection-with-yandex-smartcaptcha' ); ?> — <?php esc_html_e( 'Add this form-tag before the submit button.', 'spam-protection-with-yandex-smartcaptcha' ); ?> <code>[yandex_smartcaptcha smartcaptcha]</code></li>
			<li><?php esc_html_e( 'Elementor Pro', 'spam-protection-with-yandex-smartcaptcha' ); ?> — <?php esc_html_e( 'In the Form widget, add a field of type Yandex SmartCaptcha. Put it on the last step of a multi-step form.', 'spam-protection-with-yandex-smartcaptcha' ); ?></li>
			<li>WPForms, Fluent Forms, Ninja Forms — <?php esc_html_e( 'Add the Yandex SmartCaptcha field in the form builder and save the form.', 'spam-protection-with-yandex-smartcaptcha' ); ?></li>
		</ul>
	</div>
	<?php
}
