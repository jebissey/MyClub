import ApiClient from '/app/modules/Common/js/ApiClient.js';
import { showToast, showOverlay, hideOverlay } from './ui.js';

const api = new ApiClient();

export default class EmailForm {
    #quota   = null;
    #members = null;

    constructor(quota, members) {
        this.#quota   = quota;
        this.#members = members;
    }

    bindEvents() {
        document.getElementById('btn-send').addEventListener('click',
            () => this.#onSendClick());

        document.getElementById('btn-confirm-send').addEventListener('click',
            () => this.#onConfirmSend());

        document.getElementById('btn-test').addEventListener('click',
            () => this.#onTestClick());
    }

    // ── Private ─────────────────────────────────────────────────────────────────

    #resolveReplyTo() {
        return document.getElementById('reply-to-select')?.value || null;
    }

    #validateForm() {
        const subject = document.getElementById('email-subject').value.trim();
        const content = tinymce.get('tinymce-email')?.getContent()?.trim();

        if (!subject) {
            showToast(window.t('communication.email.subject_required'), false);
            document.getElementById('email-subject').focus();
            return null;
        }
        if (!content || content === '<p><br></p>') {
            showToast(window.t('communication.email.content_required'), false);
            return null;
        }
        return { subject, content };
    }

    // @phpContract data: CommunicationSendPayload
    async #onTestClick() {
        const fields = this.#validateForm();
        if (!fields) return;

        showOverlay();
        try {
            const payload = {
                subject:       fields.subject,
                content:       fields.content,
                recipient_ids: [window.connectedPersonId],
                reply_to:      this.#resolveReplyTo(),
            };

            const response = await api.post('/api/communication/send', payload);
            const data     = response.data ?? {};

            if (response.success) {
                showToast(`✓ ${data.toast ?? ''}`, true);
            } else {
                showToast(`✗ ${response.message ?? window.t('communication.email.send_error')}`, false);
            }
        } catch (e) {
            console.error('Test send error:', e);
            showToast(`✗ ${window.t('communication.email.unexpected_error')}`, false);
        } finally {
            hideOverlay();
        }
    }

    #onSendClick() {
        const fields = this.#validateForm();
        if (!fields) return;

        const count     = this.#members.getCheckedIds().length;
        const quotaLine = this.#quota.buildConfirmQuotaLine();

        // Use the correct i18n key and {count} placeholder
        const confirmText = window.t('communication.email.confirm_send', { count });

        document.getElementById('modal-confirm-body').innerHTML = `
            <p>${confirmText}</p>
            ${quotaLine ? `<p class="text-muted small mb-0">${quotaLine}</p>` : ''}
        `;

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modal-confirm')
        ).show();
    }

    // @phpContract data: CommunicationSendPayload
    async #onConfirmSend() {
        bootstrap.Modal.getInstance(
            document.getElementById('modal-confirm')
        ).hide();

        showOverlay();
        try {
            const payload = {
                subject:       document.getElementById('email-subject').value.trim(),
                content:       tinymce.get('tinymce-email')?.getContent() ?? '',
                recipient_ids: this.#members.getCheckedIds(),
                reply_to:      this.#resolveReplyTo(),
            };

            const response = await api.post('/api/communication/send', payload);
            const data     = response.data ?? {};

            if (data.quota) this.#quota.applyResponse(data.quota);

            if (data.quotaHit) {
                showToast(`✗ ${data.toast}`, false);
            } else if (response.success) {
                showToast(`✓ ${data.toast}`, true);
                document.getElementById('email-subject').value = '';
                tinymce.get('tinymce-email')?.setContent('');
                this.#members.clearSelection();
            } else {
                showToast(`✗ ${response.message ?? window.t('communication.email.send_error')}`, false);
            }
        } catch (e) {
            console.error('Send error:', e);
            showToast(`✗ ${window.t('communication.email.unexpected_error')}`, false);
        } finally {
            hideOverlay();
        }
    }
}
