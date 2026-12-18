(() => {
	'use strict';

	const selector = '.ysc-form-captcha';
	const widgets = new Map();
	const readyCallback = 'yscFormCaptchaReady';
	let loading;

	function loadApi() {
		if (window.smartCaptcha) {
			return Promise.resolve(window.smartCaptcha);
		}

		if (!loading) {
			loading = new Promise((resolve, reject) => {
				const script = document.createElement('script');
				const timeout = window.setTimeout(fail, 15000);

				function cleanup() {
					window.clearTimeout(timeout);
					delete window[readyCallback];
				}

				function fail() {
					cleanup();
					script.remove();
					reject();
				}

				window[readyCallback] = () => {
					if (!window.smartCaptcha) {
						fail();
						return;
					}

					cleanup();
					resolve(window.smartCaptcha);
				};

				script.src = 'https://smartcaptcha.cloud.yandex.ru/captcha.js?render=onload&onload=' + readyCallback;
				script.async = true;
				script.addEventListener('error', fail, { once: true });
				document.head.append(script);
			}).catch(() => {
				loading = undefined;
				throw new Error('SmartCaptcha could not be loaded.');
			});
		}

		return loading;
	}

	function clearToken(widget, message = '') {
		widget.input.value = '';
		widget.status.textContent = message;
	}

	function reset(widget, message = '') {
		clearToken(widget, message);
		widget.api.reset(widget.id);
	}

	async function render(element) {
		const widget = {
			input: element.querySelector('.ysc-form-captcha-token'),
			status: element.querySelector('.ysc-form-captcha-status')
		};
		widgets.set(element, widget);
		clearToken(widget);

		try {
			const api = await loadApi();
			if (widgets.get(element) !== widget || !element.isConnected) {
				return;
			}

			widget.api = api;
			widget.id = api.render(element.querySelector('.ysc-form-captcha-widget'), {
				sitekey: element.dataset.sitekey,
				hl: element.dataset.language,
				callback(token) {
					if (!widget.failed) {
						widget.input.value = token;
						widget.status.textContent = '';
						widget.input.dispatchEvent(new Event('ysc-form-captcha-verified', { bubbles: true }));
					}
				}
			});

			api.subscribe(widget.id, 'token-expired', () => reset(widget, element.dataset.required));
			api.subscribe(widget.id, 'network-error', () => clearToken(widget, element.dataset.unavailable));
			api.subscribe(widget.id, 'javascript-error', () => {
				widget.failed = true;
				clearToken(widget, element.dataset.unavailable);
			});
		} catch {
			widget.failed = true;
			clearToken(widget, element.dataset.unavailable);
		}
	}

	function scan(root) {
		const elements = Array.from(root.querySelectorAll(selector));

		if (root instanceof Element && root.matches(selector)) {
			elements.push(root);
		}

		for (const element of elements) {
			if (element.isConnected && !widgets.has(element)) {
				render(element);
			}
		}
	}

	document.addEventListener('formdata', (event) => {
		if (event.target.querySelector(selector)) {
			// The integration sends its own token field.
			event.formData.delete('smart-token');
		}
	}, true);

	document.addEventListener('submit', (event) => {
		const elements = event.target.querySelectorAll(selector);
		const verified = [];

		for (const element of elements) {
			const widget = widgets.get(element);
			// Ninja Forms submits from its field model and resets after its AJAX response.
			if (element.closest('.nf-form-cont')) {
				continue;
			}

			if (widget?.input.value) {
				const providerToken = element.querySelector('.ysc-form-captcha-widget input[name="smart-token"]');
				if (providerToken) {
					providerToken.disabled = true;
				}
				verified.push(widget);
				continue;
			}

			event.preventDefault();
			event.stopImmediatePropagation();
			element.querySelector('.ysc-form-captcha-status').textContent = widget?.failed
				? element.dataset.unavailable
				: element.dataset.required;
			element.scrollIntoView({ block: 'nearest' });
			return;
		}

		// Fluent Forms can throttle a submit event without sending the form.
		if (event.target.matches('.frm-fluent-form')) {
			return;
		}

		// Form builders read FormData during this submit event. Clear used tokens for retries.
		for (const widget of verified) {
			window.setTimeout(() => {
				if (widget.input.isConnected && widget.input.value) {
					reset(widget);
				}
			}, 0);
		}
	}, true);

	function resetFormWidgets(container) {
		for (const element of container.querySelectorAll(selector)) {
			const widget = widgets.get(element);
			if (widget?.input.value) {
				reset(widget);
			}
		}
	}

	document.addEventListener('reset', (event) => resetFormWidgets(event.target), true);
	document.addEventListener('ysc-form-captcha-reset', (event) => resetFormWidgets(event.target));

	for (const name of ['fluentform_submission_success', 'fluentform_submission_failed']) {
		document.addEventListener(name, (event) => {
			if (event.detail?.form instanceof HTMLFormElement) {
				resetFormWidgets(event.detail.form);
			}
		});
	}

	function init() {
		scan(document);
		new MutationObserver((mutations) => {
			for (const [element, widget] of widgets) {
				if (!element.isConnected) {
					widgets.delete(element);
					if (widget.id !== undefined) {
						widget.api.destroy(widget.id);
					}
				}
			}

			for (const mutation of mutations) {
				for (const node of mutation.addedNodes) {
					if (node instanceof Element) {
						scan(node);
					}
				}
			}
		}).observe(document.body, { childList: true, subtree: true });
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init, { once: true });
	} else {
		init();
	}
})();
