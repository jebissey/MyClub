import ApiClient from '/app/modules/Common/js/ApiClient.js';

const api = new ApiClient();

export default class ContactManager {
    #emailInput  = null;
    #emailStatus = null;
    #fromInput   = null;
    #fromStatus  = null;

    constructor() {
        this.#emailInput  = document.getElementById('contact-email-input');
        this.#emailStatus = document.getElementById('contact-email-status');
        this.#fromInput   = document.getElementById('email-from-name-input');
        this.#fromStatus  = document.getElementById('email-from-name-status');
    }

    bindEvents() {
        this.#emailInput?.addEventListener('blur', () => this.#onEmailBlur());
        this.#fromInput?.addEventListener('blur', () => this.#onFromNameBlur());
    }

    // ── Private ─────────────────────────────────────────────────────────────────

    async #onEmailBlur() {
        const value = this.#emailInput.value.trim();

        if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            this.#setStatus(this.#emailStatus, '✗', 'text-danger');
            return;
        }

        try {
            const response = await api.post('/api/communication/contact-email', { value });
            this.#setStatus(
                this.#emailStatus,
                response.success ? '✓' : '✗',
                response.success ? 'text-success' : 'text-danger'
            );
        } catch {
            this.#setStatus(this.#emailStatus, '✗', 'text-danger');
        }

        setTimeout(() => this.#setStatus(this.#emailStatus, '', ''), 3000);
    }

    async #onFromNameBlur() {
        const value = this.#fromInput.value.trim();

        if (value && /[\r\n"<>]/.test(value)) {
            this.#setStatus(this.#fromStatus, '✗', 'text-danger');
            return;
        }

        try {
            const response = await api.post('/api/communication/from-name', { value });
            this.#setStatus(
                this.#fromStatus,
                response.success ? '✓' : '✗',
                response.success ? 'text-success' : 'text-danger'
            );
        } catch {
            this.#setStatus(this.#fromStatus, '✗', 'text-danger');
        }

        setTimeout(() => this.#setStatus(this.#fromStatus, '', ''), 3000);
    }

    #setStatus(el, icon, colorClass) {
        if (!el) return;
        el.textContent = icon;
        el.className   = `input-group-text px-2 ${colorClass}`.trim();
    }
}
