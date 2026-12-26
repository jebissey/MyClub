import { t } from '/app/modules/Common/js/i18n.js';
const form = document.getElementById('quizForm');
const questions = document.getElementById('questions');
const mode = document.getElementById('mode');
const clone = (id) => document.getElementById(id).content.cloneNode(true);
// PHP rebuilds the nested arrays from the field names
function reindex() {
    questions.querySelectorAll('.js-question').forEach((question, q) => {
        question.querySelectorAll('[data-field]').forEach((input) => {
            const answer = input.closest('.js-answer');
            const a = answer ? Array.from(question.querySelectorAll('.js-answer')).indexOf(answer) : -1;
            const path = a < 0 ? '' : `[answers][${a}]`;
            input.name = `questions[${q}]${path}[${input.dataset.field}]`;
        });
        const boxes = question.querySelectorAll('.js-correct');
        const hasCorrect = Array.from(boxes).some((box) => box.checked);
        boxes[0]?.setCustomValidity(hasCorrect ? '' : t('quiz.js.correct_required'));
    });
}
function showLiveFields() {
    const isLive = mode.value === 'live';
    document.querySelectorAll('.js-live').forEach((field) => {
        field.classList.toggle('d-none', !isLive);
        field.querySelector('input').required = isLive;
    });
}
function addQuestion() {
    questions.append(clone('questionTemplate'));
    reindex();
}
questions.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) {
        return;
    }
    const question = button.closest('.js-question');
    const answers = question.querySelector('.js-answers');
    if (button.classList.contains('js-add-answer')) {
        answers.append(clone('answerTemplate'));
    }
    else if (button.classList.contains('js-remove-answer') && answers.children.length > 2) {
        button.closest('.js-answer')?.remove();
    }
    else if (button.classList.contains('js-remove-question') && questions.children.length > 1) {
        question.remove();
    }
    reindex();
});
questions.addEventListener('change', reindex);
document.getElementById('addQuestion')?.addEventListener('click', addQuestion);
mode.addEventListener('change', showLiveFields);
showLiveFields();
if (questions.children.length === 0) {
    addQuestion();
}
reindex();
form.addEventListener('submit', reindex);
