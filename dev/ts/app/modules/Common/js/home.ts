document.querySelectorAll('.toast').forEach(el => new bootstrap.Toast(el).show());

const languageSelect = document.getElementById('languageSelect');
if (languageSelect) {
    languageSelect.addEventListener('change', function (this: HTMLElement) {
        document.cookie = `user_language=${(this as HTMLSelectElement).value}; path=/; max-age=31536000`;

        const modalEl = document.getElementById('languageModal');
        if (modalEl) {
            (bootstrap.Modal.getInstance(modalEl) ?? new bootstrap.Modal(modalEl)).hide();
        }

        setTimeout(() => location.reload(), 300);
    });
}

// Scroll footer accordion into view on open
document.getElementById('footerHelp')?.addEventListener('shown.bs.collapse', () => {
    document.getElementById('app-footer')?.scrollIntoView({ behavior: 'smooth', block: 'end' });
});