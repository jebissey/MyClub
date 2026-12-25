import { t } from '/app/modules/Common/js/i18n.js';

document.querySelectorAll('.js-delete-news').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(t('breaking_news.js.delete_confirm'))) {
            event.preventDefault();
        }
    });
});
