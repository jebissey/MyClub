import { t } from '/app/modules/Common/js/i18n.js';
import { api } from './loanApi.js';
/**
 * user.js – on-site reservations (any logged-in user)
 */
const modalRes = new bootstrap.Modal(document.getElementById('modalRes'));
const alertEl = document.getElementById('resAlert');
// ── Helpers ────────────────────────────────────────────────────────────────
function showAlert(msg, type = 'danger') {
    alertEl.textContent = msg;
    alertEl.className = `alert alert-${type} alert-dismissible fade show`;
    alertEl.innerHTML += '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
}
// ── Availability ───────────────────────────────────────────────────────────
// @phpContract data: LoanAvailabilityPayload
async function checkResAvailability() {
    const itemId = document.getElementById('resItem').value;
    const date = document.getElementById('resDate').value;
    const start = document.getElementById('resStart').value;
    const end = document.getElementById('resEnd').value;
    const el = document.getElementById('resItemAvail');
    if (!itemId || !date || !start || !end) {
        el.textContent = '';
        return;
    }
    try {
        const excludeId = document.getElementById('resId').value || '';
        let url = `/api/loan/availability/${itemId}?type=reservation&date=${date}&start=${start}&end=${end}`;
        if (excludeId)
            url += `&excludeId=${excludeId}`;
        const data = await api(url);
        el.textContent = `${t('loan.availability.available')} : ${data.available}`;
        el.className = `form-text ${data.available > 0 ? 'text-success' : 'text-danger'}`;
    }
    catch (_) {
        el.textContent = '';
    }
}
['resItem', 'resDate', 'resStart', 'resEnd'].forEach(id => document.getElementById(id).addEventListener('change', checkResAvailability));
// ── Opening the modal ──────────────────────────────────────────────────────
function openAdd() {
    document.getElementById('modalResLabel').textContent = t('loan.reservation.add');
    document.getElementById('resId').value = '';
    document.getElementById('resItem').value = '';
    document.getElementById('resQty').value = 1;
    document.getElementById('resDate').value = new Date().toISOString().slice(0, 10);
    document.getElementById('resStart').value = '09:00';
    document.getElementById('resEnd').value = '17:00';
    document.getElementById('resNotes').value = '';
    document.getElementById('resItemAvail').textContent = '';
    if (window.isManager) {
        const sel = document.getElementById('resUser');
        if (sel)
            sel.value = '';
    }
    modalRes.show();
}
// @phpContract res: LoanReservationRow
async function openEdit(id) {
    try {
        const res = await api(`/api/loan/reservation/${id}`);
        document.getElementById('modalResLabel').textContent = t('loan.reservation.title');
        document.getElementById('resId').value = res.id;
        document.getElementById('resItem').value = res.itemId;
        document.getElementById('resQty').value = res.quantityReserved;
        document.getElementById('resDate').value = res.reservationDate;
        document.getElementById('resStart').value = res.startTime;
        document.getElementById('resEnd').value = res.endTime;
        document.getElementById('resNotes').value = res.notes;
        if (window.isManager) {
            const sel = document.getElementById('resUser');
            if (sel)
                sel.value = res.userId;
        }
        await checkResAvailability();
        modalRes.show();
    }
    catch (e) {
        showAlert(e.message);
    }
}
// ── Saving ─────────────────────────────────────────────────────────────────
document.getElementById('btnSaveRes').addEventListener('click', async () => {
    const itemId = document.getElementById('resItem').value;
    const date = document.getElementById('resDate').value;
    const start = document.getElementById('resStart').value;
    const end = document.getElementById('resEnd').value;
    const qty = document.getElementById('resQty').value;
    if (!itemId || !date || !start || !end) {
        showAlert('Tous les champs obligatoires doivent être remplis.');
        return;
    }
    if (start >= end) {
        showAlert("L'heure de fin doit être après l'heure de début.");
        return;
    }
    const body = {
        id: document.getElementById('resId').value || 0,
        itemId, quantity: qty,
        reservationDate: date,
        startTime: start,
        endTime: end,
        notes: document.getElementById('resNotes').value,
    };
    if (window.isManager) {
        const sel = document.getElementById('resUser');
        if (sel)
            body.userId = sel.value;
    }
    const spinner = document.getElementById('saveResSpinner');
    spinner.classList.remove('d-none');
    try {
        await api('/api/loan/reservation/save', 'POST', body);
        modalRes.hide();
        location.reload();
    }
    catch (e) {
        showAlert(e.message);
    }
    finally {
        spinner.classList.add('d-none');
    }
});
// ── Cancellation ───────────────────────────────────────────────────────────
async function cancelReservation(id) {
    if (!confirm(t('loan.reservation.cancel_confirm')))
        return;
    try {
        await api(`/api/loan/reservation/cancel/${id}`, 'POST');
        showAlert(t('loan.msg.cancelled'), 'success');
        location.reload();
    }
    catch (e) {
        showAlert(e.message);
    }
}
// ── Events ─────────────────────────────────────────────────────────────────
document.getElementById('btnAddReservation').addEventListener('click', openAdd);
document.getElementById('tblReservations').addEventListener('click', e => {
    const btnEdit = e.target.closest('.btn-edit-res');
    if (btnEdit) {
        openEdit(btnEdit.dataset.id);
        return;
    }
    const btnCancel = e.target.closest('.btn-cancel-res');
    if (btnCancel) {
        cancelReservation(btnCancel.dataset.id);
    }
});
