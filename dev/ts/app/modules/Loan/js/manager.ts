import { t } from '/app/modules/Common/js/i18n.js';
import { api } from './loanApi.js';

/**
 * manager.js – take-away loans management (LoanManager)
 */

const modalLoan   = new bootstrap.Modal(document.getElementById('modalLoan'));
const modalReturn = new bootstrap.Modal(document.getElementById('modalReturn'));
const alertEl     = document.getElementById('loanAlert');

// ── Helpers ────────────────────────────────────────────────────────────────

function showAlert(msg, type = 'danger') {
    alertEl.textContent = msg;
    alertEl.className   = `alert alert-${type} alert-dismissible fade show`;
    alertEl.innerHTML  += '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
}

// ── Availability check ─────────────────────────────────────────────────────

// @phpContract data: LoanAvailabilityPayload
async function checkAvailability() {
    const itemId = document.getElementById('loanItem').value;
    const date   = document.getElementById('loanDate').value;
    const due    = document.getElementById('loanDue').value;
    const el     = document.getElementById('loanItemAvail');
    if (!itemId || !date || !due) { el.textContent = ''; return; }

    try {
        const excludeId = document.getElementById('loanId').value || '';
        let url = `/api/loan/availability/${itemId}?type=loan&date=${date}&dueDate=${due}`;
        if (excludeId) url += `&excludeId=${excludeId}`;
        const data = await api(url);
        el.textContent = `${t('loan.availability.available')} : ${data.available}`;
        el.className   = `form-text ${data.available > 0 ? 'text-success' : 'text-danger'}`;
    } catch (_) { el.textContent = ''; }
}

['loanItem','loanDate','loanDue'].forEach(id =>
    document.getElementById(id).addEventListener('change', checkAvailability)
);

// ── New loan modal ─────────────────────────────────────────────────────────

function openAddLoan() {
    document.getElementById('modalLoanLabel').textContent = t('loan.record.add');
    document.getElementById('loanId').value       = '';
    document.getElementById('loanItem').value     = '';
    document.getElementById('loanQty').value      = 1;
    document.getElementById('loanBorrower').value = '';
    document.getElementById('loanLender').value   = '';
    document.getElementById('loanDate').value     = new Date().toISOString().slice(0, 10);
    document.getElementById('loanDue').value      = '';
    document.getElementById('loanNotes').value    = '';
    document.getElementById('loanItemAvail').textContent = '';
    modalLoan.show();
}

// @phpContract loan: LoanRecordRow
async function openEditLoan(id) {
    try {
        const loan = await api(`/api/loan/record/${id}`);
        document.getElementById('modalLoanLabel').textContent = t('loan.record.title');
        document.getElementById('loanId').value       = loan.id;
        document.getElementById('loanItem').value     = loan.itemId;
        document.getElementById('loanQty').value      = loan.quantityLent;
        document.getElementById('loanBorrower').value = loan.borrowerId;
        document.getElementById('loanLender').value   = loan.lenderId;
        document.getElementById('loanDate').value     = loan.loanDate;
        document.getElementById('loanDue').value      = loan.dueDate;
        document.getElementById('loanNotes').value    = loan.notes;
        await checkAvailability();
        modalLoan.show();
    } catch (e) {
        showAlert(e.message);
    }
}

// ── Saving a loan ──────────────────────────────────────────────────────────

document.getElementById('btnSaveLoan').addEventListener('click', async () => {
    const itemId     = document.getElementById('loanItem').value;
    const borrowerId = document.getElementById('loanBorrower').value;
    const lenderId   = document.getElementById('loanLender').value;
    const loanDate   = document.getElementById('loanDate').value;
    const dueDate    = document.getElementById('loanDue').value;
    const quantity   = document.getElementById('loanQty').value;

    if (!itemId || !borrowerId || !lenderId || !loanDate || !dueDate) {
        showAlert('Tous les champs obligatoires doivent être remplis.');
        return;
    }
    if (loanDate > dueDate) {
        showAlert('La date de retour prévue doit être après la date de prêt.');
        return;
    }

    const spinner = document.getElementById('saveLoanSpinner');
    spinner.classList.remove('d-none');
    try {
        await api('/api/loan/record/save', 'POST', {
            id:         document.getElementById('loanId').value || 0,
            itemId, borrowerId, lenderId, loanDate,
            dueDate,    quantity,
            notes:      document.getElementById('loanNotes').value,
        });
        modalLoan.hide();
        location.reload();
    } catch (e) {
        showAlert(e.message);
    } finally {
        spinner.classList.add('d-none');
    }
});

// ── Return modal ───────────────────────────────────────────────────────────

function openReturn(id) {
    document.getElementById('returnLoanId').value  = id;
    document.getElementById('returnDate').value    = new Date().toISOString().slice(0, 10);
    document.getElementById('returnedTo').value    = '';
    modalReturn.show();
}

document.getElementById('btnConfirmReturn').addEventListener('click', async () => {
    const id         = document.getElementById('returnLoanId').value;
    const returnDate = document.getElementById('returnDate').value;
    const returnedTo = document.getElementById('returnedTo').value;
    if (!returnedTo) { showAlert('Veuillez sélectionner la personne qui reçoit le retour.'); return; }

    const spinner = document.getElementById('returnSpinner');
    spinner.classList.remove('d-none');
    try {
        await api(`/api/loan/record/return/${id}`, 'POST', { returnDate, returnedToId: returnedTo });
        modalReturn.hide();
        showAlert(t('loan.msg.returned'), 'success');
        location.reload();
    } catch (e) {
        showAlert(e.message);
    } finally {
        spinner.classList.add('d-none');
    }
});

// ── Cancelling a loan ──────────────────────────────────────────────────────

async function cancelLoan(id) {
    if (!confirm('Annuler ce prêt ?')) return;
    try {
        await api(`/api/loan/record/cancel/${id}`, 'POST');
        showAlert(t('loan.msg.cancelled'), 'success');
        location.reload();
    } catch (e) {
        showAlert(e.message);
    }
}

// ── Status filter ──────────────────────────────────────────────────────────

document.getElementById('filterStatus').addEventListener('change', function () {
    const filter = this.value;
    document.querySelectorAll('#tbodyLoans tr[data-status]').forEach(tr => {
        tr.style.display = (!filter || tr.dataset.status === filter) ? '' : 'none';
    });
});

// ── Global events ──────────────────────────────────────────────────────────

document.getElementById('btnAddLoan').addEventListener('click', openAddLoan);

document.getElementById('tblLoans').addEventListener('click', e => {
    const btnEdit   = e.target.closest('.btn-edit-loan');
    if (btnEdit)   { openEditLoan(btnEdit.dataset.id); return; }

    const btnReturn = e.target.closest('.btn-return');
    if (btnReturn) { openReturn(btnReturn.dataset.id); return; }

    const btnCancel = e.target.closest('.btn-cancel-loan');
    if (btnCancel) { cancelLoan(btnCancel.dataset.id); }
});
