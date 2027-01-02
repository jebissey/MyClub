// Plays an exercise set: for each exercise a preparation screen, then a countdown.

type Exercise = {
    prep?: { title?: string; text?: string; image?: string; sound?: string; duration?: number };
    exercise?: { duration?: number };
};

const data = window as unknown as { exercises: Exercise[]; labels: Record<string, string> };
const exercises = data.exercises ?? [];
const labels = data.labels ?? {};

const byId = (id: string) => document.getElementById(id) as HTMLElement;
const image = byId('prepImage') as HTMLImageElement;

let index = 0;
let timer: number | undefined;
let sound: HTMLAudioElement | null = null;
/** What a click or a key press does on the current screen. */
let next: (() => void) | null = null;

function show(screen: 'screenStart' | 'screenPrep' | 'screenEx' | 'screenEnd'): void {
    document.querySelectorAll('.screen').forEach(el => el.classList.toggle('active', el.id === screen));
}

function stop(): void {
    window.clearInterval(timer);
    sound?.pause();
    sound = null;
}

/** Calls onTick every second with the remaining time, then onEnd. */
function countdown(seconds: number, onTick: (left: number) => void, onEnd: () => void): void {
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

function prepare(): void {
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
        sound.play().catch(() => { /* a missing or refused sound does not block the exercise */ });
    }
    // A duration of 0 waits for a click
    if (prep.duration && prep.duration > 0) {
        countdown(prep.duration, left => { byId('prepTimer').textContent = `${left} s`; }, run);
    } else {
        byId('prepTimer').textContent = labels['play.tap'] ?? '';
    }
}

function run(): void {
    stop();
    next = null;
    const current = exercises[index];
    const clock = byId('exTimer');
    byId('exName').textContent = current?.prep?.title ?? '';
    show('screenEx');
    countdown(
        current?.exercise?.duration || 60,
        left => {
            clock.textContent = String(left);
            clock.classList.toggle('warning', left <= 10 && left > 3);
            clock.classList.toggle('urgent', left <= 3);
        },
        () => {
            index++;
            prepare();
        },
    );
}

function restart(): void {
    index = 0;
    prepare();
}

function activate(event: Event): void {
    if ((event.target as HTMLElement).closest('#quit')) {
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

(byId('quit').querySelector('span') as HTMLElement).textContent = labels['play.quit'] ?? '';
byId('endText').textContent = labels['play.done'] ?? '';
byId('restartText').textContent = labels['play.restart'] ?? '';
byId('startText').textContent = (exercises.length ? labels['play.start'] : labels['play.empty']) ?? '';
// The first click also allows the browser to play sounds
next = exercises.length ? prepare : null;
show('screenStart');
