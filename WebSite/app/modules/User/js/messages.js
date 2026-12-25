document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('privateConversationSelect');
    if (!select)
        return;
    select.addEventListener('change', () => {
        if (select.value !== '') {
            window.location.href = select.value;
        }
    });
});
