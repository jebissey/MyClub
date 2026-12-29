import { t } from "/app/modules/Common/js/i18n.js";
import ApiClient from '../../Common/js/ApiClient.js';
const api = new ApiClient('/api');
document.addEventListener('DOMContentLoaded', function () {
    const counterNameSelect = document.getElementById('counterName');
    const newNameContainer = document.getElementById('newNameContainer');
    const newCounterNameInput = document.getElementById('newCounterName');
    counterNameSelect.addEventListener('change', function () {
        if (this.value === 'new') {
            newNameContainer.classList.remove('d-none');
            newCounterNameInput.setAttribute('required', 'required');
        }
        else {
            newNameContainer.classList.add('d-none');
            newCounterNameInput.removeAttribute('required');
        }
    });
    const groupSelect = document.getElementById('counterGroup');
    const personSelect = document.getElementById('counterPerson');
    // Empty the person list, keep only the disabled placeholder option
    const resetPersonSelect = () => {
        personSelect.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.selected = true;
        placeholder.disabled = true;
        placeholder.textContent = t('awards.form.choose_person');
        personSelect.appendChild(placeholder);
        personSelect.disabled = true;
    };
    groupSelect.addEventListener('change', async function () {
        const groupId = this.value;
        if (!groupId) {
            resetPersonSelect();
            return;
        }
        const data = await api.get(`/api/personsInGroup/${groupId}`);
        // ApiClient never throws: failures come back as { success: false, error }
        if (!data.success || !Array.isArray(data.data?.items)) {
            const reason = data.error ?? data.message ?? '';
            appendAlert(`${t('awards.js.load_persons_error')} ${reason}`, 'danger');
            personSelect.disabled = true;
            return;
        }
        resetPersonSelect();
        // @phpContract person: GroupMember
        data.data.items.forEach(person => {
            const option = document.createElement('option');
            option.value = person.id;
            option.textContent = `${person.firstName} ${person.lastName}`;
            personSelect.appendChild(option);
        });
        personSelect.disabled = false;
    });
    const submitButton = document.getElementById('submitCounter');
    const addCounterForm = document.getElementById('addCounterForm');
    submitButton.addEventListener('click', function () {
        if (counterNameSelect.value === 'new') {
            const newName = newCounterNameInput.value.trim();
            if (!newName) {
                appendAlert(t('awards.js.name_required'), 'danger');
                return;
            }
            let customNameInput = addCounterForm.querySelector('input[name="customName"]');
            if (!customNameInput) {
                customNameInput = document.createElement('input');
                customNameInput.type = 'hidden';
                customNameInput.name = 'customName';
                addCounterForm.appendChild(customNameInput);
            }
            customNameInput.value = newName;
        }
        if (!addCounterForm.checkValidity()) {
            addCounterForm.reportValidity();
            return;
        }
        addCounterForm.submit();
        bootstrap.Modal.getInstance(document.getElementById('addCounterModal')).hide();
    });
    document.getElementById('addCounterModal').addEventListener('hidden.bs.modal', function () {
        addCounterForm.reset();
        newNameContainer.classList.add('d-none');
        resetPersonSelect();
    });
    const table = document.getElementById('dataTable');
    const headers = table.querySelectorAll('th.sortable');
    let currentSortCol = -1;
    let ascending = true;
    headers.forEach((header, index) => {
        header.addEventListener('click', () => {
            headers.forEach(h => h.querySelector('.sort-icon').textContent = '');
            if (currentSortCol === index) {
                ascending = !ascending;
            }
            else {
                ascending = true;
                currentSortCol = index;
            }
            header.querySelector('.sort-icon').textContent = ascending ? '↑' : '↓';
            const rows = Array.from(table.querySelectorAll('tbody tr'));
            rows.sort((a, b) => {
                let aVal = a.cells[index].textContent.trim();
                let bVal = b.cells[index].textContent.trim();
                if (a.cells[index].hasAttribute('data-value')) {
                    aVal = parseFloat(a.cells[index].getAttribute('data-value'));
                    bVal = parseFloat(b.cells[index].getAttribute('data-value'));
                }
                if (typeof aVal === 'number') {
                    return ascending ? aVal - bVal : bVal - aVal;
                }
                return ascending
                    ? aVal.localeCompare(bVal, undefined, { sensitivity: 'base' })
                    : bVal.localeCompare(aVal, undefined, { sensitivity: 'base' });
            });
            const tbody = table.querySelector('tbody');
            rows.forEach(row => tbody.appendChild(row));
        });
    });
});
