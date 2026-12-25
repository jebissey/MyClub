import ApiClient from '/app/modules/Common/js/ApiClient.js';

const api = new ApiClient();

export default class ContactManager {
    #emailInput = null;
    #fromInput  = null;

    constructor() {
        this.#emailInput = document.getElementById('contact-email-input');
        this.#fromInput  = document.getElementById('email-from-name-input');
    }

    bindEvents() {
        // Settings are saved only when the dialog is confirmed (see EmailTemplatesManager).
    }

    /**
     * Persist contact email and from-name settings.
     * Called by EmailTemplatesManager when the user clicks Save.
     * @throws {Error} when validation fails or the API returns an error
     */
    async saveSettings() {
        const emailValue = this.#emailInput?.value.trim() ?? '';
        const fromValue  = this.#fromInput?.value.trim() ?? '';

        if (emailValue && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
            throw new Error('invalid_email');
        }

        if (fromValue && /[\r\n"<>]/.test(fromValue)) {
            throw new Error('invalid_from_name');
        }

        const [emailRes, fromRes] = await Promise.all([
            api.post('/api/communication/contact-email', { value: emailValue }),
            api.post('/api/communication/from-name', { value: fromValue }),
        ]);

        if (!emailRes.success || !fromRes.success) {
            throw new Error('save_failed');
        }
    }
}
