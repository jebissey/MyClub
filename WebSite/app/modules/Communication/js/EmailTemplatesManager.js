import ApiClient from '/app/modules/Common/js/ApiClient.js';
import { t } from '/app/modules/Common/js/i18n.js';
const api = new ApiClient();
export default class EmailTemplatesManager {
    #templates = [];
    #placeholders = [];
    #currentKey = null;
    #modal = null;
    #select = null;
    #subjectInput = null;
    #bodyInput = null;
    #placeholdersEl = null;
    #saveBtn = null;
    #contact = null;
    /**
     * @param {import('./ContactManager.js').default} contactManager
     */
    constructor(contactManager) {
        this.#contact = contactManager;
        this.#select = document.getElementById('email-template-select');
        this.#subjectInput = document.getElementById('email-template-subject');
        this.#bodyInput = document.getElementById('email-template-body');
        this.#placeholdersEl = document.getElementById('email-template-placeholders');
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
    // @phpContract a, b: EmailTemplateItem
    async #open() {
        try {
            const response = await api.get('/api/communication/email-templates');
            if (!response.success || !response.data?.templates) {
                this.#toast(t('communication.email_templates.error'), false);
                return;
            }
            this.#templates = response.data.templates
                .sort((a, b) => a.label.localeCompare(b.label, document.documentElement.lang || undefined));
            this.#placeholders = response.data.placeholders ?? [];
            this.#fillSelect();
            if (this.#templates.length > 0) {
                this.#currentKey = this.#templates[0].key;
                this.#select.value = this.#currentKey;
                this.#fillForm(this.#templates[0]);
            }
            this.#modal?.show();
        }
        catch {
            this.#toast(t('communication.email_templates.error'), false);
        }
    }
    // @phpContract tpl: EmailTemplateItem
    #fillSelect() {
        if (!this.#select)
            return;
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
        if (tpl)
            this.#fillForm(tpl);
    }
    // @phpContract tpl: EmailTemplateItem
    #fillForm(tpl) {
        if (this.#subjectInput)
            this.#subjectInput.value = tpl.subject ?? '';
        if (this.#bodyInput)
            this.#bodyInput.value = tpl.body ?? '';
        this.#fillPlaceholders(tpl);
    }
    // @phpContract tpl: EmailTemplateItem
    // @phpContract placeholder: EmailPlaceholder
    #fillPlaceholders(tpl) {
        if (!this.#placeholdersEl)
            return;
        this.#placeholdersEl.replaceChildren(...this.#placeholders.map((placeholder) => {
            const { name, description } = placeholder;
            const row = document.createElement('tr');
            if (!tpl.placeholders?.includes(name))
                row.className = 'opacity-50';
            const code = document.createElement('code');
            code.textContent = `{${name}}`;
            row.insertCell().append(code);
            const cell = row.insertCell();
            cell.textContent = description;
            if (tpl.required === name) {
                const badge = document.createElement('span');
                badge.className = 'badge text-bg-warning ms-2';
                badge.textContent = t('communication.email_templates.placeholders.required');
                cell.append(badge);
            }
            return row;
        }));
    }
    async #save() {
        try {
            // 1. Persist contact email + from-name
            await this.#contact.saveSettings();
            // 2. Persist the currently selected template (if any)
            if (this.#currentKey) {
                const response = await api.post('/api/communication/email-templates', {
                    key: this.#currentKey,
                    subject: this.#subjectInput?.value ?? '',
                    body: this.#bodyInput?.value ?? '',
                });
                if (!response.success) {
                    this.#toast(t('communication.email_templates.error'), false);
                    return;
                }
                const tpl = this.#templates.find((x) => x.key === this.#currentKey);
                if (tpl) {
                    tpl.subject = this.#subjectInput?.value ?? '';
                    tpl.body = this.#bodyInput?.value ?? '';
                }
                this.#toast(response.data?.toast ?? t('communication.email_templates.saved'), true);
            }
            else {
                // Only settings were saved
                this.#toast(t('communication.email_templates.saved'), true);
            }
        }
        catch {
            this.#toast(t('communication.email_templates.error'), false);
        }
    }
    #toast(message, success) {
        const toastEl = document.getElementById('result-toast');
        const bodyEl = document.getElementById('toast-body');
        if (!toastEl || !bodyEl || !message)
            return;
        bodyEl.textContent = message;
        toastEl.classList.toggle('bg-success', !!success);
        toastEl.classList.toggle('bg-danger', !success);
        bootstrap.Toast.getOrCreateInstance(toastEl).show();
    }
}
