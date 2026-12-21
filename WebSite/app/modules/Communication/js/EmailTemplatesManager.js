import ApiClient from '/app/modules/Common/js/ApiClient.js';
import { t } from '/app/modules/Common/js/i18n.js';

const api = new ApiClient();

export default class EmailTemplatesManager {
    #templates = [];
    #currentKey = null;
    #modal = null;
    #select = null;
    #subjectInput = null;
    #bodyInput = null;
    #helpEl = null;
    #saveBtn = null;

    constructor() {
        this.#select = document.getElementById('email-template-select');
        this.#subjectInput = document.getElementById('email-template-subject');
        this.#bodyInput = document.getElementById('email-template-body');
        this.#helpEl = document.getElementById('email-template-placeholders-help');
        this.#saveBtn = document.getElementById('btn-save-email-template');

        const modalEl = document.getElementById('modal-email-templates');
        if (modalEl && window.bootstrap?.Modal) {
            this.#modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        }
    }

    bindEvents() {
        document.getElementById('btn-email-templates')?.addEventListener('click', () => this.#open());
        this.#select?.addEventListener('change', () => this.#onSelectChange());
        this.#saveBtn?.addEventListener('click', () => this.#save());
    }

    async #open() {
        try {
            const response = await api.get('/api/communication/email-templates');
            if (!response.success || !response.data?.templates) {
                this.#toast(t('communication.email_templates.error'), false);
                return;
            }
            this.#templates = response.data.templates;
            this.#fillSelect();
            if (this.#templates.length > 0) {
                this.#currentKey = this.#templates[0].key;
                this.#select.value = this.#currentKey;
                this.#fillForm(this.#templates[0]);
            }
            this.#modal?.show();
        } catch {
            this.#toast(t('communication.email_templates.error'), false);
        }
    }

    #fillSelect() {
        if (!this.#select) return;
        this.#select.innerHTML = '';
        for (const tpl of this.#templates) {
            const opt = document.createElement('option');
            opt.value = tpl.key;
            opt.textContent = tpl.label;
            this.#select.appendChild(opt);
        }
    }

    #onSelectChange() {
        this.#currentKey = this.#select?.value ?? null;
        const tpl = this.#templates.find((x) => x.key === this.#currentKey);
        if (tpl) this.#fillForm(tpl);
    }

    #fillForm(tpl) {
        if (this.#subjectInput) this.#subjectInput.value = tpl.subject ?? '';
        if (this.#bodyInput) this.#bodyInput.value = tpl.body ?? '';
        if (this.#helpEl) {
            const list = (tpl.placeholders ?? []).map((p) => `{${p}}`).join(', ');
            this.#helpEl.textContent = t('communication.email_templates.placeholders.help')
                .replace('{placeholders}', list);
        }
    }

    async #save() {
        if (!this.#currentKey) return;
        try {
            const response = await api.post('/api/communication/email-templates', {
                key: this.#currentKey,
                subject: this.#subjectInput?.value ?? '',
                body: this.#bodyInput?.value ?? '',
            });
            if (response.success) {
                const tpl = this.#templates.find((x) => x.key === this.#currentKey);
                if (tpl) {
                    tpl.subject = this.#subjectInput?.value ?? '';
                    tpl.body = this.#bodyInput?.value ?? '';
                }
                this.#toast(
                    response.data?.toast ?? t('communication.email_templates.saved'),
                    true
                );
            } else {
                this.#toast(t('communication.email_templates.error'), false);
            }
        } catch {
            this.#toast(t('communication.email_templates.error'), false);
        }
    }

    #toast(message, success) {
        const toastEl = document.getElementById('result-toast');
        const bodyEl = document.getElementById('toast-body');
        if (!toastEl || !bodyEl || !message) return;
        bodyEl.textContent = message;
        toastEl.classList.toggle('bg-success', !!success);
        toastEl.classList.toggle('bg-danger', !success);
        bootstrap.Toast.getOrCreateInstance(toastEl).show();
    }
}