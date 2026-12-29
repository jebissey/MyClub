export default class ModalManager {
    constructor(modalEl) {
        this.modalEl = modalEl;
    }

    get instance() {
        return bootstrap.Modal.getOrCreateInstance(this.modalEl);
    }

    show() { this.instance.show(); }
    hide() { this.instance.hide(); }

    initFields(onTypeChange) {
        document.getElementById('itemType')
            .addEventListener('change', onTypeChange);

        document.getElementById('itemIcon')
            .addEventListener('input', function () {
                document.getElementById('iconPreview').className =
                    'bi ' + this.value.trim();
            });
    }

    // @phpContract item: MenuItemDetail
    populate(item = null, what = 'navbar') {
        document.getElementById('itemId').value = item?.id ?? '';
        document.getElementById('itemWhat').value = what;
        document.getElementById('itemType').value = item?.type ?? 'link';
        document.getElementById('itemLabel').value = item?.label ?? '';
        document.getElementById('itemIcon').value = item?.icon ?? '';
        document.getElementById('itemUrl').value = item?.url ?? '';
        document.getElementById('itemParent').value = item?.parentId ?? '';
        document.getElementById('itemGroup').value = item?.idGroup ?? '';
        document.getElementById('forMembers').checked = !!item?.forMembers;
        document.getElementById('forContacts').checked = !!item?.forContacts;
        document.getElementById('forAnonymous').checked = !!item?.forAnonymous;

        document.getElementById('iconPreview').className =
            'bi ' + (item?.icon ?? '');
        document.getElementById('editModalTitle').textContent =
            item ? window.t('edit_item') : window.t('add_item');
    }

    refreshFields() {
        const what = document.getElementById('itemWhat').value;
        const type = document.getElementById('itemType').value;
        const isSidebar = what === 'sidebar';

        this.modalEl.querySelectorAll('.field-navbar:not(.field-sidebar)')
            .forEach(el => el.classList.toggle('d-none', isSidebar));

        this.modalEl.querySelectorAll('.field-sidebar:not(.field-navbar)')
            .forEach(el => el.classList.toggle('d-none', !isSidebar));

        this.modalEl.querySelectorAll('.field-navbar.field-sidebar')
            .forEach(el => el.classList.remove('d-none'));

        this.modalEl.querySelectorAll('.field-sidebar-link')
            .forEach(el => el.classList.toggle('d-none', isSidebar && type !== 'link'));

        if (isSidebar) {
            this.modalEl.querySelectorAll('.field-hide-divider')
                .forEach(el => el.classList.toggle('d-none', type === 'divider'));
            this.modalEl.querySelectorAll('.field-hide-heading')
                .forEach(el => el.classList.toggle('d-none', type === 'heading'));
        }
    }
}