import ApiClient from '/app/modules/Common/js/ApiClient.js';
import { t } from '/app/modules/Common/js/i18n.js';

const root = document.getElementById('quiz') as HTMLElement;
const timers = document.getElementById('quizTimers') as HTMLElement;
const errorBox = document.getElementById('quizError') as HTMLElement;
const url = `/api/quiz/${root.dataset.quizId}`;
const api = new ApiClient();
const POLL_MS = 2000;

let state: any = null;
let shown = '';
let receivedAt = 0;
let queue: Promise<void> = Promise.resolve();

function element(tag: string, className: string, text = ''): HTMLElement {
    const node = document.createElement(tag);
    node.className = className;
    node.textContent = text;
    return node;
}

function button(label: string, className: string, onClick: () => void): HTMLButtonElement {
    const node = element('button', `btn ${className} me-2`, label) as HTMLButtonElement;
    node.type = 'button';
    node.addEventListener('click', onClick);
    return node;
}

// Requests are sent one after the other so that an older state never overwrites a newer one
function send(request: () => Promise<any>): void {
    queue = queue.then(async () => {
        const response = await request();
        errorBox.classList.toggle('d-none', !!response.success);
        if (!response.success) {
            errorBox.textContent = t('quiz.js.error');
            return;
        }
        state = response.data;
        receivedAt = Date.now();
        render();
    });
}

const refresh = (): void => send(() => api.get(url));

// @phpContract state: QuizQuestionState
function answer(move: string): void {
    const questionId = state.questionId;
    const answerIds = Array.from(root.querySelectorAll<HTMLInputElement>('input:checked'), (box) => Number(box.value));
    send(() => api.post(`${url}/answer`, { questionId, answerIds, move }));
}

// @phpContract state: QuizJoinState
function renderJoin(): void {
    if (!state.canJoin) {
        root.append(element('p', 'alert alert-info', t(state.live ? 'quiz.js.wait_registration' : 'quiz.js.closed')));
        return;
    }
    const name = element('input', 'form-control mb-3') as HTMLInputElement;
    name.maxLength = 40;
    name.placeholder = t('quiz.js.name');
    if (state.needName) {
        root.append(name);
    }
    root.append(button(t(state.live ? 'quiz.js.join' : 'quiz.js.start'), 'btn-success', () => {
        if (state.needName && name.value.trim() === '') {
            name.focus();
            return;
        }
        send(() => api.post(`${url}/join`, { name: name.value }));
    }));
}

// @phpContract state: QuizQuestionState
// @phpContract item: QuizAnswerOption
function renderQuestion(): void {
    root.append(element('p', 'text-muted mb-1', `${t('quiz.js.question')} ${state.index} / ${state.total}`));
    root.append(element('h4', '', state.label));
    root.append(element('p', 'small text-muted', t('quiz.js.several')));
    const list = element('div', 'list-group mb-3');
    for (const item of state.answers) {
        const row = element('label', 'list-group-item d-flex gap-2');
        const box = element('input', 'form-check-input flex-shrink-0') as HTMLInputElement;
        box.type = 'checkbox';
        box.value = String(item.id);
        box.checked = state.selected.includes(item.id);
        box.disabled = state.answered;
        box.addEventListener('change', () => answer('stay'));
        row.append(box, element('span', '', item.label));
        list.append(row);
    }
    root.append(list);

    if (state.answered) {
        root.append(element('p', 'alert alert-info', t('quiz.js.answered')));
        return;
    }
    if (state.live) {
        root.append(button(t('quiz.js.validate'), 'btn-primary', () => answer('next')));
        return;
    }
    if (state.canPrevious) {
        root.append(button(t('quiz.js.previous'), 'btn-secondary', () => answer('previous')));
    }
    root.append(button(t(state.isLast ? 'quiz.js.finish' : 'quiz.js.next'), 'btn-primary', () => answer('next')));
}

// @phpContract state: QuizFinalState
// @phpContract row: RankingRow
function renderFinished(): void {
    root.append(element('div', 'alert alert-success fs-4', `${t('quiz.js.score')} : ${state.score} / ${state.maxScore}`));
    if (state.ranking) {
        root.append(element('h4', '', t('quiz.js.ranking')));
        const ranking = element('ol', 'list-group list-group-numbered');
        for (const row of state.ranking) {
            ranking.append(element('li', 'list-group-item', `${row.name} : ${row.score}`));
        }
        root.append(ranking);
    }
}

function render(): void {
    renderTimers();
    // The page is only rebuilt when something visible changes, to keep the focus and the pending clicks
    const key = JSON.stringify([
        state.phase, state.questionId, state.answered, state.selected, state.canJoin,
        state.participants, state.canPrevious, state.isLast, state.ranking,
    ]);
    if (key === shown) {
        return;
    }
    shown = key;
    root.replaceChildren();

    if (state.phase === 'join') {
        renderJoin();
    } else if (state.phase === 'waiting') {
        root.append(element('p', 'alert alert-info', `${t('quiz.js.waiting')} (${state.participants})`));
    } else if (state.phase === 'question') {
        renderQuestion();
    } else {
        renderFinished();
    }
}

function remaining(seconds: number): number {
    return Math.max(0, seconds - Math.floor((Date.now() - receivedAt) / 1000));
}

// @phpContract state: QuizQuestionState
function renderTimers(): void {
    timers.replaceChildren();
    if (state?.phase !== 'question') {
        return;
    }
    const add = (label: string, seconds: number): void => {
        const left = remaining(seconds);
        const clock = `${Math.floor(left / 60)}:${String(left % 60).padStart(2, '0')}`;
        const color = left <= 10 ? 'text-bg-danger' : 'text-bg-secondary';
        timers.append(element('span', `badge fs-6 ${color}`, `⏱ ${t(label)} ${clock}`));
    };
    add('quiz.js.time_quiz', state.quizRemaining);
    if (state.questionRemaining !== null) {
        add('quiz.js.time_question', state.questionRemaining);
    }
}

setInterval(() => {
    if (state?.phase !== 'question') {
        return;
    }
    renderTimers();
    const limits = [state.quizRemaining, state.questionRemaining].filter((value) => value !== null);
    if (limits.some((value) => remaining(value) === 0)) {
        refresh();
    }
}, 1000);

// Live games move on without any action of this participant
setInterval(() => {
    const isLiveGame = state?.phase === 'waiting' || (state?.phase === 'question' && state.live);
    if (isLiveGame || (state?.phase === 'join' && state.live)) {
        refresh();
    }
}, POLL_MS);

refresh();
