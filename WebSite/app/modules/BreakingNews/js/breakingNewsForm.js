import { t } from '/app/modules/Common/js/i18n.js';
import { initTinyMCE } from '/app/modules/Common/js/tinymce-config.js';

const form = document.getElementById('breakingNewsForm');
const errorBox = document.getElementById('formError');

// Not '#content': the layout already uses this id for <main>
initTinyMCE('#newsContent', {
    mode: 'permissive',
    height: 500,
    imageMaxWidth: 1200,
    onSave: () => form.requestSubmit(),
});

form.addEventListener('submit', (event) => {
    window.tinymce.triggerSave();
    if (form.elements.content.value.trim() === '') {
        event.preventDefault();
        errorBox.textContent = t('breaking_news.js.content_required');
        errorBox.classList.remove('d-none');
    }
});
