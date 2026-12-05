import ApiClient from '../../Common/js/ApiClient.js';

const api = new ApiClient('');

let publishModal;
let changeOwnerModal;

document.addEventListener('DOMContentLoaded', function () {
    publishModal = new bootstrap.Modal(document.getElementById('publishModal'));
    changeOwnerModal = new bootstrap.Modal(document.getElementById('changeOwnerModal'));
});

async function showPublish(articleId) {
    try {
        // getHtml() throws on HTTP errors, so an error page is never injected into the modal
        const html = await api.getHtml(`/publish/article/${articleId}`);
        document.getElementById('publishContent').innerHTML = html;
        publishModal.show();
        initializeModalFeatures();
    } catch (err) {
        console.error('Unable to load the publish form:', err);
    }
}

function initializeModalFeatures() {
    const spotlightCheckbox = document.getElementById('isSpotlightActive');
    const spotlightDateDiv = document.getElementById('isSpotlightedUntil');
    const spotlightedUntilInput = document.getElementById('spotlightedUntil');
    const form = document.querySelector('#publishContent form');

    if (spotlightCheckbox && spotlightDateDiv) {
        spotlightCheckbox.addEventListener('change', function () {
            spotlightDateDiv.style.display = this.checked ? 'block' : 'none';
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            if (spotlightCheckbox.checked && !spotlightedUntilInput.value) {
                e.preventDefault();
                alert(window.t('article.index.spotlight_date_required'));
            }
        });
    }
}

async function changeOwner(articleId) {
    try {
        const html = await api.getHtml(`/article/change-owner/${articleId}`);
        document.getElementById('changeOwnerContent').innerHTML = html;
        changeOwnerModal.show();
    } catch (err) {
        console.error('Unable to load the change owner form:', err);
    }
}

// Module functions are not global: expose the ones called from inline onclick attributes
window.showPublish = showPublish;
window.changeOwner = changeOwner;