import { t } from "/app/modules/Common/js/i18n.js";
import ApiClient from '../../Common/js/ApiClient.js';
document.addEventListener('DOMContentLoaded', () => {
    new TranslatorController().init();
});
class TranslatorController {
    constructor() {
        this.api = new ApiClient();
    }
    init() {
        this.#bindLangSelects();
        this.#bindRefCells();
        this.#bindPreviewTabs();
        this.#bindSearch();
        document
            .querySelectorAll('.translation-field')
            .forEach(textarea => this.#bindField(textarea));
    }
    #bindSearch() {
        const input = document.getElementById('translation-search');
        const clear = document.getElementById('translation-search-clear');
        const count = document.getElementById('translation-search-count');
        if (!input)
            return;
        const rows = [...document.querySelectorAll('#translation-rows tr')];
        const body = document.getElementById('translation-rows');
        const hint = document.getElementById('translation-filter-hint');
        const missing = document.querySelector('input[name="missing"]');
        // The typed text is kept in the address (?q=...), so it survives a change of language
        input.value = new URLSearchParams(window.location.search).get('q') ?? '';
        const filter = () => {
            const q = input.value.trim().toLowerCase();
            clear.style.display = q ? '' : 'none';
            // Without any filter (no text, "missing only" unchecked) no row is shown, only the hint
            const isFiltering = q !== '' || missing?.checked === true;
            body.hidden = !isFiltering;
            hint.hidden = isFiltering;
            if (!isFiltering) {
                count.textContent = '🔍';
                return;
            }
            let visible = 0;
            rows.forEach(row => {
                if (!q) {
                    row.hidden = false;
                    visible++;
                    return;
                }
                const key = row.cells[0]?.textContent ?? '';
                const refCell = row.cells[1];
                const ref = refCell?.dataset.raw ?? refCell?.textContent ?? '';
                const textarea = row.cells[2]?.querySelector('.translation-field');
                const target = textarea?.value ?? row.cells[2]?.textContent ?? '';
                const match = [key, ref, target].some(v => v.toLowerCase().includes(q));
                row.hidden = !match;
                if (match)
                    visible++;
            });
            count.textContent = q ? `${visible} / ${rows.length}` : '🔍';
        };
        input.addEventListener('input', filter);
        filter();
        input.focus();
        clear.addEventListener('click', () => {
            input.value = '';
            filter();
            input.focus();
        });
    }
    #bindLangSelects() {
        const form = document.querySelector('#translator-form');
        if (!form)
            return;
        form.querySelectorAll('select[name="ref"], select[name="lang"]')
            .forEach(select => {
            select.addEventListener('change', () => form.submit());
        });
    }
    #bindRefCells() {
        document.querySelectorAll('.ref-value').forEach(cell => {
            cell.addEventListener('click', (e) => {
                if (e.target.closest('.nav-tabs, .page-link-trigger'))
                    return;
                const text = cell.dataset.raw ?? cell.innerHTML.trim();
                if (!text)
                    return;
                this.#copyToClipboard(text)
                    .then(() => this.#flashCell(cell, 'copied'))
                    .catch(() => this.#flashCell(cell, 'error'));
            });
        });
    }
    async #copyToClipboard(text) {
        if (navigator.clipboard?.writeText) {
            try {
                await navigator.clipboard.writeText(text);
                return;
            }
            catch {
                // blocked on HTTP → fallback below
            }
        }
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        const ok = document.execCommand('copy');
        document.body.removeChild(ta);
        if (!ok)
            throw new Error('execCommand copy failed');
    }
    #flashCell(cell, state) {
        const prev = cell.style.color;
        cell.style.color = state === 'copied' ? 'green' : 'red';
        setTimeout(() => { cell.style.color = prev; }, 1000);
    }
    #bindPreviewTabs() {
        document.querySelectorAll('.nav-tabs').forEach(nav => {
            const cell = nav.closest('td');
            nav.querySelectorAll('[data-tab]').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const target = link.dataset.tab;
                    nav.querySelectorAll('[data-tab]').forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                    cell.querySelectorAll('[data-content]').forEach(el => {
                        el.classList.toggle('d-none', el.dataset.content !== target);
                    });
                    if (target === 'preview') {
                        const textarea = cell.querySelector('.translation-field');
                        const preview = cell.querySelector('[data-content="preview"]');
                        if (textarea && preview) {
                            preview.innerHTML = DOMPurify.sanitize(textarea.value, {
                                USE_PROFILES: { html: true }
                            });
                            this.#routeLinksThroughModal(preview);
                        }
                    }
                });
            });
        });
    }
    /**
     * Same-site links of the preview open the page-link modal (see pageLinkModal.js)
     * instead of navigating, as they may be forbidden for the current user.
     */
    #routeLinksThroughModal(container) {
        container.querySelectorAll('a[href^="/"]:not([href^="//"])').forEach(anchor => {
            anchor.dataset.uri = anchor.getAttribute('href');
            anchor.removeAttribute('href');
            anchor.setAttribute('role', 'button');
            anchor.classList.add('page-link-trigger', 'link-primary');
            anchor.style.cursor = 'pointer';
        });
    }
    #bindField(textarea) {
        textarea.addEventListener('blur', () => this.#handleBlur(textarea));
    }
    async #handleBlur(textarea) {
        const original = textarea.dataset.original ?? '';
        const current = textarea.value;
        if (current === original)
            return;
        const id = textarea.dataset.id;
        const lang = textarea.dataset.lang;
        const status = textarea.closest('td').querySelector('.translation-status');
        this.#setStatus(status, 'saving');
        const result = await this.api.post('/api/translator/save', {
            id: parseInt(id, 10),
            lang: lang,
            value: current,
        });
        if (result?.success) {
            textarea.dataset.original = current;
            this.#setStatus(status, 'saved');
        }
        else {
            this.#setStatus(status, 'error', result?.message);
        }
    }
    #setStatus(el, state, message = '') {
        const states = {
            saving: { text: `⏳ ${t('translator.js.saving')}`, cls: 'text-secondary' },
            saved: { text: `✅ ${t('translator.js.saved')}`, cls: 'text-success' },
            error: { text: `❌ ${t('translator.js.error')}`, cls: 'text-danger' },
        };
        const { text, cls } = states[state];
        el.className = `translation-status small ms-1 ${cls}`;
        el.textContent = message ? `❌ ${message}` : text;
        if (state === 'saved') {
            setTimeout(() => {
                el.textContent = '';
                el.className = 'translation-status small ms-1';
            }, 2500);
        }
    }
}
