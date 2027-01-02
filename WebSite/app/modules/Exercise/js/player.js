// Plays an exercise set: for each exercise a preparation screen, then a countdown.
const data = window;
const exercises = data.exercises ?? [];
const labels = data.labels ?? {};
const byId = (id) => document.getElementById(id);
const image = byId('prepImage');
let index = 0;
let timer;
let sound = null;
/** What a click or a key press does on the current screen. */
let next = null;
function show(screen) {
    document.querySelectorAll('.screen').forEach(el => el.classList.toggle('active', el.id === screen));
}
function stop() {
    window.clearInterval(timer);
    sound?.pause();
    sound = null;
}
/** Calls onTick every second with the remaining time, then onEnd. */
function countdown(seconds, onTick, onEnd) {
    const end = Date.now() + seconds * 1000;
    let shown = seconds;
    onTick(seconds);
    // Based on the clock: a background tab slows timers down
    timer = window.setInterval(() => {
        const left = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        if (left !== shown) {
            shown = left;
            onTick(left);
        }
        if (left === 0) {
            window.clearInterval(timer);
            onEnd();
        }
    }, 200);
}
function prepare() {
    stop();
    const current = exercises[index];
    if (!current) {
        next = restart;
        show('screenEnd');
        return;
    }
    const prep = current.prep ?? {};
    byId('prepTitle').textContent = prep.title ?? '';
    byId('prepText').textContent = prep.text ?? '';
    image.setAttribute('src', prep.image ? `/${prep.image}` : '');
    byId('prepTimer').textContent = '';
    next = run;
    show('screenPrep');
    if (prep.sound) {
        sound = new Audio(`/${prep.sound}`);
        sound.play().catch(() => { });
    }
    // A duration of 0 waits for a click
    if (prep.duration && prep.duration > 0) {
        countdown(prep.duration, left => { byId('prepTimer').textContent = `${left} s`; }, run);
    }
    else {
        byId('prepTimer').textContent = labels['play.tap'] ?? '';
    }
}
function run() {
    stop();
    next = null;
    const current = exercises[index];
    const clock = byId('exTimer');
    byId('exName').textContent = current?.prep?.title ?? '';
    show('screenEx');
    countdown(current?.exercise?.duration || 60, left => {
        clock.textContent = String(left);
        clock.classList.toggle('warning', left <= 10 && left > 3);
        clock.classList.toggle('urgent', left <= 3);
    }, () => {
        index++;
        prepare();
    });
}
function restart() {
    index = 0;
    prepare();
}
function activate(event) {
    if (event.target.closest('#quit')) {
        return;
    }
    next?.();
}
document.addEventListener('click', activate);
document.addEventListener('keydown', event => {
    if (event.key === ' ' || event.key === 'Enter') {
        event.preventDefault();
        activate(event);
    }
});
byId('quit').querySelector('span').textContent = labels['play.quit'] ?? '';
byId('endText').textContent = labels['play.done'] ?? '';
byId('restartText').textContent = labels['play.restart'] ?? '';
byId('startText').textContent = (exercises.length ? labels['play.start'] : labels['play.empty']) ?? '';
// The first click also allows the browser to play sounds
next = exercises.length ? prepare : null;
show('screenStart');
