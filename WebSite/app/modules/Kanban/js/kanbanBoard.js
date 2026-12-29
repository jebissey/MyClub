import ApiClient from "../../Common/js/ApiClient.js";
import DragDropManager from "../../Common/js/DragDropManager.js";
import CardManager from "./project/cardType//card/cardManager.js";
const apiClient = new ApiClient();
const cardManager = new CardManager();
export default class KanbanBoard {
    constructor(statusTransitions, isOwner) {
        this.statusTransitions = statusTransitions;
        this.isOwner = isOwner;
        this.handleClick = this.handleClick.bind(this);
        this.cardTypesMap = {};
        this.dragDropManager = new DragDropManager({
            itemSelector: '.kanban-card',
            containerSelector: '.kanban-cards',
            draggedItemClass: 'dragging',
            dragOverClass: 'drag-over',
            debug: false,
            onDrop: (card, column) => this.handleCardDrop(card, column),
            canDrop: (card, column) => this.canDropCard(card, column)
        });
    }
    /* --------------------------------------------
        INIT
    -------------------------------------------- */
    init() {
        if (this.isOwner) {
            this.dragDropManager.init();
        }
        this.initGlobalEvents();
        document.getElementById('saveNewCard')?.addEventListener('click', () => this.createNewCard());
        document.getElementById('saveEditCard')?.addEventListener('click', () => this.saveEditedCard());
        document.getElementById('saveEditCard')?.addEventListener('click', () => this.saveEditedCard());
        this.initTooltips();
    }
    initGlobalEvents() {
        document.addEventListener('click', this.handleClick);
    }
    initTooltips(root = document) {
        root.querySelectorAll('[data-bs-title]').forEach(el => {
            if (!bootstrap.Tooltip.getInstance(el)) {
                new bootstrap.Tooltip(el);
            }
        });
    }
    handleClick(e) {
        const editBtn = e.target.closest('.edit-card');
        const deleteBtn = e.target.closest('.delete-card');
        const viewBtn = e.target.closest('.view-card');
        if (editBtn)
            this.openEditModal(editBtn.dataset.id);
        if (deleteBtn)
            this.deleteCard(deleteBtn.dataset.id);
        if (viewBtn)
            this.openViewModal(viewBtn.dataset.id);
    }
    // @phpContract t: KanbanCardTypeRow
    update(cards, cardTypes = []) {
        this.cardTypesMap = Object.fromEntries(cardTypes.map(t => [String(t.id), t]));
        document.querySelectorAll('.kanban-cards').forEach(column => {
            column.innerHTML = '';
        });
        const counts = {};
        // @phpContract card: KanbanProjectCardRow
        cards.forEach(card => {
            const status = card.currentStatus;
            counts[status] = (counts[status] || 0) + 1;
            const column = document.querySelector(`.kanban-cards[data-status="${status}"]`);
            if (column) {
                column.appendChild(this.createCardElement(card));
            }
        });
        document.querySelectorAll('.kanban-column').forEach(column => {
            const status = column.dataset.status;
            const title = column.querySelector('.kanban-column-title');
            if (title) {
                const baseLabel = status;
                const count = counts[status] || 0;
                title.textContent = `${baseLabel} (${count})`;
            }
        });
        if (this.isOwner) {
            this.dragDropManager.init();
        }
    }
    // @phpContract card: KanbanProjectCardRow
    // @phpContract type: KanbanCardTypeRow
    createCardElement(card) {
        const type = this.cardTypesMap[String(card.idKanbanCardType)];
        const color = type?.color || 'bg-warning-subtle';
        const cardDiv = document.createElement('div');
        cardDiv.className = `kanban-card card p-2 mb-2 ${color}`;
        cardDiv.dataset.id = card.id;
        cardDiv.dataset.status = card.currentStatus;
        cardDiv.dataset.color = color;
        const titleDiv = document.createElement('div');
        titleDiv.className = 'kanban-card-title fw-bold';
        const labelSpan = document.createElement('span');
        labelSpan.className = 'kanban-card-type';
        labelSpan.textContent = card.label;
        const titleSpan = document.createElement('span');
        titleSpan.className = 'kanban-title-text';
        titleSpan.textContent = card.title;
        titleDiv.appendChild(labelSpan);
        titleDiv.appendChild(titleSpan);
        cardDiv.appendChild(titleDiv);
        if (card.detail) {
            const detailDiv = document.createElement('div');
            detailDiv.className = 'kanban-card-detail';
            detailDiv.textContent = card.detail;
            cardDiv.appendChild(detailDiv);
        }
        const actionsDiv = document.createElement('div');
        actionsDiv.className = 'mt-2 d-flex gap-1';
        const viewBtn = `
            <button class="btn btn-sm btn-success view-card" data-id="${card.id}" title="Voir l'historique">
                <i class="bi bi-eye"></i>
            </button>`;
        const ownerBtns = this.isOwner ? `
            <button class="btn btn-sm btn-warning edit-card" data-id="${card.id}" title="Éditer">
                <i class="bi bi-pencil"></i>
            </button>
            <button class="btn btn-sm btn-danger delete-card" data-id="${card.id}" title="Supprimer">
                <i class="bi bi-trash"></i>
            </button>` : '';
        actionsDiv.innerHTML = viewBtn + ownerBtns;
        cardDiv.appendChild(actionsDiv);
        ;
        return cardDiv;
    }
    /* --------------------------------------------
        CARD CRUD
    -------------------------------------------- */
    async createNewCard() {
        const title = document.getElementById('cardTitle')?.value.trim();
        const detail = document.getElementById('cardDetail')?.value.trim();
        const cardType = document.getElementById('cardType')?.value;
        if (!title)
            return alert('Le titre est obligatoire');
        if (!cardType)
            return alert('Veuillez sélectionner un type de carte');
        const response = await cardManager.create(title, detail, cardType);
        if (!response.success)
            return alert(response.message || 'Create card failed');
        location.reload();
    }
    async deleteCard(cardId) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette carte ?'))
            return;
        const response = await cardManager.delete(cardId);
        if (!response.success)
            return alert(response.message || 'Delete card failed');
        document.querySelector(`.kanban-card[data-id="${cardId}"]`)?.remove();
    }
    openEditModal(cardId) {
        const card = document.querySelector(`.kanban-card[data-id="${cardId}"]`);
        if (!card)
            return;
        document.getElementById('editCardId').value = cardId;
        document.getElementById('editCardTitle').value = card.querySelector('.kanban-title-text')?.textContent || '';
        document.getElementById('editCardDetail').value = card.querySelector('.kanban-card-detail')?.textContent || '';
        document.getElementById('cardTypeLabel').value = card.querySelector('.kanban-card-type')?.textContent || '';
        new bootstrap.Modal(document.getElementById('editCardModal')).show();
    }
    // @phpContract entry: KanbanHistoryRow
    async openViewModal(cardId) {
        const result = await cardManager.history(cardId);
        if (result.success) {
            const historyList = document.getElementById('cardHistoryList');
            historyList.innerHTML = '';
            result.data.history.forEach((entry, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                const remarkId = `remark-${index}`;
                li.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="fs-5 me-2">${entry.status}</span>
                            <small class="text-muted">${new Date(entry.lastUpdate).toLocaleString('fr-FR')}</small>
                        </div>
                    </div>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="${remarkId}" placeholder="Ajouter une remarque..."
                            ${this.isOwner ? '' : 'disabled'}>
                        ${this.isOwner
                    ? `<button class="btn btn-primary save-remark"
                                data-status-id="${entry.id}"
                                data-input-id="${remarkId}">
                                <i class="bi bi-save"></i>
                            </button>`
                    : ''}
                    </div>
                `;
                li.querySelector('input').value = entry.remark;
                historyList.appendChild(li);
                if (this.isOwner) {
                    li.querySelector('.save-remark').addEventListener('click', (e) => {
                        const btn = e.currentTarget;
                        this.updateRemark(btn.dataset.statusId, btn.dataset.inputId);
                    });
                }
            });
            new bootstrap.Modal(document.getElementById('viewCardModal')).show();
        }
    }
    async updateRemark(statusId, remarkInputId) {
        const input = document.getElementById(remarkInputId);
        const remark = input.value;
        const response = await cardManager.updateStatus(statusId, remark);
        if (!response.success)
            return alert(response.message || 'Update card status failed');
        const modalEl = document.getElementById('viewCardModal');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        modalInstance?.hide();
    }
    async saveEditedCard() {
        const cardId = document.getElementById('editCardId')?.value;
        const title = document.getElementById('editCardTitle')?.value.trim();
        const detail = document.getElementById('editCardDetail')?.value.trim();
        if (!title)
            return alert('Le titre est obligatoire');
        try {
            const data = await apiClient.post('/api/kanban/card/update', { id: Number(cardId), title, detail });
            if (!data.success)
                return alert(data.message || 'Erreur inconnue');
            this.updateCardInDOM(cardId, title, detail);
            const modalEl = document.getElementById('editCardModal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            modalInstance?.hide();
            document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
            document.body.classList.remove('modal-open');
        }
        catch (e) {
            alert('Erreur réseau' + e);
        }
    }
    updateCardInDOM(cardId, title, detail) {
        const card = document.querySelector(`.kanban-card[data-id="${cardId}"]`);
        if (!card)
            return;
        card.querySelector('.kanban-title-text').textContent = title;
        let detailDiv = card.querySelector('.kanban-card-detail');
        if (detail) {
            if (!detailDiv) {
                detailDiv = document.createElement('div');
                detailDiv.className = 'kanban-card-detail';
                card.querySelector('.kanban-title-text').after(detailDiv);
            }
            detailDiv.textContent = detail;
        }
        else
            detailDiv?.remove();
    }
    /* --------------------------------------------
        DRAG & DROP KANBAN
    -------------------------------------------- */
    canDropCard(card, column) {
        if (!card || !column)
            return false;
        const oldStatus = card.dataset.status;
        const newStatus = column.dataset.status;
        return oldStatus !== newStatus;
    }
    async handleCardDrop(card, column) {
        const oldStatus = card.dataset.status;
        const newStatus = column.dataset.status;
        const cardId = card.dataset.id;
        if (oldStatus === newStatus)
            return false;
        column.appendChild(card);
        card.dataset.status = newStatus;
        const what = this.statusTransitions?.[oldStatus]?.[newStatus] || '???';
        const remark = `${oldStatus} → ${newStatus}`;
        const response = await cardManager.move(cardId, what, remark);
        if (response.success)
            return true;
        return false;
    }
    destroy() {
        this.dragDropManager.destroy();
        document.removeEventListener('click', this.handleClick);
    }
}
