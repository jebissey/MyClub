import ApiClient from '../../../Common/js/ApiClient.js';
const api = new ApiClient('/api');
document.getElementById('submit-vote').addEventListener('click', async function () {
    const designId = this.dataset.designId;
    const voteOption = document.querySelector('input[name="voteOption"]:checked').value;
    // ApiClient never throws: failures come back as { success: false, message }
    const data = await api.post('/api/design/vote', {
        designId: designId,
        vote: voteOption
    });
    if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('voteModal')).hide();
        alert('Votre vote a été enregistré !');
        location.reload();
    }
    else {
        alert('Erreur lors de l\'enregistrement du vote : ' + data.message);
    }
});
document.querySelectorAll('.design-row').forEach(row => {
    row.addEventListener('click', function () {
        const designId = this.dataset.id;
        const designName = this.dataset.name;
        const designDetail = this.dataset.detail;
        document.getElementById('design-name').textContent = designName;
        document.getElementById('design-detail').textContent = designDetail;
        if (userVotes[designId] !== undefined) {
            const vote = userVotes[designId];
            if (vote === 1) {
                document.getElementById('voteUp').checked = true;
            }
            else if (vote === -1) {
                document.getElementById('voteDown').checked = true;
            }
            else {
                document.getElementById('voteNeutral').checked = true;
            }
        }
        else {
            document.getElementById('voteNeutral').checked = true;
        }
        document.getElementById('submit-vote').dataset.designId = designId;
        const voteModal = new bootstrap.Modal(document.getElementById('voteModal'));
        voteModal.show();
    });
});
