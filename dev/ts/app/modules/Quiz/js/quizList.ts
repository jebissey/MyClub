document.querySelectorAll<HTMLFormElement>('.js-confirm').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm ?? '')) {
            event.preventDefault();
        }
    });
});
