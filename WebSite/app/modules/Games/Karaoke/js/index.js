import { KaraokeApp } from './app/KaraokeApp.js';
import { t } from '/app/modules/Common/js/i18n.js';
let app;
function initApp() {
    const audioEl = document.getElementById('audioPlayer');
    if (!audioEl || typeof window.lyricsData === 'undefined') {
        console.warn('DOM or lyricsData not ready, retrying...');
        return requestAnimationFrame(initApp);
    }
    try {
        app = new KaraokeApp();
        app.init();
        window.karaokeApp = app;
    }
    catch (error) {
        console.error('Karaoke startup failed:', error);
        alert(t('karaoke.js.start_error'));
    }
}
document.addEventListener('DOMContentLoaded', () => {
    requestAnimationFrame(initApp);
});
