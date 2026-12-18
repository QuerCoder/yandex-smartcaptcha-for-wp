(() => {
	'use strict';

	nfRadio.channel('qc_smartcaptcha').reply('get:submitData', (field) => {
		const input = document.getElementById('nf-field-' + field.id);
		field.qc_ysc_token = input?.value ?? '';
		return field;
	});

	document.addEventListener('ysc-form-captcha-verified', (event) => {
		const input = event.target;
		const prefix = 'nf-field-';
		if (input.id.startsWith(prefix) && input.closest('.nf-form-cont')) {
			nfRadio.channel('fields').request('remove:error', input.id.slice(prefix.length), 'ysc-form-captcha-verification');
		}
	});

	nfRadio.channel('forms').on('submit:response', (response, status, xhr, id) => {
		if (response?.errors?.nonce) {
			return;
		}

		const formId = id ?? response?.data?.form_id;
		const container = document.getElementById('nf-form-' + formId + '-cont');
		container?.dispatchEvent(new Event('ysc-form-captcha-reset', { bubbles: true }));
	});
})();
