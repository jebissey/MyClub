<?php

declare(strict_types=1);

namespace app\modules\Quiz\services;

use app\enums\QuizMode;
use app\models\QuizDataHelper;
use app\models\QuizParticipationDataHelper;
use app\modules\Quiz\valueObjects\AnswerSubmission;
use app\modules\Quiz\valueObjects\ParticipationRow;
use app\modules\Quiz\valueObjects\QuestionData;
use app\modules\Quiz\valueObjects\QuizRow;

/**
 * Rules of the game. There is no scheduled task: time limits are applied when a participant calls the server.
 * The state sent to the browser never tells which answers are correct.
 */
final class QuizGame
{
    public function __construct(
        private readonly QuizDataHelper $quizDataHelper,
        private readonly QuizParticipationDataHelper $participationDataHelper,
        private readonly QuizScorer $scorer,
        private readonly QuizRanking $ranking,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function state(QuizRow $quiz, ParticipationRow $participation, int $now): array
    {
        $questions = $this->quizDataHelper->getQuestions($quiz->id);

        return $quiz->mode === QuizMode::Live
            ? $this->liveState($quiz, $participation->id, $participation->finishedAt !== null, $questions, $now)
            : $this->deferredState($quiz->id, $quiz->duration, $participation, $questions, $now);
    }

    /**
     * Saves the checked boxes of the current question. An answer for any other question,
     * or sent after the time limit, is ignored.
     */
    public function answer(QuizRow $quiz, ParticipationRow $participation, AnswerSubmission $submission, int $now): void
    {
        // Applies the time limits first
        $state = $this->state($quiz, $participation, $now);
        if (
            ($state['phase'] ?? '') !== 'question' || ($state['questionId'] ?? 0) !== $submission->idQuestion
            || ($state['answered'] ?? false) === true
        ) {
            return;
        }

        $questions = $this->quizDataHelper->getQuestions($quiz->id);
        $index = array_search(
            $submission->idQuestion,
            array_map(static fn(QuestionData $q): int => $q->id, $questions),
            true
        );
        if ($index === false) {
            return;
        }

        $question = $questions[$index];
        $this->participationDataHelper->saveAnswer(
            $participation->id,
            $question->id,
            $question->keepOwnIds($submission->answerIds)
        );
        if ($submission->move === 'stay') {
            return;
        }

        if ($quiz->mode === QuizMode::Live) {
            $this->participationDataHelper->close($participation->id, $question->id);
            return;
        }

        // A timed question is definitively left
        if ($question->duration > 0) {
            $this->participationDataHelper->close($participation->id, $question->id);
        }

        $step = $submission->move === 'previous' ? -1 : 1;
        $target = $this->findOpenQuestion($quiz->id, $participation->id, $questions, $index, $step);
        if ($target !== null) {
            $this->participationDataHelper->moveTo($participation->id, $target);
        } elseif ($submission->move === 'next') {
            $this->participationDataHelper->finish($participation->id, $now);
        }
    }

    /**
     * @param list<QuestionData> $questions
     */
    private function findOpenQuestion(
        int $idQuiz,
        int $idParticipation,
        array $questions,
        int $index,
        int $step
    ): ?int {
        $responses = $this->participationDataHelper->getResponses($idQuiz)[$idParticipation] ?? [];

        for ($target = $index + $step; isset($questions[$target]); $target += $step) {
            $response = $responses[$questions[$target]->id] ?? null;
            if ($response === null || !$response->isClosed) {
                return $target;
            }
        }

        return null;
    }

    /**
     * @param list<QuestionData> $questions
     * @return array<string, mixed>
     */
    private function deferredState(
        int $idQuiz,
        int $duration,
        ParticipationRow $participation,
        array $questions,
        int $now
    ): array {
        $deadline = $participation->startedAt + $duration;
        if ($participation->finishedAt !== null) {
            return $this->finalState($idQuiz, $participation->id, $questions);
        }

        $index = $participation->currentQuestion;
        while ($now < $deadline && isset($questions[$index])) {
            $question = $questions[$index];
            $response = $this->participationDataHelper->show($participation->id, $question->id, $now);
            $expired = $question->duration > 0 && $now >= $response->shownAt + $question->duration;

            if (!$response->isClosed && !$expired) {
                return $this->questionState($questions, $index, $response->answerIds, [
                    'quizRemaining' => $deadline - $now,
                    'questionRemaining' => $question->duration > 0
                        ? $response->shownAt + $question->duration - $now
                        : null,
                    'canPrevious' => $this->findOpenQuestion($idQuiz, $participation->id, $questions, $index, -1) !== null,
                    'isLast' => $this->findOpenQuestion($idQuiz, $participation->id, $questions, $index, 1) === null,
                    'answered' => false,
                    'live' => false,
                ]);
            }

            $this->participationDataHelper->close($participation->id, $question->id);
            $next = $this->findOpenQuestion($idQuiz, $participation->id, $questions, $index, 1);
            $index = $next ?? count($questions);
            $this->participationDataHelper->moveTo($participation->id, $index);
        }

        $this->participationDataHelper->finish($participation->id, min($now, $deadline));

        return $this->finalState($idQuiz, $participation->id, $questions);
    }

    /**
     * @param list<QuestionData> $questions
     * @return array<string, mixed>
     */
    private function liveState(
        QuizRow $quiz,
        int $idParticipation,
        bool $hasFinished,
        array $questions,
        int $now
    ): array {
        if ($quiz->startedAt === null) {
            return ['phase' => 'waiting', 'participants' => $quiz->participantCount];
        }

        $quiz = $this->advance($quiz, $questions, $now);
        if ($quiz->finishedAt !== null || !isset($questions[$quiz->currentQuestion])) {
            if (!$hasFinished) {
                $this->participationDataHelper->finish($idParticipation, $quiz->finishedAt ?? $now);
            }

            return $this->finalState($quiz->id, $idParticipation, $questions)
                + ['ranking' => $this->ranking->get($quiz->id)];
        }

        $index = $quiz->currentQuestion;
        $question = $questions[$index];
        $response = $this->participationDataHelper->show($idParticipation, $question->id, $now);

        return $this->questionState($questions, $index, $response->answerIds, [
            'quizRemaining' => max(0, ($quiz->startedAt ?? $now) + $quiz->duration - $now),
            'questionRemaining' => $question->duration > 0
                ? max(0, $quiz->questionStartedAt + $question->duration - $now)
                : null,
            'canPrevious' => false,
            'isLast' => false,
            'answered' => $response->isClosed,
            'live' => true,
        ]);
    }

    /**
     * Goes to the next question when every participant has answered or when the time is up.
     *
     * @param list<QuestionData> $questions
     */
    private function advance(QuizRow $quiz, array $questions, int $now): QuizRow
    {
        $question = $questions[$quiz->currentQuestion] ?? null;
        if ($quiz->finishedAt !== null) {
            return $quiz;
        }

        if ($question === null || $now >= ($quiz->startedAt ?? $now) + $quiz->duration) {
            $this->quizDataHelper->finishLive($quiz->id, $now);
        } elseif (
            ($question->duration > 0 && $now >= $quiz->questionStartedAt + $question->duration)
            || $this->participationDataHelper->countPending($quiz->id, $question->id) === 0
        ) {
            $this->quizDataHelper->advanceLive($quiz->id, $quiz->currentQuestion, $now);
            if (!isset($questions[$quiz->currentQuestion + 1])) {
                $this->quizDataHelper->finishLive($quiz->id, $now);
            }
        } else {
            return $quiz;
        }

        return $this->quizDataHelper->find($quiz->id) ?? $quiz;
    }

    /**
     * @param list<QuestionData> $questions
     * @param list<int> $selected
     * @param array<string, int|bool|null> $timing
     * @return array<string, mixed>
     */
    private function questionState(array $questions, int $index, array $selected, array $timing): array
    {
        $question = $questions[$index];
        $answers = [];
        foreach ($question->answers as $answer) {
            $answers[] = ['id' => $answer->id, 'label' => $answer->label];
        }

        return $timing + [
            'phase' => 'question',
            'questionId' => $question->id,
            'index' => $index + 1,
            'total' => count($questions),
            'label' => $question->label,
            'answers' => $answers,
            'selected' => $selected,
        ];
    }

    /**
     * @param list<QuestionData> $questions
     * @return array<string, mixed>
     */
    private function finalState(int $idQuiz, int $idParticipation, array $questions): array
    {
        $responses = $this->participationDataHelper->getResponses($idQuiz)[$idParticipation] ?? [];

        $score = 0;
        foreach ($questions as $question) {
            $response = $responses[$question->id] ?? null;
            $score += $this->scorer->points($response->answerIds ?? [], $question->correctIds());
        }

        return [
            'phase' => 'finished',
            'score' => $score,
            'maxScore' => count($questions) * QuizScorer::MAX_POINTS,
        ];
    }
}
