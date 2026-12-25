import { t } from "/app/modules/Common/js/i18n.js";
import ApiClient from '../../Common/js/ApiClient.js';
import { saveFile, sanitizeFileName, supportsSavePicker } from '../../Common/js/FileSaver.js';
const api = new ApiClient();
document.addEventListener('DOMContentLoaded', () => {
    initBackup();
});
function initBackup() {
    const form = document.getElementById('backupForm');
    const fileNameInput = document.getElementById('fileName');
    const button = document.getElementById('backupBtn');
    const status = document.getElementById('backupStatus');
    if (!supportsSavePicker) {
        document.getElementById('backupFallbackNote').style.display = 'block';
    }
    function showStatus(message, kind) {
        status.className = `mt-3 alert alert-${kind}`;
        status.textContent = message;
    }
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        status.className = 'mt-3';
        status.textContent = '';
        button.disabled = true;
        try {
            await saveFile({
                fileName: sanitizeFileName(fileNameInput.value, 'zip', 'backup'),
                description: t('backup.js.file_type'),
                mimeType: 'application/zip',
                extension: 'zip',
                onPicked: () => {
                    button.textContent = t('backup.form.submitting');
                    // Set after the save dialog so the wait cursor only shows while the backup is running
                    document.body.style.cursor = 'wait';
                },
                getBlob: () => api.getBlob(form.dataset.url),
            });
            showStatus(t('backup.js.done'), 'success');
        }
        catch (error) {
            // AbortError: the user closed the save dialog
            if (error.name !== 'AbortError') {
                console.error(error);
                showStatus(`${t('backup.js.error')} (${error.message})`, 'danger');
            }
        }
        finally {
            document.body.style.cursor = '';
            button.disabled = false;
            button.textContent = t('backup.form.submit');
        }
    });
}
