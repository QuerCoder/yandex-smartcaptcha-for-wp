=== QuerCoder CAPTCHA for Yandex SmartCaptcha ===
Tags: captcha, smartcaptcha, anti-spam, contact forms
Requires at least: 6.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Adds Yandex SmartCaptcha to Contact Form 7, Elementor Pro, WPForms, Fluent Forms, and Ninja Forms.

== Description ==

Add the visible Yandex SmartCaptcha widget to individual forms. A protected submission requires a verified one-time token for the public site URL configured in WordPress. Protected forms reject submissions if SmartCaptcha is unavailable.

Maintained by QuerCoder (vladfank@gmail.com). [Source code and issue tracker](https://github.com/QuerCoder/yandex-smartcaptcha-for-wp)

= External service =

The plugin uses [Yandex SmartCaptcha](https://yandex.cloud/en/services/smartcaptcha). Once the site owner has configured the keys and added a SmartCaptcha field to a form, the visitor's browser loads the widget from Yandex. The service processes technical data about the visitor's browser and device. When a protected form is submitted, WordPress sends the verification token and the server key to Yandex Cloud. Other form values are excluded from this request.

[Terms of Use](https://yandex.com/legal/cloud_terms_smartcaptcha/en/) | [Privacy Policy](https://yandex.com/legal/confidential/)

== Installation ==

1. Install and activate the plugin.
2. [Create a CAPTCHA in Yandex Cloud](https://yandex.cloud/en/docs/smartcaptcha/quickstart) and add your public site domain to its allowed domains.
3. Save the client and server keys in Settings > Yandex SmartCaptcha.
4. For Contact Form 7, insert `[yandex_smartcaptcha smartcaptcha]` before the submit button. In Elementor Pro, add a field of type Yandex SmartCaptcha to the Form widget. In WPForms, Fluent Forms, or Ninja Forms, add the Yandex SmartCaptcha field in the form builder.
5. For a multi-step form, place the SmartCaptcha field on the final step. Save the form and test a submission on the published page.

== Frequently Asked Questions ==

= Which host does the plugin verify? =

The host returned by SmartCaptcha must match your WordPress Site Address (URL) under Settings > General. A non-default port is also checked.

= How do I upgrade from Yandex SmartCaptcha for WP 1.0.0? =

Deactivate the old plugin before activating this release. Your keys and the existing Contact Form 7 and Elementor Pro field settings carry over.

== Changelog ==

= 1.1.0 =
* Adds WPForms, Fluent Forms, and Ninja Forms fields.
* Uses the name QuerCoder CAPTCHA for Yandex SmartCaptcha for the WordPress.org directory.

= 1.0.0 =
* Adds Contact Form 7 and Elementor Pro integrations.
