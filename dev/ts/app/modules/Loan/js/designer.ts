import { t } from '/app/modules/Common/js/i18n.js';
import { api } from './loanApi.js';

/**
 * designer.js – equipment catalog management (LoanDesigner)
 */

const modal   = new bootstrap.Modal(document.getElementById('modalItem'));
const alertEl = document.getElementById('loanAlert');

// ── Helpers ────────────────────────────────────────────────────────────────

function showAlert(msg, type = 'danger') {
    alertEl.textContent = msg;
    alertEl.className   = `alert alert-${type} alert-dismissible fade show`;
    alertEl.innerHTML  += '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
}

// ── Opening the modal ──────────────────────────────────────────────────────

function openAdd() {
    document.getElementById('modalItemLabel').textContent = t('loan.item.add');
    document.getElementById('itemId').value          = '';
    document.getElementById('itemName').value        = '';
    document.getElementById('itemDescription').value = '';
    document.getElementById('itemType').value        = 'both';
    document.getElementById('itemQuantity').value    = 1;
    document.getElementById('itemActive').checked    = true;
    modal.show();
}

// @phpContract item: LoanItemRow
async function openEdit(id) {
    try {
        const item = await api(`/api/loan/item/${id}`);
        document.getElementById('modalItemLabel').textContent = t('loan.item.edit');
        document.getElementById('itemId').value          = item.id;
        document.getElementById('itemName').value        = item.name;
        document.getElementById('itemDescription').value = item.description;
        document.getElementById('itemType').value        = item.type;
        document.getElementById('itemQuantity').value    = item.quantity;
        document.getElementById('itemActive').checked    = item.isActive;
        modal.show();
    } catch (e) {
        showAlert(e.message);
    }
}

// ── Saving ─────────────────────────────────────────────────────────────────

document.getElementById('btnSaveItem').addEventListener('click', async () => {
    const name = document.getElementById('itemName').value.trim();
    if (!name) { showAlert('Le nom est obligatoire.'); return; }

    const spinner = document.getElementById('saveItemSpinner');
    spinner.classList.remove('d-none');

    try {
        await api('/api/loan/item/save', 'POST', {
            id:          document.getElementById('itemId').value || 0,
            name,
            description: document.getElementById('itemDescription').value,
            type:        document.getElementById('itemType').value,
            quantity:    document.getElementById('itemQuantity').value,
            isActive:    document.getElementById('itemActive').checked ? 1 : 0,
        });
        modal.hide();
        location.reload();
    } catch (e) {
        showAlert(e.message);
    } finally {
        spinner.classList.add('d-none');
    }
});

// ── Deletion ───────────────────────────────────────────────────────────────

async function deleteItem(id, name) {
    if (!confirm(`${t('loan.item.delete_confirm')}\n« ${name} »`)) return;
    try {
        await api(`/api/loan/item/delete/${id}`, 'POST');
        document.querySelector(`tr[data-id="${id}"]`)?.remove();
        showAlert(t('loan.msg.deleted'), 'success');
    } catch (e) {
        showAlert(e.message);
    }
}

// ── Global events ──────────────────────────────────────────────────────────

document.getElementById('btnAddItem').addEventListener('click', openAdd);

document.getElementById('tblItems').addEventListener('click', e => {
    const btnEdit = e.target.closest('.btn-edit-item');
    if (btnEdit) { openEdit(btnEdit.dataset.id); return; }

    const btnDel = e.target.closest('.btn-delete-item');
    if (btnDel) { deleteItem(btnDel.dataset.id, btnDel.dataset.name); }
});
