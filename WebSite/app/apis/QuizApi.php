<?php

declare(strict_types=1);

namespace app\apis;

use JsonException;
use app\enums\QuizMode;
use app\helpers\Application;
use app\helpers\ConnectedUser;
use app\helpers\MyClubDateTime;
use app\helpers\To;
use app\helpers\WebApp;
use app\models\LanguagesDataHelper;
use app\models\PersonDataHelper;
use app\models\QuizDataHelper;
use app\models\QuizParticipationDataHelper;
use app\modules\Quiz\services\QuizGame;
use app\modules\Quiz\valueObjects\AnswerSubmission;
use app\modules\Quiz\valueObjects\QuizJoinState;
use app\modules\Quiz\valueObjects\QuizRow;

/**
 * Game of a participant, member or visitor.
 */
final class QuizApi extends AbstractApi
{
    private const SESSION_TOKEN = 'quizToken';
    private const MAX_NAME_LENGTH = 40;

    public function __construct(
        Application $application,
        ConnectedUser $connectedUser,
        LanguagesDataHelper $languagesDataHelper,
        PersonDataHelper $personDataHelper,
        private readonly QuizDataHelper $quizDataHelper,
        private readonly QuizParticipationDataHelper $participationDataHelper,
        private readonly QuizGame $game,
    ) {
        parent::__construct($application, $connectedUser, $personDataHelper, $languagesDataHelper);
    }

    public function state(int $id): void
    {
        $quiz = $this->loadQuiz('GET', $id);
        if ($quiz !== null) {
            $this->renderState($quiz);
        }
    }

    public function join(int $id): void
    {
        $quiz = $this->loadQuiz('POST', $id);
        if ($quiz === null) {
            return;
        }

        $person = $this->application->getConnectedUser()->person;
        $name = $person === null
            ? mb_substr(trim(To::str($this->readBody()['name'] ?? null)), 0, self::MAX_NAME_LENGTH)
            : trim($person->firstName . ' ' . $person->lastName);
        if ($name === '' && $person === null) {
            $this->renderJsonBadRequest('Name required', __FILE__, __LINE__);
            return;
        }

        $isOpen = $quiz->questionCount > 0
            && ($quiz->mode === QuizMode::Deferred || $quiz->isRegistrationOpen(MyClubDateTime::nowLocal()));
        if ($isOpen) {
            $this->participationDataHelper->join($quiz->id, $person?->id, $this->token(), $name, time());
        }

        // The number of participants may have changed
        $this->renderState($this->quizDataHelper->find($quiz->id) ?? $quiz);
    }

    public function answer(int $id): void
    {
        $quiz = $this->loadQuiz('POST', $id);
        if ($quiz === null) {
            return;
        }

        $participation = $this->participationDataHelper->find($quiz->id, $this->token());
        $submission = AnswerSubmission::fromBody($this->readBody());
        if ($participation === null || $submission === null) {
            $this->renderJsonBadRequest('Invalid answer', __FILE__, __LINE__);
            return;
        }

        $this->game->answer($quiz, $participation, $submission, time());

        // The quiz may have moved on
        $this->renderState($this->quizDataHelper->find($quiz->id) ?? $quiz);
    }

    #region Private functions
    /** Visibility is checked on every call. */
    private function loadQuiz(string $method, int $id): ?QuizRow
    {
        if (WebApp::getRequestMethod() !== $method) {
            $this->renderJsonMethodNotAllowed(__FILE__, __LINE__);
            return null;
        }

        $memberId = $this->application->getConnectedUser()->person?->id;
        foreach ($this->quizDataHelper->getAvailableFor($memberId) as $quiz) {
            if ($quiz->id === $id) {
                return $quiz;
            }
        }

        $this->renderJsonForbidden(__FILE__, __LINE__);
        return null;
    }

    /** @return array<string, mixed> */
    private function readBody(): array
    {
        try {
            return $this->getJsonInput();
        } catch (JsonException) {
            return [];
        }
    }

    /** A member keeps the same participation on every device; a visitor keeps it for the session. */
    private function token(): string
    {
        $memberId = $this->application->getConnectedUser()->person?->id;
        if ($memberId !== null) {
            return 'member-' . $memberId;
        }

        $token = To::str($_SESSION[self::SESSION_TOKEN] ?? '');
        if ($token === '') {
            $token = bin2hex(random_bytes(16));
            $_SESSION[self::SESSION_TOKEN] = $token;
        }

        return $token;
    }

    private function renderState(QuizRow $quiz): void
    {
        $participation = $this->participationDataHelper->find($quiz->id, $this->token());
        if ($participation !== null) {
            $state = $this->game->state($quiz, $participation, time());
        } else {
            $state = new QuizJoinState(
                needName: $this->application->getConnectedUser()->person === null,
                canJoin: $quiz->questionCount > 0
                    && ($quiz->mode === QuizMode::Deferred
                        || $quiz->isRegistrationOpen(MyClubDateTime::nowLocal())),
                live: $quiz->mode === QuizMode::Live,
            );
        }

        // Not logged: every participant polls this every few seconds
        $this->renderUnloggedJson($state);
    }
    #endregion
}
