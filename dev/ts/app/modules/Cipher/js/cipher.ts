import { t } from "/app/modules/Common/js/i18n.js";

const ALPHABET = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/"; // 64 caractères (exemple ; change les 2 symboles si tu veux)

document.addEventListener('DOMContentLoaded', () => {
    const gridEl      = document.getElementById('gridDisplay');
    const plainEl     = document.getElementById('plainText');
    const cipherEl    = document.getElementById('cipherText');
    const statusEl    = document.getElementById('status');
    const shuffleBtn  = document.getElementById('shuffleBtn');
    const encryptBtn  = document.getElementById('encryptBtn');
    const decryptBtn  = document.getElementById('decryptBtn');
    const copyBtn     = document.getElementById('copyBtn');
    const clearBtn    = document.getElementById('clearBtn');

    let currentGrid = ALPHABET.split('');

    function renderGrid() {
        gridEl.textContent = currentGrid.join('');
    }

    function shuffle() {
        // Fisher-Yates
        for (let i = currentGrid.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [currentGrid[i], currentGrid[j]] = [currentGrid[j], currentGrid[i]];
        }
        renderGrid();
        showStatus('', '');
    }

    function buildMaps() {
        const enc = {};
        const dec = {};
        for (let i = 0; i < 64; i++) {
            enc[ALPHABET[i]] = currentGrid[i];
            dec[currentGrid[i]] = ALPHABET[i];
        }
        return { enc, dec };
    }

    function transform(text, map) {
        let out = '';
        for (const c of text) {
            if (map[c] === undefined) {
                throw new Error(t('cipher.error.invalid'));
            }
            out += map[c];
        }
        return out;
    }

    function showStatus(msg, kind) {
        statusEl.className = kind ? `alert alert-${kind}` : '';
        statusEl.textContent = msg;
    }

    shuffleBtn.addEventListener('click', shuffle);

    encryptBtn.addEventListener('click', () => {
        try {
            const text = plainEl.value;
            if (!text) {
                showStatus(t('cipher.error.empty'), 'warning');
                return;
            }
            const { enc } = buildMaps();
            cipherEl.value = transform(text, enc);
            showStatus('', '');
        } catch (e) {
            showStatus(e.message, 'danger');
        }
    });

    decryptBtn.addEventListener('click', () => {
        try {
            const text = cipherEl.value || plainEl.value;
            if (!text) {
                showStatus(t('cipher.error.empty'), 'warning');
                return;
            }
            const { dec } = buildMaps();
            const result = transform(text, dec);
            // On met le résultat dans le champ plaintext pour pouvoir re-chiffrer facilement
            plainEl.value = result;
            cipherEl.value = text;
            showStatus('', '');
        } catch (e) {
            showStatus(e.message, 'danger');
        }
    });

    copyBtn.addEventListener('click', async () => {
        const text = cipherEl.value || plainEl.value;
        if (!text) return;
        try {
            await navigator.clipboard.writeText(text);
            showStatus(t('cipher.copied'), 'success');
        } catch {
            showStatus('Clipboard error', 'danger');
        }
    });

    clearBtn.addEventListener('click', () => {
        plainEl.value = '';
        cipherEl.value = '';
        showStatus('', '');
    });

    // Init
    renderGrid();
});
