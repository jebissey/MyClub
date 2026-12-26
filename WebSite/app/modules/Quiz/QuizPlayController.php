<?php

declare(strict_types=1);

namespace app\modules\Quiz;

use app\helpers\Application;
use app\models\QuizDataHelper;
use app\modules\Common\AbstractController;
use app\modules\Quiz\viewModels\QuizAvailableViewModel;
use app\modules\Quiz\viewModels\QuizPlayViewModel;

/**
 * Pages of the participants, open to visitors.
 */
final class QuizPlayController extends AbstractController
{
    public function __construct(
        Application $application,
        private readonly QuizDataHelper $quizDataHelper,
    ) {
        parent::__construct($application);
    }

    public function index(): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $this->recognizeRememberedVisitor();
        $this->views->render('Quiz/views/quiz_available.latte', new QuizAvailableViewModel(
            quizzes: $this->quizDataHelper->getAvailableFor($this->application->getConnectedUser()->person?->id),
            layoutParams: $this->getAllParams([]),
        ));
    }

    public function help(): void
    {
        $this->renderContextualHelp(fn($u) => $u->isAnybody(), __FILE__, __LINE__);
    }

    public function play(int $id): void
    {
        if (!$this->userIsAllowedAndMethodIsGood('GET', fn($u) => $u->isAnybody(), __FILE__, __LINE__)) {
            return;
        }

        $this->recognizeRememberedVisitor();
        $memberId = $this->application->getConnectedUser()->person?->id;
        foreach ($this->quizDataHelper->getAvailableFor($memberId) as $quiz) {
            if ($quiz->id === $id) {
                $this->views->render('Quiz/views/quiz_play.latte', new QuizPlayViewModel(
                    quiz: $quiz,
                    layoutParams: $this->getAllParams([]),
                ));
                return;
            }
        }

        $this->errors->forbidden(__FILE__, __LINE__);
    }
}
