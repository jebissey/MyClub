<?php

declare(strict_types=1);

namespace app\modules\Quiz;

use app\enums\Navbar;
use app\enums\QuizMode;
use app\helpers\Application;
use app\models\QuizDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Quiz\services\QuizRanking;
use app\modules\Quiz\valueObjects\QuizInput;
use app\modules\Quiz\valueObjects\QuizRow;
use app\modules\Quiz\viewModels\QuizEditViewModel;
use app\modules\Quiz\viewModels\QuizListViewModel;
use app\modules\Quiz\viewModels\QuizResultsViewModel;

/**
 * Design of the quizzes, for the QuizManager authorization.
 */
final class QuizController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly QuizDataHelper $quizDataHelper,
        private readonly QuizRanking $ranking,
    ) {
        parent::__construct($application);
    }

    public function index(): void
    {
        if (!$this->isManagerRequest('GET', __LINE__)) {
            return;
        }

        $this->setNavbar(Navbar::Designer);
        $this->views->render('Quiz/views/quiz_index.latte', new QuizListViewModel(
            quizzes: $this->quizDataHelper->getAll(),
            memberId: $this->memberId(),
            layoutParams: $this->layoutParams(),
        ));
    }

    public function help(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isQuizManager(), __FILE__, __LINE__);
    }

    public function create(): void
    {
        if ($this->isManagerRequest('GET', __LINE__)) {
            $this->renderForm(null, '/quiz/create');
        }
    }

    public function insert(): void
    {
        if (!$this->isManagerRequest('POST', __LINE__)) {
            return;
        }

        $input = $this->readInput(true);
        if ($input !== null) {
            $this->quizDataHelper->create($input, $this->memberId());
            $this->redirect('/quiz');
        }
    }

    public function edit(int $id): void
    {
        if (!$this->isManagerRequest('GET', __LINE__)) {
            return;
        }

        $quiz = $this->loadOwnQuiz($id);
        if ($quiz !== null) {
            $this->renderForm($quiz, '/quiz/edit/' . $id);
        }
    }

    public function update(int $id): void
    {
        if (!$this->isManagerRequest('POST', __LINE__)) {
            return;
        }

        $quiz = $this->loadOwnQuiz($id);
        if ($quiz === null) {
            return;
        }

        $input = $this->readInput(!$quiz->isLocked());
        if ($input !== null) {
            // Registrations of a live game make no sense once the quiz is self-paced
            if ($input->mode === QuizMode::Deferred && $quiz->mode === QuizMode::Live && $quiz->startedAt === null) {
                $this->quizDataHelper->resetResults($id);
            }
            $this->quizDataHelper->update($id, $input);
            $this->redirect('/quiz');
        }
    }

    public function delete(int $id): void
    {
        if (!$this->isManagerRequest('POST', __LINE__) || $this->loadOwnQuiz($id) === null) {
            return;
        }

        $this->quizDataHelper->remove($id);
        $this->redirect('/quiz');
    }

    public function results(int $id): void
    {
        if (!$this->isManagerRequest('GET', __LINE__)) {
            return;
        }

        $quiz = $this->loadOwnQuiz($id);
        if ($quiz !== null) {
            $this->views->render('Quiz/views/quiz_results.latte', new QuizResultsViewModel(
                quiz: $quiz,
                ranking: $this->ranking->get($id),
                untimedQuestions: $this->untimedQuestions($id),
                layoutParams: $this->layoutParams(),
            ));
        }
    }

    public function start(int $id): void
    {
        if (!$this->isManagerRequest('POST', __LINE__)) {
            return;
        }

        $quiz = $this->loadOwnQuiz($id);
        if ($quiz === null) {
            return;
        }

        // The session page lists the questions which prevent the launch
        if ($quiz->mode === QuizMode::Live && $quiz->isActive && $this->untimedQuestions($id) === []) {
            $this->quizDataHelper->startLive($id, time());
        }
        $this->redirect('/quiz/results/' . $id);
    }

    public function reset(int $id): void
    {
        if (!$this->isManagerRequest('POST', __LINE__) || $this->loadOwnQuiz($id) === null) {
            return;
        }

        $this->quizDataHelper->resetResults($id);
        $this->redirect('/quiz');
    }

    #region Private functions
    private function isManagerRequest(string $method, int $line): bool
    {
        return $this->userIsAllowedAndMethodIsGood($method, fn($u) => $u->isQuizManager(), __FILE__, $line);
    }

    private function memberId(): int
    {
        return $this->application->getConnectedUser()->person->id
            ?? Application::unreachable('A quiz manager must be a connected member');
    }

    /** Only the author may change a quiz, as for articles. */
    private function loadOwnQuiz(int $id): ?QuizRow
    {
        $quiz = $this->quizDataHelper->find($id);
        if ($quiz === null || $quiz->createdBy !== $this->memberId()) {
            $this->errors->forbidden(__FILE__, __LINE__);
            return null;
        }

        return $quiz;
    }

    /**
     * A live game moves on when the time is up: every question needs a time limit.
     *
     * @return array<int, string> Labels of the questions without time limit, by question number
     */
    private function untimedQuestions(int $id): array
    {
        $untimed = [];
        foreach ($this->quizDataHelper->getQuestions($id) as $index => $question) {
            if ($question->duration === 0) {
                $untimed[$index + 1] = $question->label;
            }
        }

        return $untimed;
    }

    private function readInput(bool $withQuestions): ?QuizInput
    {
        $input = QuizInput::fromForm($this->input->form(), $withQuestions);
        if ($input === null) {
            $this->errors->badRequest($this->translate('quiz.error.invalid'), __FILE__, __LINE__);
        }

        return $input;
    }

    private function renderForm(?QuizRow $quiz, string $action): void
    {
        $this->views->render('Quiz/views/quiz_edit.latte', new QuizEditViewModel(
            quiz: $quiz,
            action: $action,
            questions: $quiz === null ? [] : $this->quizDataHelper->getQuestions($quiz->id),
            groups: $this->getActiveGroups(),
            layoutParams: $this->layoutParams(),
        ));
    }

    /** @return array<string, mixed> */
    private function layoutParams(): array
    {
        return $this->getAllParams(['page' => $this->application->getConnectedUser()->getPage()]);
    }
    #endregion
}
