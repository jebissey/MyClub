import AttributeManager from "./AttributeManager.js";
import NeedManager from "./NeedManager.js";
import { t } from "/app/modules/Common/js/i18n.js";

export default class EventFormManager {
    constructor(apiClient) {
        this.api = apiClient;
        this.modal = document.getElementById('eventModal');
        this.form = document.getElementById('eventForm');
        this.attributeManager = new AttributeManager(this.api);
        this.needManager = new NeedManager(this.api);
        this.formMode = document.getElementById('formMode');
        this.eventId = document.getElementById('eventId');
        this.setupEventListeners();
    }

    setupEventListeners() {
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));

        document.querySelector('[data-bs-target="#eventModal"]')?.addEventListener('click', () => {
            this.openCreateModal();
        });

        document.getElementById('eventTypeInput')
            ?.addEventListener('change', () => this._syncAudienceVisibility());
    }

    openCreateModal() {
        document.getElementById('eventModalLabel').textContent = t('events.form.create_title');
        document.getElementById('submitEventBtn').textContent = t('events.form.create');
        this.formMode.value = 'create';

        const eventTypeId = document.getElementById('eventTypeInput')?.value;
        if (eventTypeId) {
            this.attributeManager._loadAttributesByEventType(eventTypeId);
        }

        this.attributeManager.reset();
        this.needManager.reset();

        document.getElementById('maxParticipantsInput').value = 0;
        document.getElementById('audienceInput').value = 'ClubMembersOnly';
        this._syncAudienceVisibility();

        new bootstrap.Modal(this.modal).show();
    }

    async openUpdateModal(event, attributes) {
        document.getElementById('eventModalLabel').textContent = t('events.form.update_title');
        document.getElementById('submitEventBtn').textContent = t('events.form.update');
        this.formMode.value = 'update';
        this.eventId.value = event.id;

        this.populateFormFields(event);
        this._syncAudienceVisibility();
        await this.attributeManager.loadForEvent(event.idEventType, attributes);
        await this.needManager.loadForEvent(event.id);

        new bootstrap.Modal(this.modal).show();
    }

    populateFormFields(event) {
        document.getElementById('summaryInput').value = event.summary ?? '';
        document.getElementById('descriptionInput').value = event.description ?? '';
        document.getElementById('locationInput').value = event.location ?? '';
        document.getElementById('eventTypeInput').value = event.idEventType;
        document.getElementById('maxParticipantsInput').value = event.maxParticipants || 0;
        document.getElementById('audienceInput').value = event.audience || 'ClubMembersOnly';

        // startTime comes as local ISO 8601 without timezone ("2026-11-29T06:15:00").
        // Build the string in local time to avoid the one-day shift that
        // toISOString() (which converts to UTC) would cause.
        const startDate = new Date(event.startTime);
        document.getElementById('dateInput').value = this._formatLocalDate(startDate);
        document.getElementById('startTimeInput').value = this._formatLocalTime(startDate);

        // Duration is stored in seconds; the input is in hours with a 0.25 step.
        document.getElementById('durationInput').value = event.duration / 3600;
    }

    /**
     * Hides the audience field when the selected event type is attached to a group.
     * In that case the audience is necessarily "ClubMembersOnly": the value is forced
     * on the select (rather than disabling it) so that it is still submitted.
     */
    _syncAudienceVisibility() {
        const typeSelect = document.getElementById('eventTypeInput');
        const audienceRow = document.getElementById('audienceRow');
        const audienceSelect = document.getElementById('audienceInput');
        if (!typeSelect || !audienceRow || !audienceSelect) return;

        const hasGroup = typeSelect.selectedOptions[0]?.dataset.hasGroup === '1';

        audienceRow.classList.toggle('d-none', hasGroup);
        if (hasGroup) {
            audienceSelect.value = 'ClubMembersOnly';
        }
    }

    async handleSubmit(e) {
        e.preventDefault();

        const buildFormData = () => {
            const dateValue = document.getElementById('dateInput').value;
            const timeValue = document.getElementById('startTimeInput').value;
            return {
                id: this.eventId.value,
                formMode: this.formMode.value,
                summary: document.getElementById('summaryInput').value,
                description: document.getElementById('descriptionInput').value,
                location: document.getElementById('locationInput').value,
                idEventType: document.getElementById('eventTypeInput').value,
                attributes: this.attributeManager.getSelectedIds(),
                maxParticipants: parseInt(document.getElementById('maxParticipantsInput').value, 10),
                audience: document.getElementById('audienceInput').value,
                needs: this.needManager.getSelectedNeeds(),
                startTime: `${dateValue}T${timeValue}:00`,
                duration: Math.round(parseFloat(document.getElementById('durationInput').value) * 3600)
            };
        };

        const formData = buildFormData();
        const result = await this.api.post('/api/event/save', formData);

        if (result.success) {
            bootstrap.Modal.getInstance(this.modal).hide();
            window.location.reload();
        } else {
            // The server may return a localized message in result.message;
            // if not, fall back to a generic localized "unknown error".
            const detail = result.message || t('events.js.unknown_error');
            alert(`${t('events.js.error')}: ${detail}`);
        }
    }

    /**
     * Formats a Date as YYYY-MM-DD in local time (compatible with <input type="date">).
     * We avoid toISOString() because it converts to UTC and may shift the date by one day.
     * @param {Date} date
     * @returns {string}
     */
    _formatLocalDate(date) {
        if (!(date instanceof Date) || isNaN(date.getTime())) {
            return '';
        }
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    /**
     * Formats a Date as HH:MM in local time (compatible with <input type="time">).
     * @param {Date} date
     * @returns {string}
     */
    _formatLocalTime(date) {
        if (!(date instanceof Date) || isNaN(date.getTime())) {
            return '00:00';
        }
        const h = String(date.getHours()).padStart(2, '0');
        const m = String(date.getMinutes()).padStart(2, '0');
        return `${h}:${m}`;
    }
}
