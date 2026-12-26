// Opens a modal showing the clicked page link, so the user can decide
// whether to follow it (the target page may be forbidden for this user).
const modalElement = document.getElementById('pageLinkModal');
const uriElement = document.getElementById('pageLinkModalUri');
const openButton = document.getElementById('pageLinkModalOpen') as HTMLAnchorElement | null;

if (modalElement && uriElement && openButton) {
    const modal = new bootstrap.Modal(modalElement);

    // Only accept same-site absolute paths, never "//host" or "javascript:" URIs
    const isSafeLocalPath = (uri: string) => uri.startsWith('/') && !uri.startsWith('//');

    document.addEventListener('click', (event) => {
        const trigger = (event.target as Element).closest<HTMLElement>('.page-link-trigger');
        if (!trigger) {
            return;
        }

        const uri = trigger.dataset.uri ?? '';
        uriElement.textContent = uri;

        if (isSafeLocalPath(uri)) {
            openButton.href = uri;
            openButton.classList.remove('disabled');
        } else {
            openButton.removeAttribute('href');
            openButton.classList.add('disabled');
        }

        modal.show();
    });
}
